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

class SupplierOfferController extends Controller
{
    private function SetReturn($success, $message, $data, $error)
    {
        return [
            "success" => $success,
            "message" => $message,
            "data"    => $data,
            "error"   => $error
        ];
    }

    // ══════════════════════════════════════════════════════════
    //  INDEX
    // ══════════════════════════════════════════════════════════
    public function index(){
        $level    = strtolower(session('LevelUser') ?? '');
        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly($level, 'SO');
        if ($viewOnly && !request()->has('open')) {
            return redirect('/');
        }

        $tanggal      = date('Y-m-d');
        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $dataRFI = FacadesDB::select("
            SELECT
                A.SW,
                A.TransDate,
                B.Remarks,
                B.Status,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(A.SWMonth, 2, '0'), '/', A.SWYear, '/', LPAD(A.SWOrdinal, 3, '0')) Code
            FROM purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
            WHERE A.Active = 'P'
            ORDER BY A.ID DESC
        ");

        return view('Buying.SupplierOffer.index', compact('tanggal', 'listuom', 'listcurrency', 'dataRFI', 'viewOnly'));
    }

    // ══════════════════════════════════════════════════════════
    //  SHOW (AJAX → returns HTML + header)
    // ══════════════════════════════════════════════════════════
    public function show(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("
            SELECT
                A.SW,
                A.TransDate AS PITransDate,
                A.Remarks AS PIRemarks,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(A.SWMonth, 2, '0'), '/', A.SWYear, '/', LPAD(A.SWOrdinal, 3, '0')) Code,
                A.ID AS idPI,
                B.ID,
                B.TransDate,
                B.Remarks,
                B.Status AS StatusOffer
            FROM purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
            WHERE A.SW = ? AND A.Active = 'P'
        ", [$id_purchaseinquiry]);

        if (!$getHeader) {
            // return response()->json($this->SetReturn(false, "Data Not Found", null, null), 404);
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

                $item = supplierofferitem::create([
                    'IDM'     => $headerId,
                    'Ordinal' => $itemOrdinal,
                    'Product' => $prodchinesenames[$itemIdx] ?? null,
                    'Qty'     => $qtys[$itemIdx] ?? null,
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
                                $fname = $id_purchaseinquiry . '_cn_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($fi + 1) . '.jpg';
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
                            $fname = $id_purchaseinquiry . '_data_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($dfi + 1) . '.' . $ext;
                            $df->move($pathData, $fname);
                            $dataFiles[] = $fname;
                        }
                    }

                    supplierofferitemdetail::create([
                        'Ordinal'  => $detailIdx + 1,
                        'Supplier' => $suppliers[$rowIdx] ?? null,
                        'Photo'    => !empty($photoFiles) ? json_encode($photoFiles) : null,
                        'Currency' => $currencies[$rowIdx] ?? null,
                        'Price'    => $prices[$rowIdx] ?? null,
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
            return response()->json(['success' => true, 'message' => __('messages.success')], 200);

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

        FacadesDB::beginTransaction();
        try {
            $cekData = FacadesDB::selectOne("SELECT * FROM supplieroffer WHERE RefNo = ?", [$id_purchaseinquiry]);
            if (!$cekData) {
                // return response()->json(['success' => false, 'message' => 'Data not found'], 404);
                return response()->json(['success' => false, 'message' => __('messages.data_not_found')], 404);
            }
            $headerId = $cekData->ID;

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
                    'Qty'     => $qtys[$itemIdx] ?? null,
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
                                $fname = $id_purchaseinquiry . '_cn_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($fi + 1) . '.jpg';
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
                                $fname = $id_purchaseinquiry . '_data_' . $itemOrdinal . '_' . ($detailIdx + 1) . '_' . ($dfi + 1) . '.' . $ext;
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
                        'Price'    => $prices[$rowIdx] ?? null,
                        'Note'     => $notes[$rowIdx] ?? null,
                        'Data'     => !empty($dataFiles) ? json_encode($dataFiles) : null,
                        'LinkID'   => $itemId,
                        'LinkOrd'  => $itemOrdinal
                    ]);
                }
            }

            FacadesDB::commit();
            return response()->json(['success' => true, 'message' => __('messages.update_success')], 200);

        } catch (Exception $e) {
            FacadesDB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ══════════════════════════════════════════════════════════
    //  SUBMIT (send email)
    // ══════════════════════════════════════════════════════════
    public function submit(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;
        // $email_tujuan       = $request->email_tujuan;
        $emailRaw       = $request->email_tujuan ?? '';

        $getHeader = FacadesDB::select("
            SELECT
                A.ID AS idSupplierOffer,
                B.ID AS idPurchaseInquiry,
                B.SW,
                A.TransDate,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(B.SWMonth, 2, '0'), '/', B.SWYear, '/', LPAD(B.SWOrdinal, 3, '0')) Code,
                A.Status,
                A.Remarks
            FROM supplieroffer A
            JOIN purchaseinquiry B ON A.RefNo = B.SW
            WHERE B.SW = ?
        ", [$id_purchaseinquiry]);

        if (!$getHeader) {
            // return response()->json($this->SetReturn(false, "Data not Found", null, null), 404);
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $getHeader = $getHeader[0];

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
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("
            SELECT
                A.SW, A.ID AS idPI,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(A.SWMonth, 2, '0'), '/', A.SWYear, '/', LPAD(A.SWOrdinal, 3, '0')) Code,
                B.ID, B.TransDate, B.Remarks, B.Status AS StatusOffer
            FROM purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
            WHERE A.SW = ?
        ", [$id_purchaseinquiry]);

        if (!$getHeader) {
            // return response()->json($this->SetReturn(false, "Data Not Found", null, null), 404);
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

        return view('Buying.SupplierOffer.print', compact('items', 'listuom', 'Header', 'listcurrency'));
    }

    // ══════════════════════════════════════════════════════════
    //  ASSIGN TO / EMAIL ACTIVITY  (konsep sama dengan Purchase Inquiry)
    // ══════════════════════════════════════════════════════════

    // Aktivitas dokumen: riwayat email terkirim + daftar assignment (email)
    public function activity(Request $request){
        $key = $request->id_purchaseinquiry ?? $request->id;
        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        // Frontend mengirim RefNo (= PI SW); email_logs/document_assignments memakai DocID = ID numerik supplieroffer
        $docId = $this->resolveDocId($key);
        if (!$docId) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='SO' AND DocID=? ORDER BY ID DESC", [$docId]);
        $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='SO' AND DocID=? ORDER BY ID DESC", [$docId]);

        return response()->json($this->SetReturn(true, 'OK', ['emails' => $emails, 'assignments' => $assignments], null), 200);
    }

    // Resolusi RefNo (= PI SW) atau ID -> ID numerik supplieroffer
    private function resolveDocId($key){
        $hdr = FacadesDB::selectOne("SELECT ID FROM supplieroffer WHERE RefNo = ? LIMIT 1", [$key]);
        if ($hdr) return $hdr->ID;
        if (is_numeric($key)) {
            $hdr2 = FacadesDB::selectOne("SELECT ID FROM supplieroffer WHERE ID = ? LIMIT 1", [$key]);
            if ($hdr2) return $hdr2->ID;
        }
        return null;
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
        $key      = $request->id_purchaseinquiry ?? $request->id;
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

    // Header SO (untuk membangun email) berdasarkan RefNo (= PI SW)
    private function getSoHeader($key){
        $h = FacadesDB::select("
            SELECT
                A.ID AS idSupplierOffer,
                B.ID AS idPurchaseInquiry,
                B.SW,
                A.TransDate,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(B.SWMonth, 2, '0'), '/', B.SWYear, '/', LPAD(B.SWOrdinal, 3, '0')) Code,
                A.Status,
                A.Remarks
            FROM supplieroffer A
            JOIN purchaseinquiry B ON A.RefNo = B.SW
            WHERE B.SW = ?
        ", [$key]);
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