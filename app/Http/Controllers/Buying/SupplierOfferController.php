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

use App\Models\erp\supplieroffer;
use App\Models\erp\supplierofferitem;
use App\Models\erp\supplierofferitemdetail;

use App\Models\erp\purchaseinquiry;

use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;

class SupplierOfferController extends Controller{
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
        $tanggal = date('Y-m-d');

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        // $dataRFI = FacadesDB::select("SELECT *, CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code FROM purchaseinquiry WHERE Status <> 'Draft' ORDER BY TransDate");
        $dataRFI = FacadesDB::select("
        SELECT
            A.SW,
            A.TransDate,
            A.Remarks,
            B.`Status`,
            CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code
        FROM
            purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
        WHERE
            A.Status <> 'Draft'
        ");

        return view('Buying.SupplierOffer.index',compact('tanggal','listuom','dataRFI'));
    }

    public function show(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("
        SELECT
            A.SW,
            B.TransDate,
            B.Remarks,
            B.`Status`,
            CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code,
            A.ID idPI,
            B.Status StatusOffer,
            B.ID
        FROM
            purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
        WHERE
            A.SW = ?
        ",[$id_purchaseinquiry]);

        if (!$getHeader) {
            $data = $this->SetReturn(false, "Data Not Found", null, null);
            return response()->json($data, 404);
        }
        $Header = $getHeader[0];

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
            C.IDM idSupplierOffer,
            A.Data,
            C.Ordinal OrdSupOffer
        FROM
            `purchaseinquiryitem` A
            LEFT JOIN supplierofferitem C ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
            JOIN unit B ON A.Unit = B.ID
        WHERE
            A.IDM = ?
        ",[$Header->idPI]);
        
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

        $returnHTML = view('Buying.SupplierOffer.show',compact('items','listuom','Header','listcurrency'))->render();

        $data_return = [
            'html' => $returnHTML,
            'items' => $items,
            'header' => $Header,
        ];

        $data = $this->SetReturn(true, "Success", $data_return, null);
        return response()->json($data, 200);
    }

    // public function store(Request $request) {
    //     $tanggal          = $request->tanggal;
    //     $catatan          = $request->catatan;
    //     $id_purchaseinquiry = $request->id_purchaseinquiry;
    //     $username = session('UserEntry');

    //     FacadesDB::beginTransaction();
    //     try {

    //         $insertHeader = supplieroffer::create([
    //             "UserName" => $username,
    //             "TransDate" => $tanggal,
    //             "RefNo" => $id_purchaseinquiry,
    //             "Remarks" => $catatan,
    //             "Status" => "Draft"
    //         ]);

    //         $id_supplieroffer = $insertHeader->ID;

    //         // loop per baris
    //         foreach ($request->no as $key => $value) {
    //             $product_name    = $request->product_name[$key];
    //             $qty             = $request->qty[$key];
    //             $unit            = $request->unit[$key];
    //             $price           = $request->price[$key];
    //             $amount          = $price * $qty;
    //             $note            = $request->note[$key] ?? null;
    //             $prodchinesename = $request->prodchinesename[$key] ?? null;
    //             $ordinal         = $key + 1;

    //             $link = $request->linkid[$key];
    //             $LinkID = (int)explode("-",$link)[0];
    //             $LinkOrd = (int)explode("-",$link)[1];

    //             // simpan gambar chinese
    //             $gambarChinese = null;
    //             $fileChinese   = $request->file('gambarchinese')[$key] ?? null;
    //             if ($fileChinese && $fileChinese->isValid()) {
    //                 $gambarChinese = $id_purchaseinquiry . '_cn_' . $ordinal . '.jpg';
    //                 $path          = public_path('upload/SupplierOffer/Photo');
    //                 if (!file_exists($path)) mkdir($path, 0755, true);

    //                 $manager = new ImageManager(driver: new Driver());
    //                 $manager->decodePath($fileChinese->getRealPath())
    //                     ->scaleDown(width: 1280, height: 1280)
    //                     ->save($path . '/' . $gambarChinese, quality: 85);
    //             }

    //             // simpan attachments dari dropzone (multi file per baris)
    //             $attachmentNames = [];
    //             $attachments     = $request->file('attachments')[$key] ?? [];
    //             foreach ($attachments as $i => $file) {
    //                 if ($file && $file->isValid()) {
    //                     $fileName = $id_purchaseinquiry . '_att_' . $ordinal . '_' . ($i + 1) . '.' . $file->getClientOriginalExtension();
    //                     $path     = public_path('upload/SupplierOffer/Data');
    //                     if (!file_exists($path)) mkdir($path, 0755, true);
    //                     $file->move($path, $fileName);
    //                     $attachmentNames[] = $fileName;
    //                 }
    //             }

    //             $dataJson = count($attachmentNames) > 0 ? json_encode($attachmentNames) : null;

    //             $insertItem = supplierofferitem::create([
    //                 'IDM'             => $id_supplieroffer,
    //                 'Ordinal'         => $ordinal,
    //                 'Product'         => $prodchinesename,
    //                 'Qty'             => $qty,
    //                 'Unit'            => $unit,
    //                 'Price'           => $price,
    //                 'Amount'          => $amount,  
    //                 'Note'            => $note,
    //                 'Photo'           => $gambarChinese,
    //                 'LinkID'          => $LinkID,
    //                 'LinkOrd'         => $LinkOrd,
    //                 'Data'            => $dataJson,
    //             ]);
    //         }

    //         $updateStatusRPI = purchaseinquiry::where('SW', $id_purchaseinquiry)->update([
    //             "Status" => "Offer Created"
    //         ]);

    //         FacadesDB::commit();
    //         return response()->json(['success' => true, 'message' => 'Saved successfully'], 200);

    //     } catch (Exception $e) {
    //         FacadesDB::rollBack();
    //         return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    //     }
    // }

    public function store(Request $request) {
        $tanggal            = $request->tanggal;
        $catatan            = $request->catatan;
        $id_purchaseinquiry = $request->id_purchaseinquiry;
        $username           = session('UserEntry');

        $linkids    = $request->linkid   ?? [];
        $currencies = $request->currency ?? [];
        $prices     = $request->price    ?? [];
        $suppliers  = $request->supplier ?? [];
        $notes      = $request->note     ?? [];

        $qtys             = $request->qty            ?? [];
        $units            = $request->unit           ?? [];
        $prodchinesenames = $request->prodchinesename ?? [];

        // Kelompokkan index detail row berdasarkan linkid
        $groups     = [];
        $groupOrder = [];
        foreach ($linkids as $i => $linkid) {
            if (!isset($groups[$linkid])) {
                $groups[$linkid] = [];
                $groupOrder[]    = $linkid;
            }
            $groups[$linkid][] = $i;
        }

        $pathPhoto = public_path('upload/SupplierOffer/Photo');
        $pathData  = public_path('upload/SupplierOffer/Data');
        if (!file_exists($pathPhoto)) mkdir($pathPhoto, 0755, true);
        if (!file_exists($pathData))  mkdir($pathData,  0755, true);
        $manager = new ImageManager(driver: new Driver());

        FacadesDB::beginTransaction();
        try {
            $header = supplieroffer::create([
                'UserName'  => $username,
                'TransDate' => $tanggal,
                'RefNo'     => $id_purchaseinquiry,
                'Remarks'   => $catatan,
                'Status'    => 'Draft',
            ]);
            $headerId = $header->ID;

            foreach ($groupOrder as $itemIdx => $linkid) {
                $parts       = explode('-', $linkid);
                $LinkID      = (int)($parts[0] ?? 0);
                $LinkOrd     = (int)($parts[1] ?? 0);
                $itemOrdinal = $itemIdx + 1;

                $qty         = $qtys[$itemIdx]             ?? null;
                $unit        = $units[$itemIdx]            ?? null;
                $prodchinese = $prodchinesenames[$itemIdx] ?? null;

                $item   = supplierofferitem::create([
                    'IDM'     => $headerId,
                    'Ordinal' => $itemOrdinal,
                    'Product' => $prodchinese,
                    'Qty'     => $qty,
                    'Unit'    => $unit,
                    'LinkID'  => $LinkID,
                    'LinkOrd' => $LinkOrd,
                ]);
                $itemId = $item->IDM;

                // ── Per detail row ───────────────────────────────────
                foreach ($groups[$linkid] as $detailIdx => $rowIdx) {
                    $currency = $currencies[$rowIdx] ?? null;
                    $price    = $prices[$rowIdx]     ?? null;
                    $supplier = $suppliers[$rowIdx]  ?? null;
                    $note     = $notes[$rowIdx]      ?? null;

                    
                    // ── Foto Chinese per item (multi file) ───────────────
                    $photoFiles = [];
                    $newFiles   = $request->file('gambarchinese')[$rowIdx] ?? null;
                    if ($newFiles) {
                        if (!is_array($newFiles)) $newFiles = [$newFiles];
                        foreach ($newFiles as $fi => $f) {
                            if ($f && $f->isValid()) {
                                $fname = $id_purchaseinquiry . '_cn_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($fi + 1) . '.jpg';
                                $manager->decodePath($f->getRealPath())
                                    ->scaleDown(width: 1280, height: 1280)
                                    ->save($pathPhoto . '/' . $fname, quality: 85);
                                $photoFiles[] = $fname;
                            }
                        }
                    }

                    // Attachment supplier per detail (multi file)
                    $dataFiles   = [];
                    $detailFiles = $request->file('data_chinese_files')[$rowIdx] ?? [];
                    if (!is_array($detailFiles)) $detailFiles = [$detailFiles];
                    foreach ($detailFiles as $df) {
                        if ($df && $df->isValid()) {
                            $ext   = $df->getClientOriginalExtension();
                            $fname = $id_purchaseinquiry . '_data_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($fi + 1) . '.' . $ext;
                            $df->move($pathData, $fname);
                            $dataFiles[] = $fname;
                        }
                    }

                    supplierofferitemdetail::create([
                        'Ordinal'  => $detailIdx + 1,
                        'Supplier' => $supplier,
                        'Photo'    => !empty($photoFiles) ? json_encode($photoFiles) : null,
                        'Currency' => $currency,
                        'Price'    => $price,
                        'Note'     => $note,
                        'Data'     => !empty($dataFiles) ? json_encode($dataFiles) : null,
                        'LinkID'   => $itemId,
                        'LinkOrd'  => $itemOrdinal,                        
                    ]);
                }
            }

            purchaseinquiry::where('SW', $id_purchaseinquiry)
                ->update(['Status' => 'Offer Created']);

            FacadesDB::commit();
            return response()->json(['success' => true, 'message' => 'Saved successfully'], 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request) {
        $tanggal            = $request->tanggal;
        $catatan            = $request->catatan;
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $linkids    = $request->linkid   ?? [];
        $currencies = $request->currency ?? [];
        $prices     = $request->price    ?? [];
        $suppliers  = $request->supplier ?? [];
        $notes      = $request->note     ?? [];

        $qtys                  = $request->qty                    ?? [];
        $units                 = $request->unit                   ?? [];
        $prodchinesenames      = $request->prodchinesename        ?? [];
        $existingPhotosChinese = $request->existing_photo_chinese ?? [];
        $existingDataJsons     = $request->existing_data_chinese_json ?? [];

        // Kelompokkan index detail row berdasarkan linkid
        $groups     = [];
        $groupOrder = [];
        foreach ($linkids as $i => $linkid) {
            if (!isset($groups[$linkid])) {
                $groups[$linkid] = [];
                $groupOrder[]    = $linkid;
            }
            $groups[$linkid][] = $i;
        }

        $pathPhoto = public_path('upload/SupplierOffer/Photo');
        $pathData  = public_path('upload/SupplierOffer/Data');
        if (!file_exists($pathPhoto)) mkdir($pathPhoto, 0755, true);
        if (!file_exists($pathData))  mkdir($pathData,  0755, true);
        $manager = new ImageManager(driver: new Driver());

        FacadesDB::beginTransaction();
        try {
            $cekData = FacadesDB::selectOne(
                "SELECT * FROM supplieroffer WHERE RefNo = ?",
                [$id_purchaseinquiry]
            );
            if (!$cekData) {
                return response()->json(['success' => false, 'message' => 'Data not found'], 404);
            }
            $headerId = $cekData->ID;

            supplieroffer::where('ID', $headerId)->update([
                'TransDate' => $tanggal,
                'Remarks'   => $catatan,
            ]);

            // Ambil item lama untuk keperluan hapus file
            $existingItems = FacadesDB::select(
                "SELECT ID, Photo FROM supplierofferitem WHERE IDM = ?",
                [$headerId]
            );

            // Kumpulkan semua detail lama per item ID
            $existingDetailsMap = []; // itemId => [detail rows]
            foreach ($existingItems as $ei) {
                $existingDetailsMap[$ei->ID] = FacadesDB::select(
                    "SELECT LinkOrd, Data FROM supplierofferitemdetail WHERE LinkID = ?",
                    [$ei->ID]
                );
                // Hapus detail lama
                FacadesDB::delete(
                    "DELETE FROM supplierofferitemdetail WHERE LinkID = ?",
                    [$ei->ID]
                );
            }
            // Hapus item lama
            supplierofferitem::where('IDM', $headerId)->delete();

            foreach ($groupOrder as $itemIdx => $linkid) {
                $parts       = explode('-', $linkid);
                $LinkID      = (int)($parts[0] ?? 0);
                $LinkOrd     = (int)($parts[1] ?? 0);
                $itemOrdinal = $itemIdx + 1;

                $qty         = $qtys[$itemIdx]             ?? null;
                $unit        = $units[$itemIdx]            ?? null;
                $prodchinese = $prodchinesenames[$itemIdx] ?? null;

                // ── Foto Chinese per item ────────────────────────────
                $photoFiles      = [];
                $existingPhotoJson = $existingPhotosChinese[$itemIdx] ?? null;
                $newFiles          = $request->file('gambarchinese')[$itemIdx] ?? null;

                $hasNewPhoto = false;
                if ($newFiles) {
                    if (!is_array($newFiles)) $newFiles = [$newFiles];
                    foreach ($newFiles as $f) {
                        if ($f && $f->isValid()) { $hasNewPhoto = true; break; }
                    }
                }

                if ($hasNewPhoto) {
                    // Hapus file lama dulu
                    if ($existingPhotoJson) {
                        $oldPhotos = json_decode($existingPhotoJson, true) ?? [];
                        foreach ($oldPhotos as $oldFile) {
                            $oldPath = $pathPhoto . '/' . $oldFile;
                            if (file_exists($oldPath)) unlink($oldPath);
                        }
                    }
                    // Simpan file baru
                    foreach ($newFiles as $fi => $f) {
                        if ($f && $f->isValid()) {
                            $fname = $id_purchaseinquiry . '_cn_' . $itemOrdinal . '_' . ($fi + 1) . '.jpg';
                            $manager->decodePath($f->getRealPath())
                                ->scaleDown(width: 1280, height: 1280)
                                ->save($pathPhoto . '/' . $fname, quality: 85);
                            $photoFiles[] = $fname;
                        }
                    }
                } else {
                    // Tidak ada upload baru, pakai existing
                    if ($existingPhotoJson) {
                        $decoded    = json_decode($existingPhotoJson, true);
                        $photoFiles = is_array($decoded) ? $decoded : [$existingPhotoJson];
                    }
                }

                $item   = supplierofferitem::create([
                    'IDM'     => $headerId,
                    'Ordinal' => $itemOrdinal,
                    'Product' => $prodchinese,
                    'Qty'     => $qty,
                    'Unit'    => $unit,
                    'Photo'   => !empty($photoFiles) ? json_encode($photoFiles) : null,
                    'LinkID'  => $LinkID,
                    'LinkOrd' => $LinkOrd,
                ]);
                $itemId = $item->ID;

                // ── Per detail row ───────────────────────────────────
                foreach ($groups[$linkid] as $detailIdx => $rowIdx) {
                    $currency = $currencies[$rowIdx] ?? null;
                    $price    = $prices[$rowIdx]     ?? null;
                    $supplier = $suppliers[$rowIdx]  ?? null;
                    $note     = $notes[$rowIdx]      ?? null;

                    // Cek apakah ada file baru untuk detail ini
                    $dataFiles   = [];
                    $detailFiles = $request->file('data_chinese_files')[$rowIdx] ?? [];
                    if (!is_array($detailFiles)) $detailFiles = [$detailFiles];

                    $hasNewData = false;
                    foreach ($detailFiles as $df) {
                        if ($df && $df->isValid()) { $hasNewData = true; break; }
                    }

                    if ($hasNewData) {
                        // Hapus file lama dulu
                        $existingDataJson = $existingDataJsons[$rowIdx] ?? null;
                        if ($existingDataJson) {
                            $oldFiles = json_decode($existingDataJson, true) ?? [];
                            foreach ($oldFiles as $oldFile) {
                                $oldPath = $pathData . '/' . $oldFile;
                                if (file_exists($oldPath)) unlink($oldPath);
                            }
                        }
                        // Simpan file baru
                        foreach ($detailFiles as $df) {
                            if ($df && $df->isValid()) {
                                $ext   = $df->getClientOriginalExtension();
                                $fname = $id_purchaseinquiry . '_data_'
                                    . $itemOrdinal . '_' . ($detailIdx + 1)
                                    . '_' . uniqid() . '.' . $ext;
                                $df->move($pathData, $fname);
                                $dataFiles[] = $fname;
                            }
                        }
                    } else {
                        // Tidak ada upload baru, pakai existing
                        $existingDataJson = $existingDataJsons[$rowIdx] ?? null;
                        if ($existingDataJson) {
                            $decoded   = json_decode($existingDataJson, true);
                            $dataFiles = is_array($decoded) ? $decoded : [];
                        }
                    }

                    supplierofferitemdetail::create([
                        'LinkID'   => $itemId,
                        'LinkOrd'  => $detailIdx + 1,
                        'Currency' => $currency,
                        'Price'    => $price,
                        'Supplier' => $supplier,
                        'Note'     => $note,
                        'Data'     => !empty($dataFiles) ? json_encode($dataFiles) : null,
                    ]);
                }
            }

            FacadesDB::commit();
            return response()->json(['success' => true, 'message' => 'Updated successfully'], 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }  

    public function print(Request $request){
        $id = $request->id;

        $getHeader = FacadesDB::select("SELECT *, CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code FROM `supplieroffer` WHERE SW = ?",[$id]);

        if (!$getHeader) {
            $data = $this->SetReturn(false, "Data Not Found", null, null);
            return response()->json($data, 404);
        }
        $Header = $getHeader[0];

        $items = FacadesDB::select("
        SELECT
            A.*,
            B.SW UOM
        FROM
            `supplierofferitem` A
            JOIN unit B ON A.Unit = B.ID
        WHERE
            A.IDM = ?
        ",[$Header->ID]);

        return view('Buying.SupplierOffer.print',compact('Header','items'));
    }
}