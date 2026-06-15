<?php

namespace App\Http\Controllers\Buying;

use App\Mail\GeneralMail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
// use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\DB as FacadesDB;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

use App\Models\erp\purchaseinquiry;
use App\Models\erp\purchaseinquiryitem;

use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;

use App\Helpers\StatusTracker;

class PurchaseInquiryController extends Controller{
    private function SetReturn($success,$message,$data,$error){
        $data_return = [
            "success"=>$success,
            "message"=>$message,
            "data"=>$data,
            "error"=>$error
        ];
        return $data_return;
    }

    public function index(){
        $tanggal      = date('Y-m-d');
        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");
    
        // Daftar semua PI untuk tabel index (layer 1)
        $listPI = FacadesDB::select("
            SELECT
                A.ID,
                A.SW,
                A.TransDate,
                A.UserName,
                A.Remarks,
                A.Status,
                COUNT(B.IDM) AS TotalItem,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(A.SWMonth, 2, '0'), '/', A.SWYear, '/', LPAD(A.SWOrdinal, 3, '0')) Code
            FROM purchaseinquiry A
            LEFT JOIN purchaseinquiryitem B ON A.ID = B.IDM
            GROUP BY A.ID, A.SW, A.TransDate, A.UserName, A.Remarks, A.Status
            ORDER BY A.ID DESC
        ");           
    
        return view('Buying.PurchaseInquiry.index', compact(
            'tanggal', 'listuom', 'listcurrency', 'listPI'
        ));
    }

    public function store(Request $request){
        $tanggal = $request->tanggal;
        $catatan = $request->catatan;
        $username = session('UserEntry');

        $getID = FacadesDB::select("
        SELECT
            CASE                
            WHEN
            MAX( SWOrdinal ) IS NULL THEN
                '1' ELSE MAX( SWOrdinal )+ 1 
                END AS ID,
            DATE_FORMAT( '$tanggal', '%y' ) AS tahun,
            LPad( MONTH ( '$tanggal' ), 2, '0' ) AS bulan,
            CONCAT(
                DATE_FORMAT( '$tanggal', '%y' ),
                LPad( MONTH ( '$tanggal' ), 2, '0' ),
            LPad( CASE WHEN MAX( SWOrdinal ) IS NULL THEN '1' ELSE MAX( SWOrdinal )+ 1 END, 3, '0' )) Counter1,
            '$tanggal' tglNow 
        FROM
            purchaseinquiry 
        WHERE
            SWYear = DATE_FORMAT( '$tanggal', '%y' ) 
            AND SWMonth = MONTH (
            '$tanggal')
        ");

        $SW = $getID[0]->Counter1;
        $SWOrdinal = $getID[0]->ID;
        $SWYear = $getID[0]->tahun;
        $SWMonth = date("n", strtotime($tanggal));

        FacadesDB::beginTransaction();
        try {
            $insertHeader = purchaseinquiry::create([
                "UserName" => $username,
                "SW" => $SW,
                "TransDate" => $tanggal,
                "Remarks" => $catatan,
                "Active"  => "A",
                "Status" => "Draft",
                "SWYear" => $SWYear,
                "SWMonth" => $SWMonth,
                "SWOrdinal" => $SWOrdinal,
            ]);
            $id_purchaseinquiry = $insertHeader->ID;

            foreach ($request->no as $key => $value) {
                $product_name = $request->product_name[$key];
                $qty = $request->qty[$key];
                $unit = $request->unit[$key];
                $ordinal = $key+1;

                if ($request->note[$key] == "") {
                    $note = null;
                }else{
                    $note = $request->note[$key];
                } 
                
                $imageName = null;
                $file = $request->file('gambar')[$key] ?? null;
                if ($file && $file->isValid()) {
                    $imageName = $SW . '_' . $ordinal . '.jpg';
                    $path      = public_path('upload/PurchaseInquiry/Photo');
                    $fullPath  = $path . '/' . $imageName;

                    if (!file_exists($path)) mkdir($path, 0755, true);

                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }

                    $manager = new ImageManager(driver: new Driver());
                    $manager->decodePath($file->getRealPath())
                        ->scaleDown(width: 1280, height: 1280)
                        ->save($fullPath, quality: 85);
                }    
                
                $attachmentNames = [];
                $attachments = $request->file('data_files')[$key] ?? [];
                foreach ($attachments as $i => $file) {
                    if ($file && $file->isValid()) {
                        $fileName = $SW . '_att_' . $ordinal . '_' . ($i + 1) . '.' . $file->getClientOriginalExtension();
                        $path     = public_path('upload/PurchaseInquiry/Data');
                        if (!file_exists($path)) mkdir($path, 0755, true);
                        $file->move($path, $fileName);
                        $attachmentNames[] = $fileName;
                    }
                }
 
                $dataJson = count($attachmentNames) > 0 ? json_encode($attachmentNames) : null;                

                $insertItems = purchaseinquiryitem::create([
                    "IDM" => $id_purchaseinquiry,
                    "Ordinal" => $ordinal,
                    "Product" => $product_name,
                    "Qty" => $qty,
                    "Unit" => $unit,
                    "Photo" => $imageName,
                    "Note" => $note,
                    "Data" => $dataJson
                ]);
            }

            $data_send = ["id_purchaseinquiry" => $SW];

            StatusTracker::onSave('PI', $id_purchaseinquiry);
        
            FacadesDB::commit();

            $data = $this->SetReturn(True, "Insert Success", $data_send, null);
            return response()->json($data, 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();

            $errorMessages[] = ["error"=>$e->getMessage()];

            $data = $this->SetReturn(false, "Insert Failed", null, $errorMessages);
            return response()->json($data, 500);
        }
    }

    public function update(Request $request){
        $tanggal = $request->tanggal;
        $catatan = $request->catatan;
        $username = session('UserEntry');
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $cekData = FacadesDB::select("SELECT * FROM purchaseinquiry WHERE SW = ?",[$id_purchaseinquiry]);
        if (!$cekData) {
            return response()->json($this->SetReturn(false, "Data not Found", null, null), 404);
        }
        $cekData = $cekData[0];
        $SW = $cekData->SW;

        FacadesDB::beginTransaction();
        try {
            $insertHeader = purchaseinquiry::where('ID', $cekData->ID)->update([
                "TransDate" => $tanggal,
                "Remarks" => $catatan,
            ]);

            purchaseinquiryitem::where('IDM', $cekData->ID)->delete();
            $files = $request->file('gambar');
            foreach ($request->no as $key => $value) {
                $product_name   = $request->product_name[$key];
                $qty            = $request->qty[$key];
                $unit           = $request->unit[$key];
                $ordinal        = $key + 1;
                $note           = ($request->note[$key] == "") ? null : $request->note[$key];
                $existingPhoto  = $request->existing_photo[$key] ?? null;

                $file = $files[$key] ?? null;

                $file = $request->file('gambar.' . $key) ?? null;

                if ($file && $file->isValid()) {
                    // dd("iya");
                    $imageName = $SW . '_' . $ordinal . '.jpg';
                    $path      = public_path('upload/PurchaseInquiry/Photo');
                    $fullPath  = $path . '/' . $imageName;

                    if (file_exists($fullPath)) unlink($fullPath);

                    $manager = new ImageManager(driver: new Driver());
                    $manager->decodePath($file->getRealPath())
                        ->scaleDown(width: 1280, height: 1280)
                        ->save($fullPath, quality: 85);
                } else {
                    // tidak ada upload baru → pakai foto lama
                    $imageName = $existingPhoto;
                    // dd("tidak");
                }

                // baca attachment dengan dot notation
                $attachments = $request->file('data_files.' . $key) ?? [];
                $hasNewFiles = !empty($attachments) && collect($attachments)
                    ->filter(fn($f) => $f && $f->isValid())->count() > 0;

                if ($hasNewFiles) {
                    $existingData = json_decode($request->input('existing_data_json')[$key] ?? '[]', true) ?? [];

                    foreach ($existingData as $oldFile) {
                        $oldPath = public_path('upload/PurchaseInquiry/Data/' . $oldFile);
                        if (file_exists($oldPath)) unlink($oldPath);
                    }

                    $attachmentNames = [];
                    foreach ($attachments as $i => $file) {
                        if ($file && $file->isValid()) {
                            $fileName = $SW . '_att_' . $ordinal . '_' . ($i + 1) . '.' . $file->getClientOriginalExtension();
                            $path     = public_path('upload/PurchaseInquiry/Data');
                            if (!file_exists($path)) mkdir($path, 0755, true);
                            $file->move($path, $fileName);
                            $attachmentNames[] = $fileName;
                        }
                    }
                    $dataJson = count($attachmentNames) > 0 ? json_encode($attachmentNames) : null;

                } else {
                    // tidak ada file baru → pakai data lama
                    $raw = $request->input('existing_data_json')[$key] ?? null;
                    $dataJson = ($raw === '' || $raw === null) ? null : $raw;
                }              

                purchaseinquiryitem::create([
                    "IDM"     => $cekData->ID,
                    "Ordinal" => $ordinal,
                    "Product" => $product_name,
                    "Qty"     => $qty,
                    "Unit"    => $unit,
                    "Photo"   => $imageName,
                    "Note"    => $note,
                    "Data" => $dataJson
                ]);
            }
        
            FacadesDB::commit();

            $data_send = ["id_purchaseinquiry" => $SW];
            $data = $this->SetReturn(true, "Update Success", $data_send, null);
            return response()->json($data, 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();

            $data = $this->SetReturn(false, "Update Failed", null, [["error" => $e->getMessage()]]);
            return response()->json($data, 500);
        }
    }

    public function show(Request $request){
        $idcari = $request->idcari;

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("SELECT * FROM `purchaseinquiry` WHERE SW = ?",[$idcari]);

        if (!$getHeader) {
            $data = $this->SetReturn(false, "Data Not Found", null, null);
            return response()->json($data, 404);
        }
        $Header = $getHeader[0];

        // $items = FacadesDB::select("
        // SELECT
        //     A.*,
        //     B.SW UOM
        // FROM
        //     `purchaseinquiryitem` A
        //     JOIN unit B ON A.Unit = B.ID
        // WHERE
        //     A.IDM = ?
        // ",[$Header->ID]);

        $items = FacadesDB::select("
        SELECT
            A.Photo,
            A.Qty,
            A.Unit,
            B.SW UOM,
            A.Product,
            C.Product ProdChinese,
            A.IDM,
            A.Ordinal,
            A.Data,
            A.Note NotePI,
            C.IDM idSupplierOffer,
            C.Ordinal OrdSupOffer
        FROM
            `purchaseinquiryitem` A
            LEFT JOIN supplierofferitem C ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
            JOIN unit B ON A.Unit = B.ID
        WHERE
            A.IDM = ?
        ",[$Header->ID]);

        foreach ($items as $key => $value) {
            $getDetail = FacadesDB::select("
                SELECT
                    A.Ordinal,
                    A.Supplier,
                    A.Photo PhotoChinese,
                    A.Currency,
                    A.Price,
                    A.Note,
                    A.Data DataChinese,
                    A.LinkID,
                    A.LinkOrd,
                    B.SW Kurs
                FROM
                    `supplierofferitemdetail` A
                    JOIN unit B ON A.Currency = B.ID
                WHERE
                    LinkID = '$value->idSupplierOffer'
                    AND LinkOrd = '$value->OrdSupOffer'
            ");

            if ($getDetail) {
                $items[$key]->Detail = $getDetail;
            }else{
                $items[$key]->Detail = [];
            }
        }

        
        $dataFinal = FacadesDB::selectOne("
            SELECT
                C.ID idRPIFinal,
                CONCAT(
                    'RPI ',
                    DAY ( C.TransDate ),
                    '/',
                    LPAD( MONTH ( C.TransDate ), 2, '0' ),
                    '/',
                    LPAD( A.SWOrdinal, 3, '0' ),
                    ' - F' 
                ) AS CODE 
            FROM
                `purchaseinquiry` A
                JOIN supplieroffer B ON A.SW = B.RefNo
                JOIN rpifinal C ON B.RefNo = C.RefNo 
            WHERE
                A.ID = ?
        ",[$Header->ID]);  

        $returnHTML = view('Buying.PurchaseInquiry.show',compact('items','listuom','listcurrency'))->render();

        $data_return = [
            'html' => $returnHTML,
            'header' => $Header,
            'dataFinal' => $dataFinal,
        ];

        $data = $this->SetReturn(true, "Success", $data_return, null);
        return response()->json($data, 200);
    }

    public function print(Request $request){
        $id = $request->id;

        // $getHeader = FacadesDB::select("SELECT *, CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code FROM `purchaseinquiry` WHERE SW = ?",[$id]);

        // if (!$getHeader) {
        //     $data = $this->SetReturn(false, "Data Not Found", null, null);
        //     return response()->json($data, 404);
        // }
        // $Header = $getHeader[0];

        // $items = FacadesDB::select("
        // SELECT
        //     A.*,
        //     B.SW UOM
        // FROM
        //     `purchaseinquiryitem` A
        //     JOIN unit B ON A.Unit = B.ID
        // WHERE
        //     A.IDM = ?
        // ",[$Header->ID]);

        // return view('Buying.PurchaseInquiry.print',compact('Header','items'));

        $getHeader = FacadesDB::select("
            SELECT
                A.SW, A.ID AS idPI,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(A.SWMonth, 2, '0'), '/', A.SWYear, '/', LPAD(A.SWOrdinal, 3, '0')) Code,
                B.ID, A.TransDate, A.Remarks, B.Remarks RemakrsSupp, A.Status AS StatusOffer
            FROM purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
            WHERE A.SW = ?
        ", [$id]);

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, "Data Not Found", null, null), 404);
        }
        $Header = $getHeader[0];

        $items = FacadesDB::select("
            SELECT
                A.Photo, A.Qty, A.Unit, B.SW AS UOM, A.Product,
                C.Product AS ProdChinese,
                A.IDM, A.Ordinal, A.Data, A.Note AS NotePI,
                C.IDM AS idSupplierOffer,
                C.Ordinal AS OrdSupOffer
            FROM purchaseinquiryitem A
            LEFT JOIN supplierofferitem C ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
            JOIN unit B ON A.Unit = B.ID
            WHERE A.IDM = ?
        ", [$Header->idPI]);

        foreach ($items as $key => $value) {
            if ($value->idSupplierOffer) {
                $getDetail = FacadesDB::select("
                    SELECT
                        A.Ordinal, A.Supplier,
                        A.Photo AS PhotoChinese,
                        A.Currency, A.Price, A.Note,
                        A.Data AS DataChinese,
                        A.LinkID, A.LinkOrd,
                        B.SW AS Kurs
                    FROM supplierofferitemdetail A
                    JOIN unit B ON A.Currency = B.ID
                    WHERE A.LinkID = ? AND A.LinkOrd = ?
                ", [$value->idSupplierOffer, $value->OrdSupOffer]);
                $items[$key]->Detail = $getDetail ?: [];
            } else {
                $items[$key]->Detail = [];
            }
        }

        return view('Buying.PurchaseInquiry.print', compact('items', 'Header'));        
    }

    // public function submit(Request $request){
    //     $id_purchaseinquiry = $request->id_purchaseinquiry;
    //     $email_tujuan       = "izzifajrin05@gmail.com";

    //     $getHeader = FacadesDB::select("SELECT *, CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code FROM `purchaseinquiry` WHERE SW = ?",[$id_purchaseinquiry]);
    //     if (!$getHeader) {
    //         return response()->json($this->SetReturn(false, "Data not Found", null, null), 404);
    //     }
    //     $getHeader = $getHeader[0];
    //     $SW = $getHeader->SW;

    //     $items = FacadesDB::select("
    //     SELECT
    //         A.*,
    //         B.SW UOM
    //     FROM
    //         `purchaseinquiryitem` A
    //         JOIN unit B ON A.Unit = B.ID
    //     WHERE
    //         A.IDM = ?
    //     ",[$getHeader->ID]);        

    //     FacadesDB::beginTransaction();
    //     try {

    //         $update_status = purchaseinquiry::where('ID', $getHeader->ID)->update([
    //             "Status" => "Sent",
    //         ]);

    //         Mail::send('Buying.PurchaseInquiry.mail', ['header' => $getHeader, 'items' => $items], function(Message $message) use ($email_tujuan, $getHeader) {
    //             $message->to($email_tujuan)
    //                     ->subject('Purchase Information - ' . $getHeader->Code . ' - ' . $getHeader->TransDate);
    //         });

    //         FacadesDB::commit();

    //         $data_send = ["id_purchaseinquiry" => $SW];
    //         $data = $this->SetReturn(true, "Update Success", $data_send, null);
    //         return response()->json($data, 200);

    //     } catch (Exception $e) {
    //         FacadesDB::rollBack();

    //         $data = $this->SetReturn(false, "Update Failed", null, [["error" => $e->getMessage()]]);
    //         return response()->json($data, 500);
    //     }
    // }   
    
    public function submit(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;
        // $email_tujuan       = "izzifajrin05@gmail.com";
        $emailRaw       = $request->email_tujuan ?? '';

        $getHeader = FacadesDB::select("SELECT *, CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code FROM `purchaseinquiry` WHERE SW = ?", [$id_purchaseinquiry]);
        if (!$getHeader) {
            return response()->json($this->SetReturn(false, "Data not Found", null, null), 404);
        }
        $getHeader = $getHeader[0];
        $SW = $getHeader->SW;

        $items = FacadesDB::select("
            SELECT A.*, B.SW UOM
            FROM purchaseinquiryitem A
            JOIN unit B ON A.Unit = B.ID
            WHERE A.IDM = ?
        ", [$getHeader->ID]);

        // siapkan images
        $images = [];
        foreach ($items as $item) {
            if ($item->Photo) {
                $path = public_path('upload/PurchaseInquiry/Photo/' . $item->Photo);
                if (file_exists($path)) {
                    $images[$item->Photo] = $path;
                }
            }
        }      
        
        // ── Siapkan attachment files dari kolom Data (JSON array) ──
        $attachFilePaths = [];
        foreach ($items as $item) {
            if (!empty($item->Data)) {
                $files = json_decode($item->Data, true);
                if (is_array($files)) {
                    foreach ($files as $file) {
                        $filePath = public_path('upload/PurchaseInquiry/Data/' . $file);
                        if (file_exists($filePath)) {
                            // Hindari duplikat
                            $alreadyAdded = collect($attachFilePaths)->contains('name', $file);
                            if (!$alreadyAdded) {
                                $attachFilePaths[] = ['path' => $filePath, 'name' => $file];
                            }
                        }
                    }
                }
            }
        }        

        FacadesDB::beginTransaction();
        try {
            purchaseinquiry::where('ID', $getHeader->ID)->update([
                "Status" => "Submitted",
                "Active" => "P",
                "TransDate" => date('Y-m-d')
            ]);

            $data = [
                'header' => $getHeader,
                'items'  => $items,
                'images' => $images,
                '_attach_files' => $attachFilePaths,
            ];
            
            $msg = 'Submit Success';
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {

                    $subject = 'Request for Purchase Information - ' . $getHeader->Code . ' - ' . $getHeader->TransDate;

                    try {
                        foreach ($emailList as $email) {
                            Mail::to($email)->send(
                                new GeneralMail($data, $subject, 'Buying.PurchaseInquiry.mail')
                            );
                        }
                        $msg .= ' Email sent to: ' . implode(', ', $emailList) . '.';
                    } catch (\Exception $e) {
                        $msg .= ' Warning: Failed to send email. — ' . $e->getMessage();
                    }

                    // Mail::to($email_tujuan)->send(new GeneralMail($data, $subject, 'Buying.PurchaseInquiry.mail'));
                } else {
                    $msg .= ' Invalid email address, skipped.';
                }
            }

            StatusTracker::onSubmit('PI', $getHeader->ID);

            FacadesDB::commit();

            $data_send = ["id_purchaseinquiry" => $SW];
            $result = $this->SetReturn(true, $msg, null, null);
            // $result = $this->SetReturn(true, "Submit Success, Email sent to " . $email_tujuan, $data_send, null);
            return response()->json($result, 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();

            $result = $this->SetReturn(false, "Submit Failed", null, [["error" => $e->getMessage()]]);
            return response()->json($result, 500);
        }
    }    
}