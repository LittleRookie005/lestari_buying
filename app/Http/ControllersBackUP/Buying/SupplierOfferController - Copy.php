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

    // ── Helper function (taruh di atas submit method atau di trait) ──
    private function imageToBase64(string $path): ?string
    {
        if (!file_exists($path)) return null;
        $mime = mime_content_type($path);
        $data = base64_encode(file_get_contents($path));
        return "data:{$mime};base64,{$data}";
    }    

    public function index(){
        $tanggal = date('Y-m-d');

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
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
            A.Active = 'P'
        ORDER BY
            A.ID DESC
        ");

        return view('Buying.SupplierOffer.index',compact('tanggal','listuom','dataRFI'));
    }

    public function show(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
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
            AND A.Active = 'P'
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
                'Active'    => 'A'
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

            // Hapus item lama
            supplierofferitem::where('IDM', $headerId)->delete();
            supplierofferitemdetail::where('LinkID', $headerId)->delete();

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

                    // ── Foto Chinese per item ────────────────────────────
                    $photoFiles      = [];
                    $existingPhotoJson = $existingPhotosChinese[$rowIdx] ?? null;
                    $newFiles          = $request->file('gambarchinese')[$rowIdx] ?? null;

                    $hasNewPhoto = !empty($newFiles) && collect($newFiles)
                    ->filter(fn($f) => $f && $f->isValid())->count() > 0;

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
                                $fname = $id_purchaseinquiry . '_cn_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($fi + 1) . '.jpg';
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
                        'Ordinal'  => $detailIdx + 1,
                        'Supplier' => $supplier,
                        'Photo'    => !empty($photoFiles) ? json_encode($photoFiles) : null,
                        'Currency' => $currency,
                        'Price'    => $price,
                        'Note'     => $note,
                        'Data'     => !empty($dataFiles) ? json_encode($dataFiles) : null,
                        'LinkID'   => $itemId,
                        'LinkOrd'  => $itemOrdinal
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

    public function submit(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;
        $email_tujuan       = $request->email_tujuan;

        // ── Header ──────────────────────────────────────────────
        $getHeader = FacadesDB::select("
            SELECT
                A.ID idSupplierOffer,
                B.ID idPurchaseInquiry,
                B.SW,
                A.TransDate,
                CONCAT('PI/',B.SWYear,'/',LPAD(B.SWMonth,2,'0'),'/',LPAD(B.SWOrdinal,3,'0')) Code,
                A.`Status`,
                A.Remarks
            FROM
                `supplieroffer` A
                JOIN purchaseinquiry B ON A.RefNo = B.SW
            WHERE
                B.SW = ?
        ", [$id_purchaseinquiry]);

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, "Data not Found", null, null), 404);
        }
        $getHeader = $getHeader[0];

        // ── Items + Details ──────────────────────────────────────
        $items = FacadesDB::select("
            SELECT
                B.Photo,
                B.Product,
                B.Qty,
                C.SW UOM,
                B.Note,
                B.`Data` DataPI,
                A.Product ProdChinese,
                A.IDM,
                A.Ordinal
            FROM
                supplierofferitem A
                JOIN purchaseinquiryitem B ON A.LinkID = B.IDM AND A.LinkOrd = B.Ordinal
                JOIN unit C ON A.Unit = C.ID
            WHERE
                A.IDM = ?
        ", [$getHeader->idSupplierOffer]);

        // ── Supplier Offer details (currency, price, supplier, note, files) ──
        $supplierOfferDetails = FacadesDB::select("
            SELECT
                SOD.Ordinal,
                SOD.Supplier,
                SOD.Photo PhotoChinese,
                SOD.Price,
                SOD.Note,
                SOD.Data DataChinese,
                SOD.LinkID,
                SOD.LinkOrd,
                C.SW CurrencyLabel 
            FROM
                supplierofferitem SO
                JOIN supplierofferitemdetail SOD ON SO.IDM = SOD.LinkID AND SO.Ordinal = SOD.LinkOrd
                LEFT JOIN unit C ON SOD.Currency = C.ID 
            WHERE
                SOD.LinkID = ?
            ORDER BY
                SO.Ordinal
        ", [$getHeader->idSupplierOffer]);

        // Group supplier offer details by linkid (IDM-Ordinal)
        $detailsByLink = [];
        foreach ($supplierOfferDetails as $sod) {
            $key = $sod->LinkID . '-' . $sod->LinkOrd;
            $detailsByLink[$key][] = $sod;
        }

        // ── Build $data['items'] ─────────────────────────────────
        $attachFilePaths = []; // untuk attach langsung ke email
        $formattedItems  = [];

        $formattedItems = [];
        foreach ($items as $item) {
            $linkKey  = $item->IDM . '-' . $item->Ordinal;
            $sodItems = $detailsByLink[$linkKey] ?? [[]]; // minimal 1 detail kosong

            // Photo PI
            // $photoUrl = null;
            // if ($item->Photo) {
            //     $photoUrl = asset('upload/PurchaseInquiry/Photo/' . $item->Photo);
            // }

            // ── Photo PI → base64 ──
            // $photoBase64 = null;
            // if ($item->Photo) {
            //     $photoBase64 = $this->imageToBase64(
            //         public_path('upload/PurchaseInquiry/Photo/' . $item->Photo)
            //     );
            // }            

            $images = [];
            if ($item->Photo) {
                $path = public_path('upload/PurchaseInquiry/Photo/' . $item->Photo);
                if (file_exists($path)) {
                    $images[$item->Photo] = $path;
                }
            }            

            // Attachment PI
            // $piFiles     = [];
            // $piFilesRaw  = json_decode($item->Data ?? '[]', true) ?? [];
            // foreach ($piFilesRaw as $file) {
            //     $filePath = public_path('upload/PurchaseInquiry/Data/' . $file);
            //     $piFiles[] = [
            //         'name' => $file,
            //         'url'  => asset('upload/PurchaseInquiry/Data/' . $file),
            //     ];
            //     if (file_exists($filePath)) {
            //         $attachFilePaths[] = ['path' => $filePath, 'name' => $file];
            //     }
            // }

            // ── Attachment PI ── tambah 'path'
            $piFiles    = [];
            $piFilesRaw = json_decode($item->DataPI ?? '[]', true) ?? [];
            foreach ($piFilesRaw as $file) {
                $filePath = public_path('upload/PurchaseInquiry/Data/' . $file);
                $piFiles[] = [
                    'name' => $file,
                    'path' => $filePath,  // ← tambah ini
                ];
                if (file_exists($filePath)) {
                    $attachFilePaths[] = ['path' => $filePath, 'name' => $file];
                }
            }          

            // Per-detail: currency, price, supplier, note, supplier files, chinese photos
            $formattedDetails = [];
            foreach ($sodItems as $sod) {
                // Supplier attachment files
                // $supFiles    = [];
                // $supFilesRaw = json_decode($sod->DataChinese ?? '[]', true) ?? [];
                // foreach ($supFilesRaw as $file) {
                //     $filePath  = public_path('upload/SupplierOffer/Data/' . $file);
                //     $supFiles[] = [
                //         'name' => $file,
                //         'url'  => asset('upload/SupplierOffer/Data/' . $file),
                //     ];
                //     if (file_exists($filePath)) {
                //         $attachFilePaths[] = ['path' => $filePath, 'name' => $file];
                //     }
                // }

                // ── Supplier attachment files ── tambah 'path'
                $supFiles    = [];
                $supFilesRaw = json_decode($sod->DataChinese ?? '[]', true) ?? [];
                foreach ($supFilesRaw as $file) {
                    $filePath   = public_path('upload/SupplierOffer/Data/' . $file);
                    $supFiles[] = [
                        'name' => $file,
                        'path' => $filePath,  // ← tambah ini
                    ];
                    if (file_exists($filePath)) {
                        $attachFilePaths[] = ['path' => $filePath, 'name' => $file];
                    }
                }               

                // Supplier chinese photos
                // $chinesePhotos    = [];
                // $chinesePhotosRaw = json_decode($sod->PhotoChinese ?? '[]', true) ?? [];
                // foreach ($chinesePhotosRaw as $photo) {
                //     $chinesePhotos[] = asset('upload/SupplierOffer/Photo/' . $photo);
                // }

                // Chinese photos → base64
                // $chinesePhotos    = [];
                // $chinesePhotosRaw = json_decode($sod->PhotoChinese ?? '[]', true) ?? [];
                // foreach ($chinesePhotosRaw as $photo) {
                //     $b64 = $this->imageToBase64(
                //         public_path('upload/SupplierOffer/Photo/' . $photo)
                //     );
                //     if ($b64) $chinesePhotos[] = $b64;
                // }   
                
                // ── Chinese photos → path array ──
                $chineseImages    = [];
                $chinesePhotosRaw = json_decode($sod->PhotoChinese ?? '[]', true) ?? [];
                foreach ($chinesePhotosRaw as $photo) {
                    $path = public_path('upload/SupplierOffer/Photo/' . $photo);
                    if (file_exists($path)) {
                        $chineseImages[$photo] = $path;
                    }
                }                

                $formattedDetails[] = [
                    'currency_label' => $sod->CurrencyLabel ?? null,
                    'price'          => $sod->Price         ?? null,
                    'supplier'       => $sod->Supplier      ?? null,
                    'note'           => $sod->Note          ?? null,
                    'chinese_images' => $chineseImages,
                    'supplier_files' => $supFiles,
                ];
            }

            $formattedItems[] = [
                'photo'        => $item->Photo ?? null,
                'photo_path'    => $images,               // ← base64 data URI
                // 'photo_url'    => $photoUrl,
                'product_name' => $item->Product    ?? null,
                'prod_chinese' => $item->ProdChinese ?? null,
                'qty'          => $item->Qty         ?? null,
                'unit_label'   => $item->UOM         ?? null,
                'pi_files'     => $piFiles,
                'details'      => $formattedDetails,
            ];
        }

        // ── Final $data untuk blade ──────────────────────────────
        $data = [
            'id_supplier_offer' => $getHeader->SW ?? '-',
            'tanggal'           => $getHeader->TransDate ?? null,
            'refno'             => $getHeader->Code ?? '-',
            'status'            => $getHeader->Status ?? '-',
            'catatan'           => $getHeader->Remarks ?? null,
            'items'             => $formattedItems,
            '_attach_files'     => $attachFilePaths, // dipakai Mailable, tidak ditampilkan di blade
            // '_attach_files'     => [], // dipakai Mailable, tidak ditampilkan di blade
        ];

        $subject = 'Purchase Information - ' . $getHeader->Code . ' - ' . $getHeader->TransDate;

        // ── Transaction + Send ───────────────────────────────────
        FacadesDB::beginTransaction();
        try {
            supplieroffer::where('ID', $getHeader->idSupplierOffer)->update([
                'Status' => 'Sent',
                'Active' => 'P'
            ]);

            purchaseinquiry::where('ID', $getHeader->idPurchaseInquiry)->update([
                'Status' => 'Offer Received',
            ]);

            Mail::to($email_tujuan)->send(new GeneralMail($data, $subject, 'Buying.SupplierOffer.mail'));

            FacadesDB::commit();

            $result = $this->SetReturn(true, "Submit Success, Email sent to " . $email_tujuan, [
                'id_purchaseinquiry' => $getHeader->SW,
            ], null);

            return response()->json($result, 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();

            $result = $this->SetReturn(false, "Submit Failed", null, [
                ['error' => $e->getMessage()],
            ]);
            return response()->json($result, 500);
        }
    }

    public function print(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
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

        return view('Buying.SupplierOffer.print',compact('items','listuom','Header','listcurrency'));
    }
}