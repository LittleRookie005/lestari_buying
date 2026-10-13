<?php

namespace App\Http\Controllers\Buying;

use App\Mail\GeneralMail;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB as FacadesDB;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

use App\Models\erp\supplieroffer;
use App\Models\erp\supplierofferitem;
use App\Models\erp\supplierofferitemdetail;
use App\Models\erp\purchaseinquiry;

use Illuminate\Support\Facades\Mail;

use App\Helpers\StatusTracker;

class SupplierOfferController extends Controller{
    
    private function SetReturn($success, $message, $data, $error)
    {
        return [
            "success" => $success,
            "message" => $message,
            "data"    => $data,
            "error"   => $error
        ];
    }

    // Kode PI: RPI dd/mm/yyyy/ordinal  (alias tabel purchaseinquiry = A)
    private const PI_CODE = "CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(A.SWMonth, 2, '0'), '/', A.SWYear, '/', LPAD(A.SWOrdinal, 3, '0'))";

    /**
     * Item PI yang belum masuk Supplier Offer manapun (Draft ikut "memesan").
     * Dipakai untuk form SO baru & untuk validasi store().
     */
    private function remainingItems($idPI){
        return FacadesDB::select("
            SELECT
                A.Photo, A.Qty, A.Unit, B.SW AS UOM, A.Product,
                NULL AS ProdChinese,
                A.IDM, A.Ordinal, A.Data, A.Note AS NotePI,
                NULL AS idSupplierOffer,
                NULL AS OrdSupOffer
            FROM purchaseinquiryitem A
            JOIN unit B ON A.Unit = B.ID
            WHERE A.IDM = ?
              AND NOT EXISTS (
                    SELECT 1 FROM supplierofferitem C
                    WHERE C.LinkID = A.IDM AND C.LinkOrd = A.Ordinal
              )
            ORDER BY A.Ordinal
        ", [$idPI]);
    }

    // ══════════════════════════════════════════════════════════
    //  INDEX — 1 baris per Supplier Offer + 1 baris "baru" per PI
    //          yang masih punya item belum di-offer (partial offer)
    // ══════════════════════════════════════════════════════════
    public function index(){
        $level    = strtolower(session('LevelUser') ?? '');
        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly($level, 'SO');
        if ($viewOnly && !request()->has('open') && !request()->has('open_id')) {
            return redirect('/');
        }

        $tanggal      = date('Y-m-d');
        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $piCode = self::PI_CODE;

        // Supplier Offer yang sudah ada (Draft / Submitted / ...)
        $existing = FacadesDB::select("
            SELECT
                A.SW,
                A.TransDate,
                B.ID     AS idSO,
                B.Seq,
                B.Remarks,
                B.Status,
                CONCAT({$piCode}, ' - ', B.Seq) Code,
                (SELECT COUNT(*) FROM supplierofferitem C WHERE C.IDM = B.ID) AS ItemCount,
                0 AS RemainingCount
            FROM supplieroffer B
            JOIN purchaseinquiry A ON A.SW = B.RefNo
            WHERE A.Active = 'P'
        ");

        // PI yang masih punya item belum di-offer → baris "Not Created" untuk SO berikutnya
        $pending = FacadesDB::select("
            SELECT * FROM (
                SELECT
                    A.SW,
                    A.TransDate,
                    NULL AS idSO,
                    (SELECT IFNULL(MAX(Seq), 0) + 1 FROM supplieroffer S WHERE S.RefNo = A.SW) AS Seq,
                    A.Remarks,
                    NULL AS Status,
                    {$piCode} Code,
                    (SELECT COUNT(*) FROM purchaseinquiryitem I WHERE I.IDM = A.ID) AS ItemCount,
                    (SELECT COUNT(*) FROM purchaseinquiryitem I
                        WHERE I.IDM = A.ID
                          AND NOT EXISTS (SELECT 1 FROM supplierofferitem C WHERE C.LinkID = I.IDM AND C.LinkOrd = I.Ordinal)
                    ) AS RemainingCount
                FROM purchaseinquiry A
                WHERE A.Active = 'P'
            ) T
            WHERE T.RemainingCount > 0
        ");

        // Gabung & urutkan: PI terbaru dulu, di dalam PI: baris baru dulu lalu Seq menurun
        $dataRFI = array_merge($pending, $existing);
        usort($dataRFI, function ($x, $y) {
            $c = strcmp((string)$y->SW, (string)$x->SW);
            return $c !== 0 ? $c : (((int)$y->Seq) <=> ((int)$x->Seq));
        });

        // Deep-link: ?open_id=<SO ID> atau ?open=<PI SW> (legacy → SO terakhir PI itu / form baru)
        $openId = request('open_id');
        $openSW = request('open');
        if (!$openId && $openSW) {
            $openId = FacadesDB::table('supplieroffer')->where('RefNo', $openSW)->orderByDesc('ID')->value('ID');
        }

        return view('Buying.SupplierOffer.index', compact('tanggal', 'listuom', 'listcurrency', 'dataRFI', 'viewOnly', 'openId', 'openSW'));
    }

    // ══════════════════════════════════════════════════════════
    //  SHOW (AJAX → returns HTML + header)
    //    ?id_supplier_offer=<ID>  → SO yang sudah ada
    //    ?id_purchaseinquiry=<SW> → form SO baru: hanya item yang belum di-offer
    // ══════════════════════════════════════════════════════════
    public function show(Request $request){
        $idSO               = $request->id_supplier_offer;
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");
        $piCode       = self::PI_CODE;

        if ($idSO) {
            $getHeader = FacadesDB::select("
                SELECT
                    A.SW,
                    A.TransDate AS PITransDate,
                    A.Remarks AS PIRemarks,
                    CONCAT({$piCode}, ' - ', B.Seq) Code,
                    A.ID AS idPI,
                    B.ID,
                    B.Seq,
                    B.TransDate,
                    B.Remarks,
                    B.Status AS StatusOffer
                FROM supplieroffer B
                JOIN purchaseinquiry A ON A.SW = B.RefNo
                WHERE B.ID = ?
            ", [$idSO]);
        } else {
            $getHeader = FacadesDB::select("
                SELECT
                    A.SW,
                    A.TransDate AS PITransDate,
                    A.Remarks AS PIRemarks,
                    {$piCode} Code,
                    A.ID AS idPI,
                    NULL AS ID,
                    (SELECT IFNULL(MAX(Seq), 0) + 1 FROM supplieroffer S WHERE S.RefNo = A.SW) AS Seq,
                    NULL AS TransDate,
                    NULL AS Remarks,
                    NULL AS StatusOffer
                FROM purchaseinquiry A
                WHERE A.SW = ? AND A.Active = 'P'
            ", [$id_purchaseinquiry]);
        }

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $Header = $getHeader[0];

        if ($Header->ID) {
            // Item milik SO ini saja
            $items = FacadesDB::select("
                SELECT
                    A.Photo, A.Qty, A.Unit, B.SW AS UOM, A.Product,
                    C.Product AS ProdChinese,
                    A.IDM, A.Ordinal, A.Data, A.Note AS NotePI,
                    C.IDM AS idSupplierOffer,
                    C.Ordinal AS OrdSupOffer
                FROM supplierofferitem C
                JOIN purchaseinquiryitem A ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
                JOIN unit B ON A.Unit = B.ID
                WHERE C.IDM = ?
                ORDER BY C.Ordinal
            ", [$Header->ID]);
        } else {
            $items = $this->remainingItems($Header->idPI);
            if (empty($items)) {
                return response()->json($this->SetReturn(false, __('messages.no_remaining_items'), null, null), 404);
            }
        }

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

        // Info: masih ada berapa item PI yang belum di-offer (di luar SO ini)
        $Header->Remaining = \App\Helpers\StatusTracker::countRemainingPIItems($Header->idPI);

        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly(strtolower(session('LevelUser') ?? ''), 'SO');
        $returnHTML = view('Buying.SupplierOffer.show', compact(
            'items', 'listuom', 'Header', 'listcurrency', 'viewOnly'
        ))->render();

        return response()->json($this->SetReturn(true, __('messages.success'), [
            'html'   => $returnHTML,
            'items'  => $items,
            'header' => $Header,
        ], null), 200);
    }

    // ══════════════════════════════════════════════════════════
    //  STORE (new offer)
    // ══════════════════════════════════════════════════════════
    public function store(Request $request){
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

        // Group detail rows by linkid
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

        if (empty($groupOrder)) {
            return response()->json(['success' => false, 'message' => __('messages.select_at_least_one_item')], 422);
        }

        FacadesDB::beginTransaction();
        try {
            // Partial offer: pastikan item yang dipilih belum ada di SO lain (anti balapan)
            foreach ($groupOrder as $linkid) {
                [$lid, $lord] = array_pad(explode('-', $linkid), 2, 0);
                $taken = FacadesDB::selectOne("SELECT 1 AS x FROM supplierofferitem WHERE LinkID = ? AND LinkOrd = ? LIMIT 1", [(int)$lid, (int)$lord]);
                if ($taken) {
                    FacadesDB::rollBack();
                    return response()->json(['success' => false, 'message' => __('messages.item_already_offered')], 422);
                }
            }

            $seq = (int) FacadesDB::table('supplieroffer')->where('RefNo', $id_purchaseinquiry)->max('Seq') + 1;

            $header = supplieroffer::create([
                'UserName'  => $username,
                'TransDate' => $tanggal,
                'RefNo'     => $id_purchaseinquiry,
                'Seq'       => $seq,
                'Remarks'   => $catatan,
                'Status'    => 'Draft',
                'Active'    => 'A'
            ]);
            $headerId = $header->ID;
            // Nama file harus unik per SO (1 PI bisa punya banyak SO)
            $filePrefix = $id_purchaseinquiry . '_so' . $headerId;

            foreach ($groupOrder as $itemIdx => $linkid) {
                $parts       = explode('-', $linkid);
                $LinkID      = (int)($parts[0] ?? 0);
                $LinkOrd     = (int)($parts[1] ?? 0);
                $itemOrdinal = $itemIdx + 1;

                $item = supplierofferitem::create([
                    'IDM'     => $headerId,
                    'Ordinal' => $itemOrdinal,
                    'Product' => $prodchinesenames[$itemIdx] ?? null,
                    'Qty'     => isset($qtys[$itemIdx]) ? \App\Helpers\NumberParser::toFloat($qtys[$itemIdx]) : null,
                    'Unit'    => $units[$itemIdx] ?? null,
                    'LinkID'  => $LinkID,
                    'LinkOrd' => $LinkOrd,
                ]);
                $itemId = $item->IDM;

                foreach ($groups[$linkid] as $detailIdx => $rowIdx) {
                    // ── Photo Chinese ──
                    $photoFiles = [];
                    $newFiles   = $request->file("gambarchinese.{$rowIdx}");
                    if ($newFiles) {
                        if (!is_array($newFiles)) $newFiles = [$newFiles];
                        foreach ($newFiles as $fi => $f) {
                            if ($f && $f->isValid()) {
                                $fname = $filePrefix . '_cn_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($fi + 1) . '.jpg';
                                $manager->decodePath($f->getRealPath())
                                    ->scaleDown(width: 1280, height: 1280)
                                    ->save($pathPhoto . '/' . $fname, quality: 85);
                                $photoFiles[] = $fname;
                            }
                        }
                    }

                    // ── Data attachment ── (FIX: $fi variable scope bug)
                    $dataFiles   = [];
                    $detailFiles = $request->file("data_chinese_files.{$rowIdx}") ?? [];
                    if (!is_array($detailFiles)) $detailFiles = [$detailFiles];
                    foreach ($detailFiles as $dfi => $df) {
                        if ($df && $df->isValid()) {
                            $ext   = $df->getClientOriginalExtension();
                            $fname = $filePrefix . '_data_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($dfi + 1) . '.' . $ext;
                            $df->move($pathData, $fname);
                            $dataFiles[] = $fname;
                        }
                    }

                    supplierofferitemdetail::create([
                        'Ordinal'  => $detailIdx + 1,
                        'Supplier' => $suppliers[$rowIdx] ?? null,
                        'Photo'    => !empty($photoFiles) ? json_encode($photoFiles) : null,
                        'Currency' => $currencies[$rowIdx] ?? null,
                        'Price'    => isset($prices[$rowIdx]) && $prices[$rowIdx] !== '' ? \App\Helpers\NumberParser::toFloat($prices[$rowIdx]) : null,
                        'Note'     => $notes[$rowIdx] ?? null,
                        'Data'     => !empty($dataFiles) ? json_encode($dataFiles) : null,
                        'LinkID'   => $itemId,
                        'LinkOrd'  => $itemOrdinal,
                    ]);
                }
            }

            // purchaseinquiry::where('SW', $id_purchaseinquiry)
            //     ->update(['Status' => 'On Process']);

            StatusTracker::onSave('SO', $headerId);

            FacadesDB::commit();
            return response()->json(['success' => true, 'message' => __('messages.success'), 'id_supplier_offer' => $headerId], 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ══════════════════════════════════════════════════════════
    //  UPDATE
    // ══════════════════════════════════════════════════════════
    public function update(Request $request){
        $tanggal            = $request->tanggal;
        $catatan            = $request->catatan;
        $id_purchaseinquiry = $request->id_purchaseinquiry;
        $idSO               = $request->id_supplier_offer;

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

        if (empty($groupOrder)) {
            return response()->json(['success' => false, 'message' => __('messages.select_at_least_one_item')], 422);
        }

        FacadesDB::beginTransaction();
        try {
            $cekData = FacadesDB::selectOne("SELECT * FROM supplieroffer WHERE ID = ?", [$idSO]);
            if (!$cekData) {
                return response()->json(['success' => false, 'message' => __('messages.data_not_found')], 404);
            }
            if ($cekData->Status !== 'Draft') {
                return response()->json(['success' => false, 'message' => __('messages.only_draft_editable')], 422);
            }
            $headerId   = $cekData->ID;
            $filePrefix = $id_purchaseinquiry . '_so' . $headerId;

            // Item yang dipilih tidak boleh milik SO lain (item yang di-uncheck kembali ke pool)
            foreach ($groupOrder as $linkid) {
                [$lid, $lord] = array_pad(explode('-', $linkid), 2, 0);
                $taken = FacadesDB::selectOne("SELECT 1 AS x FROM supplierofferitem WHERE LinkID = ? AND LinkOrd = ? AND IDM <> ? LIMIT 1", [(int)$lid, (int)$lord, $headerId]);
                if ($taken) {
                    FacadesDB::rollBack();
                    return response()->json(['success' => false, 'message' => __('messages.item_already_offered')], 422);
                }
            }

            supplieroffer::where('ID', $headerId)->update([
                'TransDate' => $tanggal,
                'Remarks'   => $catatan,
            ]);

            // Delete old items
            $oldItems = FacadesDB::select("SELECT IDM, Ordinal FROM supplierofferitem WHERE IDM = ?", [$headerId]);
            foreach ($oldItems as $oi) {
                supplierofferitemdetail::where('LinkID', $oi->IDM)->where('LinkOrd', $oi->Ordinal)->delete();
            }
            supplierofferitem::where('IDM', $headerId)->delete();

            foreach ($groupOrder as $itemIdx => $linkid) {
                $parts       = explode('-', $linkid);
                $LinkID      = (int)($parts[0] ?? 0);
                $LinkOrd     = (int)($parts[1] ?? 0);
                $itemOrdinal = $itemIdx + 1;

                $item = supplierofferitem::create([
                    'IDM'     => $headerId,
                    'Ordinal' => $itemOrdinal,
                    'Product' => $prodchinesenames[$itemIdx] ?? null,
                    'Qty'     => isset($qtys[$itemIdx]) ? \App\Helpers\NumberParser::toFloat($qtys[$itemIdx]) : null,
                    'Unit'    => $units[$itemIdx] ?? null,
                    'LinkID'  => $LinkID,
                    'LinkOrd' => $LinkOrd,
                ]);
                $itemId = $item->IDM;

                foreach ($groups[$linkid] as $detailIdx => $rowIdx) {
                    // ── Photo Chinese ──
                    $photoFiles        = [];
                    $existingPhotoJson = $existingPhotosChinese[$rowIdx] ?? null;
                    $newFiles          = $request->file("gambarchinese.{$rowIdx}");

                    $hasNewPhoto = false;
                    if ($newFiles) {
                        if (!is_array($newFiles)) $newFiles = [$newFiles];
                        foreach ($newFiles as $f) {
                            if ($f && $f->isValid()) { $hasNewPhoto = true; break; }
                        }
                    }

                    if ($hasNewPhoto) {
                        // Delete old photos
                        if ($existingPhotoJson) {
                            $oldPhotos = json_decode($existingPhotoJson, true) ?? [];
                            foreach ($oldPhotos as $oldFile) {
                                $oldPath = $pathPhoto . '/' . $oldFile;
                                if (file_exists($oldPath)) unlink($oldPath);
                            }
                        }
                        foreach ($newFiles as $fi => $f) {
                            if ($f && $f->isValid()) {
                                $fname = $filePrefix . '_cn_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($fi + 1) . '.jpg';
                                $manager->decodePath($f->getRealPath())
                                    ->scaleDown(width: 1280, height: 1280)
                                    ->save($pathPhoto . '/' . $fname, quality: 85);
                                $photoFiles[] = $fname;
                            }
                        }
                    } else {
                        if ($existingPhotoJson) {
                            $decoded    = json_decode($existingPhotoJson, true);
                            $photoFiles = is_array($decoded) ? $decoded : [$existingPhotoJson];
                        }
                    }

                    // ── Data attachment ──
                    $dataFiles   = [];
                    $detailFiles = $request->file("data_chinese_files.{$rowIdx}") ?? [];
                    if (!is_array($detailFiles)) $detailFiles = [$detailFiles];

                    $hasNewData = false;
                    foreach ($detailFiles as $df) {
                        if ($df && $df->isValid()) { $hasNewData = true; break; }
                    }

                    if ($hasNewData) {
                        $existingDataJson = $existingDataJsons[$rowIdx] ?? null;
                        if ($existingDataJson) {
                            $oldFiles = json_decode($existingDataJson, true) ?? [];
                            foreach ($oldFiles as $oldFile) {
                                $oldPath = $pathData . '/' . $oldFile;
                                if (file_exists($oldPath)) unlink($oldPath);
                            }
                        }
                        foreach ($detailFiles as $dfi => $df) {
                            if ($df && $df->isValid()) {
                                $ext   = $df->getClientOriginalExtension();
                                $fname = $filePrefix . '_data_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($dfi + 1) . '.' . $ext;
                                $df->move($pathData, $fname);
                                $dataFiles[] = $fname;
                            }
                        }
                    } else {
                        $existingDataJson = $existingDataJsons[$rowIdx] ?? null;
                        if ($existingDataJson) {
                            $decoded   = json_decode($existingDataJson, true);
                            $dataFiles = is_array($decoded) ? $decoded : [];
                        }
                    }

                    supplierofferitemdetail::create([
                        'Ordinal'  => $detailIdx + 1,
                        'Supplier' => $suppliers[$rowIdx] ?? null,
                        'Photo'    => !empty($photoFiles) ? json_encode($photoFiles) : null,
                        'Currency' => $currencies[$rowIdx] ?? null,
                        'Price'    => isset($prices[$rowIdx]) && $prices[$rowIdx] !== '' ? \App\Helpers\NumberParser::toFloat($prices[$rowIdx]) : null,
                        'Note'     => $notes[$rowIdx] ?? null,
                        'Data'     => !empty($dataFiles) ? json_encode($dataFiles) : null,
                        'LinkID'   => $itemId,
                        'LinkOrd'  => $itemOrdinal
                    ]);
                }
            }

            FacadesDB::commit();
            return response()->json(['success' => true, 'message' => __('messages.update_success'), 'id_supplier_offer' => $headerId], 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ══════════════════════════════════════════════════════════
    //  SUBMIT (send email)
    // ══════════════════════════════════════════════════════════
    public function submit(Request $request){
        $idSO     = $request->id_supplier_offer;
        $emailRaw = $request->email_tujuan ?? '';

        $getHeader = $this->getSoHeader($idSO);
        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        if ($getHeader->Status !== 'Draft') {
            return response()->json($this->SetReturn(false, __('messages.only_draft_editable'), null, null), 422);
        }

        // Payload email dibangun via helper buildSoMailData() (dipakai bersama assignmentAdd).

        FacadesDB::beginTransaction();
        try {
            supplieroffer::where('ID', $getHeader->idSupplierOffer)->update([
                'Status' => 'Submitted',
                'Active' => 'P',
                "TransDate" => date('Y-m-d')
            ]);

            // purchaseinquiry::where('ID', $getHeader->idPurchaseInquiry)->update([
            //     'Status' => 'Offered',
            // ]);

            $username = session('UserEntry');
            $now      = date('Y-m-d H:i:s');

            $msg = __('messages.submit_success');
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    // Kirim email + catat log — logika SAMA dengan assignmentAdd (helper bersama)
                    [$sentOk, $failed] = $this->sendSoEmailsAndLog($getHeader, $emailList, $username, $now);
                    if (!empty($sentOk)) {
                        $msg .= ' ' . __('messages.email_sent_to') . ': ' . implode(', ', $sentOk) . '.';
                    }
                    if (!empty($failed)) {
                        $msg .= ' ' . __('messages.failed_send_email_msg') . implode(', ', $failed) . '.';
                    }

                    // ── Assign To: dokumen ditugaskan ke tiap email ──
                    $assignNote = trim((string) $request->input('assign_note', ''));
                    foreach ($emailList as $email) {
                        FacadesDB::table('document_assignments')->updateOrInsert(
                            ['Module' => 'SO', 'DocID' => $getHeader->idSupplierOffer, 'AssignedEmail' => $email],
                            [
                                'DocCode'     => $getHeader->Code,
                                'AssignedBy'  => $username,
                                'Description' => $assignNote !== '' ? $assignNote : null,
                                'Status'      => 'Open',
                                'ClosedAt'    => null,
                                'created_at'  => $now,
                            ]
                        );
                    }
                } else {
                    $msg .= __('messages.skip_email_msg');
                }
            }

            // Mail::to($email_tujuan)->send(new GeneralMail($data, $subject, 'Buying.SupplierOffer.mail'));
            StatusTracker::onSubmit('SO', $getHeader->idSupplierOffer);

            FacadesDB::commit();

            return response()->json($this->SetReturn(true, $msg, [
                'id_purchaseinquiry' => $getHeader->SW,
                'id_supplier_offer'  => $getHeader->idSupplierOffer,
            ], null), 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();
            // return response()->json($this->SetReturn(false, "Submit Failed", null, [
            return response()->json($this->SetReturn(false, __('messages.submit_failed'), null, [
                ['error' => $e->getMessage()],
            ]), 500);
        }
    }

    // ══════════════════════════════════════════════════════════
    //  PRINT
    // ══════════════════════════════════════════════════════════
    public function print(Request $request)
    {
        $idSO   = $request->id_supplier_offer;
        $piCode = self::PI_CODE;

        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("
            SELECT
                A.SW, A.ID AS idPI,
                CONCAT({$piCode}, ' - ', B.Seq) Code,
                B.ID, B.Seq, B.TransDate, B.Remarks, B.Status AS StatusOffer
            FROM supplieroffer B
            JOIN purchaseinquiry A ON A.SW = B.RefNo
            WHERE B.ID = ?
        ", [$idSO]);

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $Header = $getHeader[0];

        $items = FacadesDB::select("
            SELECT
                A.Photo, A.Qty, A.Unit, B.SW AS UOM, A.Product,
                C.Product AS ProdChinese,
                A.IDM, A.Ordinal, A.Data, A.Note AS NotePI,
                C.IDM AS idSupplierOffer,
                C.Ordinal AS OrdSupOffer
            FROM supplierofferitem C
            JOIN purchaseinquiryitem A ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
            JOIN unit B ON A.Unit = B.ID
            WHERE C.IDM = ?
            ORDER BY C.Ordinal
        ", [$Header->ID]);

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

        return view('Buying.SupplierOffer.print', compact('items', 'listuom', 'Header', 'listcurrency'));
    }

    // ══════════════════════════════════════════════════════════
    //  ASSIGN TO / EMAIL ACTIVITY  (konsep sama dengan Purchase Inquiry)
    // ══════════════════════════════════════════════════════════

    // Aktivitas dokumen: riwayat email terkirim + daftar assignment (email)
    public function activity(Request $request){
        $key = $request->id_supplier_offer ?? $request->id_purchaseinquiry ?? $request->id;
        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        // email_logs/document_assignments memakai DocID = ID numerik supplieroffer
        $docId = $this->resolveDocId($key);
        if (!$docId) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='SO' AND DocID=? ORDER BY ID DESC", [$docId]);
        $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='SO' AND DocID=? ORDER BY ID DESC", [$docId]);

        return response()->json($this->SetReturn(true, 'OK', ['emails' => $emails, 'assignments' => $assignments], null), 200);
    }

    // Resolusi ID supplieroffer (utama) atau RefNo (= PI SW, legacy → SO terakhir)
    private function resolveDocId($key){
        if (is_numeric($key)) {
            $hdr = FacadesDB::selectOne("SELECT ID FROM supplieroffer WHERE ID = ? LIMIT 1", [$key]);
            if ($hdr) return $hdr->ID;
        }
        $hdr2 = FacadesDB::selectOne("SELECT ID FROM supplieroffer WHERE RefNo = ? ORDER BY ID DESC LIMIT 1", [$key]);
        return $hdr2 ? $hdr2->ID : null;
    }

    // Tutup / buka kembali sebuah assignment
    public function assignmentStatus(Request $request){
        $assignId = $request->assignment_id;
        $status   = $request->status === 'Closed' ? 'Closed' : 'Open';
        if (!$assignId) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        FacadesDB::table('document_assignments')
            ->where('ID', $assignId)
            ->update([
                'Status'   => $status,
                'ClosedAt' => $status === 'Closed' ? date('Y-m-d H:i:s') : null,
            ]);
        return response()->json($this->SetReturn(true, __('messages.update_success'), null, null), 200);
    }

    // Tambah assignee (email) + selalu kirim email. Anti-dobel: email yang sudah Open dilewati.
    public function assignmentAdd(Request $request){
        $key      = $request->id_supplier_offer ?? $request->id_purchaseinquiry ?? $request->id;
        $emailRaw = $request->emails ?? $request->email_tujuan ?? '';
        $note     = trim((string) $request->input('assign_note', ''));

        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $getHeader = $this->getSoHeader($key);
        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $emailList = array_values(array_unique(array_filter(
            array_map('trim', explode(',', $emailRaw)),
            fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
        )));
        if (empty($emailList)) {
            return response()->json($this->SetReturn(false, __('messages.email_cannot_be_null'), null, null), 422);
        }

        // Buang email yang SUDAH di-assign (status Open) supaya tidak dobel & tidak kirim ulang.
        $existingOpen = FacadesDB::select("SELECT LOWER(AssignedEmail) AS e FROM document_assignments WHERE Module='SO' AND DocID=? AND Status='Open'", [$getHeader->idSupplierOffer]);
        $existingSet  = array_map(fn($r) => $r->e, $existingOpen);
        $skipped   = [];
        $newEmails = [];
        foreach ($emailList as $email) {
            if (in_array(strtolower($email), $existingSet, true)) {
                $skipped[] = $email;
            } else {
                $newEmails[] = $email;
            }
        }

        if (empty($newEmails)) {
            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='SO' AND DocID=? ORDER BY ID DESC", [$getHeader->idSupplierOffer]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='SO' AND DocID=? ORDER BY ID DESC", [$getHeader->idSupplierOffer]);
            return response()->json($this->SetReturn(false, __('messages.email_already_assigned') . ' (' . implode(', ', $skipped) . ')', [
                'assignments' => $assignments, 'emails' => $emails, 'skipped' => $skipped,
            ], null), 409);
        }

        $username = session('UserEntry');
        $now      = date('Y-m-d H:i:s');

        FacadesDB::beginTransaction();
        try {
            foreach ($newEmails as $email) {
                FacadesDB::table('document_assignments')->updateOrInsert(
                    ['Module' => 'SO', 'DocID' => $getHeader->idSupplierOffer, 'AssignedEmail' => $email],
                    [
                        'DocCode'     => $getHeader->Code,
                        'AssignedBy'  => $username,
                        'Description' => $note !== '' ? $note : null,
                        'Status'      => 'Open',
                        'ClosedAt'    => null,
                        'created_at'  => $now,
                    ]
                );
            }

            // Kirim email HANYA ke email baru (anti-dobel). Logika kirim SAMA dengan submit.
            [$sentOk, $failed, $errors] = $this->sendSoEmailsAndLog($getHeader, $newEmails, $username, $now);

            FacadesDB::commit();

            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='SO' AND DocID=? ORDER BY ID DESC", [$getHeader->idSupplierOffer]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='SO' AND DocID=? ORDER BY ID DESC", [$getHeader->idSupplierOffer]);

            $msg = __('messages.assigned_success');
            if (!empty($sentOk)) $msg .= ' ' . __('messages.email_sent_to') . ': ' . implode(', ', $sentOk) . '.';
            if (!empty($failed)) $msg .= ' ' . __('messages.failed_send_email_msg') . implode(', ', $failed) . '.';
            if (!empty($skipped)) $msg .= ' ' . __('messages.already_assigned_skipped') . ': ' . implode(', ', $skipped) . '.';

            return response()->json($this->SetReturn(true, $msg, [
                'assignments' => $assignments,
                'emails'      => $emails,
                'sent'        => $sentOk,
                'failed'      => $failed,
                'errors'      => $errors,
                'skipped'     => $skipped,
                'email_sent'  => !empty($sentOk),
            ], null), 200);
        } catch (\Exception $e) {
            FacadesDB::rollBack();
            return response()->json($this->SetReturn(false, __('messages.submit_failed'), null, [["error" => $e->getMessage()]]), 500);
        }
    }

    // Header SO (untuk membangun email) berdasarkan ID supplieroffer (atau RefNo legacy)
    private function getSoHeader($key){
        $docId = $this->resolveDocId($key);
        if (!$docId) return null;
        $h = FacadesDB::select("
            SELECT
                A.ID AS idSupplierOffer,
                B.ID AS idPurchaseInquiry,
                B.SW,
                A.Seq,
                A.TransDate,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(B.SWMonth, 2, '0'), '/', B.SWYear, '/', LPAD(B.SWOrdinal, 3, '0'), ' - ', A.Seq) Code,
                A.Status,
                A.Remarks
            FROM supplieroffer A
            JOIN purchaseinquiry B ON A.RefNo = B.SW
            WHERE A.ID = ?
        ", [$docId]);
        return $h ? $h[0] : null;
    }

    // Kirim email Supplier Offer + catat ke email_logs (dipakai submit & assignmentAdd)
    private function sendSoEmailsAndLog($getHeader, array $emailList, $username, $now){
        [$mailData, $subject] = $this->buildSoMailData($getHeader);
        $sent = []; $failed = []; $errors = [];
        foreach ($emailList as $email) {
            $status = 'Sent'; $error = null;
            try {
                Mail::to($email)->send(new GeneralMail($mailData, $subject, 'Buying.SupplierOffer.mail'));
                $sent[] = $email;
            } catch (\Exception $e) {
                $status = 'Failed'; $error = $e->getMessage();
                $failed[] = $email;
                $errors[] = $email . ': ' . $e->getMessage();
            }
            FacadesDB::table('email_logs')->insert([
                'Module'     => 'SO',
                'DocID'      => $getHeader->idSupplierOffer,
                'DocCode'    => $getHeader->Code,
                'Recipient'  => $email,
                'Subject'    => $subject,
                'Status'     => $status,
                'Error'      => $error,
                'SentBy'     => $username,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        return [$sent, $failed, $errors];
    }

    // Bangun payload email Supplier Offer (dipindah dari submit, dipakai bersama)
    private function buildSoMailData($getHeader){
        $items = FacadesDB::select("
            SELECT
                B.Photo, B.Product, B.Qty, C.SW AS UOM, B.Note,
                B.Data AS DataPI,
                A.Product AS ProdChinese,
                A.IDM, A.Ordinal
            FROM supplierofferitem A
            JOIN purchaseinquiryitem B ON A.LinkID = B.IDM AND A.LinkOrd = B.Ordinal
            JOIN unit C ON A.Unit = C.ID
            WHERE A.IDM = ?
        ", [$getHeader->idSupplierOffer]);

        $supplierOfferDetails = FacadesDB::select("
            SELECT
                SOD.Ordinal, SOD.Supplier,
                SOD.Photo AS PhotoChinese,
                SOD.Price, SOD.Note,
                SOD.Data AS DataChinese,
                SOD.LinkID, SOD.LinkOrd,
                C.SW AS CurrencyLabel
            FROM supplierofferitem SO
            JOIN supplierofferitemdetail SOD ON SO.IDM = SOD.LinkID AND SO.Ordinal = SOD.LinkOrd
            LEFT JOIN unit C ON SOD.Currency = C.ID
            WHERE SOD.LinkID = ?
            ORDER BY SO.Ordinal
        ", [$getHeader->idSupplierOffer]);

        $detailsByLink = [];
        foreach ($supplierOfferDetails as $sod) {
            $k = $sod->LinkID . '-' . $sod->LinkOrd;
            $detailsByLink[$k][] = $sod;
        }

        $attachFilePaths = [];
        $formattedItems  = [];

        foreach ($items as $item) {
            $linkKey  = $item->IDM . '-' . $item->Ordinal;
            $sodItems = $detailsByLink[$linkKey] ?? [new \stdClass()];

            $images = [];
            if ($item->Photo) {
                $path = public_path('upload/PurchaseInquiry/Photo/' . $item->Photo);
                if (file_exists($path)) $images[$item->Photo] = $path;
            }

            $piFiles    = [];
            $piFilesRaw = json_decode($item->DataPI ?? '[]', true) ?? [];
            foreach ($piFilesRaw as $file) {
                $filePath = public_path('upload/PurchaseInquiry/Data/' . $file);
                $piFiles[] = ['name' => $file, 'path' => $filePath];
                if (file_exists($filePath)) {
                    $attachFilePaths[] = ['path' => $filePath, 'name' => $file];
                }
            }

            $formattedDetails = [];
            foreach ($sodItems as $sod) {
                $supFiles    = [];
                $supFilesRaw = json_decode($sod->DataChinese ?? '[]', true) ?? [];
                foreach ($supFilesRaw as $file) {
                    $filePath   = public_path('upload/SupplierOffer/Data/' . $file);
                    $supFiles[] = ['name' => $file, 'path' => $filePath];
                    if (file_exists($filePath)) {
                        $attachFilePaths[] = ['path' => $filePath, 'name' => $file];
                    }
                }

                $chineseImages    = [];
                $chinesePhotosRaw = json_decode($sod->PhotoChinese ?? '[]', true) ?? [];
                foreach ($chinesePhotosRaw as $photo) {
                    $path = public_path('upload/SupplierOffer/Photo/' . $photo);
                    if (file_exists($path)) $chineseImages[$photo] = $path;
                }

                $formattedDetails[] = [
                    'currency_label' => $sod->CurrencyLabel ?? null,
                    'price'          => $sod->Price ?? null,
                    'supplier'       => $sod->Supplier ?? null,
                    'note'           => $sod->Note ?? null,
                    'chinese_images' => $chineseImages,
                    'supplier_files' => $supFiles,
                ];
            }

            $formattedItems[] = [
                'photo'        => $item->Photo ?? null,
                'photo_path'   => $images,
                'product_name' => $item->Product ?? null,
                'prod_chinese' => $item->ProdChinese ?? null,
                'qty'          => $item->Qty ?? null,
                'unit_label'   => $item->UOM ?? null,
                'pi_files'     => $piFiles,
                'details'      => $formattedDetails,
            ];
        }

        $data = [
            'id_supplier_offer' => $getHeader->SW ?? '-',
            'tanggal'           => $getHeader->TransDate ?? null,
            'refno'             => $getHeader->Code ?? '-',
            'status'            => $getHeader->Status ?? '-',
            'catatan'           => $getHeader->Remarks ?? null,
            'items'             => $formattedItems,
            '_attach_files'     => $attachFilePaths,
        ];

        $subject = 'Purchase Information - ' . $getHeader->Code . ' - ' . $getHeader->TransDate;

        return [$data, $subject];
    }
}