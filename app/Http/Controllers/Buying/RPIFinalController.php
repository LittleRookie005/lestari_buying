<?php

namespace App\Http\Controllers\Buying;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB as FacadesDB;

use App\Mail\GeneralMail;
use Illuminate\Support\Facades\Mail;

use App\Helpers\StatusTracker;

class RPIFinalController extends Controller{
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
        $level    = strtolower(session('LevelUser') ?? '');
        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly($level, 'RPIF');
        if ($viewOnly && !request()->has('open') && !request()->has('open_id')) {
            return redirect('/');
        }

        $today = date('Y-m-d');

        // Partial offer: 1 baris per Supplier Offer yang sudah submit (tiap SO → RPI Final sendiri)
        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $dataRFI = FacadesDB::select("
            SELECT
                A.SW,
                B.ID idSO,
                B.Seq,
                A.TransDate,
                C.Remarks,
                C.`Status`,
                C.TransDate TransDateFinal,
                CONCAT(
                    'RPI ',
                    LPAD( DAY ( CASE WHEN C.ID IS NOT NULL THEN C.TransDate ELSE A.TransDate END ), 2, '0' ),
                    '/',
                    LPAD( CASE WHEN C.ID IS NOT NULL THEN MONTH ( C.TransDate ) ELSE A.SWMonth END, 2, '0' ),
                    '/',
                    A.SWYear, '/',
                    LPAD( A.SWOrdinal, 3, '0' ),
                    CASE WHEN C.ID IS NOT NULL THEN ' - F' ELSE ' - ' END, B.Seq
                    ) Code
            FROM
                supplieroffer B
                JOIN purchaseinquiry A ON A.SW = B.RefNo
                LEFT JOIN rpifinal C ON C.LinkSO = B.ID
            WHERE
                A.Active = 'P'
                AND B.Active = 'P'
            ORDER BY
            A.ID DESC,
            B.Seq DESC,
            C.ID DESC
        ");

        // Deep-link: ?open_id=<SO ID> atau ?open=<PI SW> (legacy → SO terakhir yang submit)
        $openId = request('open_id');
        if (!$openId && request('open')) {
            $openId = FacadesDB::table('supplieroffer')->where('RefNo', request('open'))->where('Active', 'P')->orderByDesc('ID')->value('ID');
        }

        return view('Buying.RPIFinal.index',compact('today','listuom','dataRFI','viewOnly','openId'));
    }

    public function show(Request $request){
        $idSO = $request->id_supplier_offer;

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("
        SELECT
            A.SW,
            DATE_FORMAT(IFNULL(C.TransDate, CURDATE()), '%d %M %Y') TransDate,
            C.Remarks Remarks,
            C.`Status` Status,
            CONCAT(
                'RPI ',
                LPAD( DAY ( CASE WHEN C.ID IS NOT NULL THEN C.TransDate ELSE A.TransDate END ), 2, '0' ),
                '/',
                LPAD( CASE WHEN C.ID IS NOT NULL THEN MONTH ( C.TransDate ) ELSE A.SWMonth END, 2, '0' ),
                '/',
                A.SWYear, '/',
                LPAD( A.SWOrdinal, 3, '0' ),
                CASE WHEN C.ID IS NOT NULL THEN ' - F' ELSE ' - ' END, B.Seq
            ) Code,
            A.ID idPI,
            B.Status StatusOffer,
            B.ID idSO,
            B.Seq,
            C.ID idRPIF
        FROM
            supplieroffer B
            JOIN purchaseinquiry A ON A.SW = B.RefNo
            LEFT JOIN rpifinal C ON C.LinkSO = B.ID
        WHERE
            B.ID = ?
            AND A.Active = 'P'
            AND B.Active = 'P'
        ",[$idSO]);

        if (!$getHeader) {
            // $data = $this->SetReturn(false, "Data Not Found", null, null);
            $data = $this->SetReturn(false, __('messages.data_not_found'), null, null);
            return response()->json($data, 404);
        }
        $Header = $getHeader[0];

        // $mode = match($Header->Status) {
        //     'Draft' => 'view',
        //     'Submitted' => 'submitted',
        //     default => 'create',
        // };        

        $mode = match (true) {
            empty($Header->Status) => 'create',
            $Header->Status === 'Draft' => 'view',
            default => 'submitted',
        };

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
            JOIN supplierofferitem C ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
            JOIN unit B ON A.Unit = B.ID
        WHERE
            A.IDM = ?
            AND C.IDM = ?
        ORDER BY C.Ordinal
        ",[$Header->idPI, $Header->idSO]);
        
        $countDetails = 0;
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
                    LinkID = ?
                    AND LinkOrd = ?
            ", [$value->idSupplierOffer, $value->OrdSupOffer]);

            if ($getDetail) {
                $items[$key]->Detail = $getDetail;
                $countDetails += count($getDetail);
                $items[$key]->CountOffers = count($getDetail);

                $minPrice = min(array_map(fn($d) => (float)$d->Price, $getDetail));
                foreach ($items[$key]->Detail as $dk => $detail) {
                    $items[$key]->Detail[$dk]->IsCheapest = ((float)$detail->Price === $minPrice);
                }                
            }else{
                $items[$key]->Detail = [];
                $items[$key]->CountOffers = 0;
            }
        }

        $countItems = count($items);

        // Retrieve saved RPI Final selections
        // $savedSelections = [];
        // if ($Header->idRPIF) {
        //     $rows = FacadesDB::select("
        //         SELECT 
        //             R.LinkOrd,
        //             R.LinkDetail,
        //             R.Qty,
        //             R.Price,
        //             R.Supplier,
        //             R.Product,
        //             R.ProductChinese,
        //             UC.SW  AS CurrencySW,
        //             UU.SW  AS UnitSW
        //         FROM rpifinalitem R
        //         JOIN unit UC ON R.Currency = UC.ID
        //         JOIN unit UU ON R.Unit     = UU.ID
        //         WHERE R.IDM = ?
        //         ORDER BY R.Ordinal
        //     ", [$Header->idRPIF]);

        //     foreach ($rows as $r) {
        //         $savedSelections["{$r->LinkOrd}-{$r->LinkDetail}"] = [
        //             'Qty'           => $r->Qty,
        //             'Price'         => $r->Price,
        //             'Supplier'      => $r->Supplier,
        //             'Product'       => $r->Product,
        //             'ProductChinese'=> $r->ProductChinese,
        //             'Currency'      => $r->CurrencySW,
        //             'UOM'           => $r->UnitSW,
        //         ];
        //     }
        // }       

        // $jsData = collect($items)->flatMap(function($item) {
        //     return collect($item->Detail)->mapWithKeys(function($detail) use ($item) {
        //         return [
        //             $item->Ordinal . '-' . $detail->Ordinal => [
        //                 'item'      => (int) $item->Ordinal,
        //                 'product_name' => $item->Product,
        //                 'chinese_name' => $item->ProdChinese,
        //                 'qty'       => (float) $item->Qty,
        //                 'qty_original'   => (float) $item->Qty,
        //                 'uom'       => $item->UOM,
        //                 'supplier'  => $detail->Supplier,
        //                 'cur'       => $detail->Kurs,
        //                 'price_fmt'    => number_format($detail->Price, 2),
        //                 'price_raw'    => (float) $detail->Price,
        //                 'price_original' => (float) $detail->Price,
        //                 'linkID'    => (int) ($detail->LinkID ?? 0),
        //                 'linkOrd'   => (int) ($detail->LinkOrd ?? 0),
        //                 'detailOrd' => (int) $detail->Ordinal,
        //             ]
        //         ];
        //     });
        // })->all();        

        // ── Build savedSelections ──
        $savedSelections = [];
        if ($Header->idRPIF) {
            $rows = FacadesDB::select("
                SELECT 
                    R.LinkOrd,
                    R.LinkDetail,
                    R.Qty,
                    R.Price,
                    R.Supplier,
                    R.Product,
                    R.ProductChinese,
                    UC.SW AS CurrencySW,
                    UU.SW AS UnitSW
                FROM rpifinalitem R
                JOIN unit UC ON R.Currency = UC.ID
                JOIN unit UU ON R.Unit = UU.ID
                WHERE R.IDM = ?
                ORDER BY R.Ordinal
            ", [$Header->idRPIF]);

            foreach ($rows as $r) {
                // Key: "LinkOrd-LinkDetail" → cocok dengan OrdSupOffer + detail Ordinal asli
                $savedSelections["{$r->LinkOrd}-{$r->LinkDetail}"] = [
                    'Qty'            => $r->Qty,
                    'Price'          => $r->Price,
                    'Supplier'       => $r->Supplier,
                    'Product'        => $r->Product,
                    'ProductChinese' => $r->ProductChinese,
                    'Currency'       => $r->CurrencySW,
                    'UOM'            => $r->UnitSW,
                ];
            }
        }

        // ── Filter & renumber untuk Draft/Submitted (sudah pernah save) ──
        if ($Header->idRPIF && in_array($Header->Status, ['Submitted'])) {

            // 1. Filter detail per item: hanya yang ada di rpifinalitem
            foreach ($items as $key => $value) {
                $items[$key]->Detail = array_values(array_filter(
                    $items[$key]->Detail,
                    fn($d) => isset($savedSelections["{$value->OrdSupOffer}-{$d->Ordinal}"])
                ));
                $items[$key]->CountOffers = count($items[$key]->Detail);
            }

            // 2. Filter item yang semua detail-nya terhapus
            $items = array_values(array_filter(
                $items,
                fn($item) => count($item->Detail) > 0
            ));

            // 3. Simpan OriginalOrdinal sebelum renumber (untuk remap savedSelections)
            foreach ($items as $i => $item) {
                $items[$i]->OriginalOrdinal = $item->Ordinal;
                foreach ($item->Detail as $j => $detail) {
                    $items[$i]->Detail[$j]->OriginalOrdinal = $detail->Ordinal;
                }
            }

            // 4. Renumber
            foreach ($items as $i => $item) {
                $items[$i]->Ordinal = $i + 1;
                foreach ($item->Detail as $j => $detail) {
                    $items[$i]->Detail[$j]->Ordinal = $j + 1;
                }
            }

            $countItems = count($items);

            // 5. Remap savedSelections ke key ordinal baru
            $remappedSaved = [];
            foreach ($items as $item) {
                foreach ($item->Detail as $detail) {
                    $oldKey = "{$item->OrdSupOffer}-{$detail->OriginalOrdinal}";
                    if (isset($savedSelections[$oldKey])) {
                        $newKey = "{$item->Ordinal}-{$detail->Ordinal}";
                        $remappedSaved[$newKey] = $savedSelections[$oldKey];
                    }
                }
            }
            $savedSelections = $remappedSaved;
        }

        // ── Build jsData ──
        $jsData = collect($items)->flatMap(function($item) {
            return collect($item->Detail)->mapWithKeys(function($detail) use ($item) {
                return [
                    $item->Ordinal . '-' . $detail->Ordinal => [
                        'item'           => (int) $item->Ordinal,
                        'product_name'   => $item->Product,
                        'chinese_name'   => $item->ProdChinese,
                        'qty'            => (float) $item->Qty,
                        'qty_original'   => (float) $item->Qty,
                        'uom'            => $item->UOM,
                        'supplier'       => $detail->Supplier,
                        'cur'            => $detail->Kurs,
                        'price_fmt'      => number_format($detail->Price, 2),
                        'price_raw'      => (float) $detail->Price,
                        'price_original' => (float) $detail->Price,
                        'linkID'         => (int) ($detail->LinkID ?? 0),
                        'linkOrd'        => (int) ($detail->LinkOrd ?? 0),
                        'detailOrd'      => (int) $detail->Ordinal,
                    ]
                ];
            });
        })->all();        

        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly(strtolower(session('LevelUser') ?? ''), 'RPIF');
        $returnHTML = view('Buying.RPIFinal.show', compact(
            'Header','items','listuom','listcurrency','countItems','countDetails','jsData', 'savedSelections','mode','viewOnly'
        ))->render();
 
        return response()->json($this->SetReturn(true, __('messages.success'), [
            'html'   => $returnHTML,
            'items'  => $items,
            'header' => $Header,
        ], null), 200);        
    }

    // ── Save Draft / Update Draft ────────────────────────────────
    public function store(Request $request){
        $payload = $request->json()->all();
        $idPI    = $payload['id_purchaseinquiry'];
        $idSO    = $payload['id_supplier_offer'] ?? null;
        $remarks = $payload['remarks'] ?? null;

        $so = DB::table('supplieroffer')->where('ID', $idSO)->where('Active', 'P')->first();
        if (!$so) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        DB::beginTransaction();
        try {
            // 1 RPI Final per Supplier Offer (partial offer)
            $existing = DB::table('rpifinal')->where('LinkSO', $idSO)->first();

            if ($existing) {
                if ($existing->Status !== 'Submitted') {
                    DB::table('rpifinal')
                        ->where('ID', $existing->ID)
                        ->update([
                            'TransDate' => now()->toDateString(),
                            'Remarks'   => $remarks
                        ]);
                }
                $idRPIF = $existing->ID;
                DB::table('rpifinalitem')->where('IDM', $idRPIF)->delete();
            } else {
                $idRPIF = DB::table('rpifinal')->insertGetId([
                    'RefNo'     => $so->RefNo,
                    'LinkSO'    => $idSO,
                    'UserName'  => session('UserEntry'),
                    'TransDate' => now()->toDateString(),
                    'Status'    => 'Draft',
                    'Active'    => 'A',
                    'Remarks'   => $remarks
                ]);
            }

            foreach ($payload['selections'] as $i => $sel) {
                $idUOM = DB::table('unit')->where('SW', $sel['uom'])->first()->ID;
                $idCurrency = DB::table('unit')->where('SW', $sel['currency'])->first()->ID;

                DB::table('rpifinalitem')->insert([
                    'IDM'           => $idRPIF,
                    'Ordinal'       => $i + 1,
                    'Product'       => $sel['product'],
                    'ProductChinese'=> $sel['product_chinese'],
                    'Qty'           => $sel['qty'],
                    'Unit'          => $idUOM,
                    'Currency'      => $idCurrency,
                    'Price'         => $sel['price'],
                    'Supplier'      => $sel['supplier'],
                    'LinkID'        => $sel['link_id'],
                    'LinkOrd'       => $sel['link_ord'],
                    'LinkDetail'    => $sel['detail_ordinal'],
                ]);
            }

            StatusTracker::onSave('PIF', $idRPIF);

            // DB::table('supplieroffer')
            //     ->where('RefNo', $idPI)
            //     ->update(['Status' => 'Closed']);

            DB::commit();
            // $msg = $existing ? 'RPI Final updated successfully.' : 'RPI Final draft saved successfully.';
            $msg = $existing ? __('messages.updated_successfully') : __('messages.save_success');
            return response()->json($this->SetReturn(true, $msg, ['idRPIF' => $idRPIF], null));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }    

    // ── Finalize RPI: update status + send email ───────────────────
    public function submit(Request $request){
        $payload  = $request->json()->all();
        $idRPIF   = $payload['id_rpif'];
        $emailRaw = $payload['emails'] ?? '';

        DB::beginTransaction();
        try {
            $rpif = DB::table('rpifinal')->where('ID', $idRPIF)->first();
            if (!$rpif) {
                // return response()->json($this->SetReturn(false, 'RPI Final not found.', null, null), 404);
                return response()->json($this->SetReturn(false, __('messages.rpi_final_not_found'), null, null), 404);
            }
            if ($rpif->Status === 'Submitted') {
                // return response()->json($this->SetReturn(false, 'RPI Final has already been finalized.', null, null), 422);
                return response()->json($this->SetReturn(false, __('messages.rpi_final_already_finalized'), null, null), 422);
            }

            // Get all items with unit join
            $items = FacadesDB::select("
                SELECT
                    R.Ordinal, R.Product, R.ProductChinese,
                    R.Qty, R.Price, R.Supplier, R.Note,
                    UC.SW AS CurrencySW,
                    UU.SW AS UnitSW
                FROM rpifinalitem R
                JOIN unit UC ON R.Currency = UC.ID
                JOIN unit UU ON R.Unit     = UU.ID
                WHERE R.IDM = ?
                ORDER BY R.Ordinal
            ", [$idRPIF]);

            // Update status
            DB::table('rpifinal')
                ->where('ID', $idRPIF)
                ->update([
                    'Status' => 'Submitted',
                    'Active' => 'P'
                ]);

            // DB::table('supplieroffer')
            //     ->where('RefNo', $rpif->RefNo)
            //     ->update(['Status' => 'RPI Final']);

            // DB::table('purchaseinquiry')
            //     ->where('SW', $rpif->RefNo)
            //     ->update(['Status' => 'Closed']);

            StatusTracker::onSubmit('PIF', $idRPIF);

            DB::commit();

            // ── Send email + catat log + assignment (logika SAMA dengan assignmentAdd) ──
            $username = session('UserEntry');
            $now      = date('Y-m-d H:i:s');

            $msg = __('messages.rpi_final_finalized');
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    $hdr = $this->getRpifHeader($idRPIF);
                    [$sentOk, $failed] = $this->sendRpifEmailsAndLog($hdr, $emailList, $username, $now);
                    if (!empty($sentOk)) $msg .= ' ' . __('messages.email_sent_to') . ': ' . implode(', ', $sentOk) . '.';
                    if (!empty($failed)) $msg .= ' ' . __('messages.failed_send_email_msg') . implode(', ', $failed) . '.';

                    foreach ($emailList as $email) {
                        FacadesDB::table('document_assignments')->updateOrInsert(
                            ['Module' => 'RPIF', 'DocID' => $idRPIF, 'AssignedEmail' => $email],
                            [
                                'DocCode'     => $hdr->Code ?? null,
                                'AssignedBy'  => $username,
                                'Description' => null,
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

            return response()->json($this->SetReturn(true, $msg, ['id_supplier_offer' => $rpif->LinkSO], null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }

    public function print(Request $request){
        $id_rpif = $request->id_rpif;

        $Header = DB::selectOne("
            SELECT
                A.ID idRPIF,
                A.RefNo,
                A.TransDate,
                A.STATUS,
                A.Remarks,
                CONCAT(
                    'RPI ',
                    DAY ( A.TransDate ),
                    '/',
                    LPAD( MONTH ( A.TransDate ), 2, '0' ),
                    '/',
                LPAD( B.SWOrdinal, 3, '0' ), ' - F', IFNULL(S.Seq, 1)) AS CODE
            FROM
                rpifinal A
                JOIN purchaseinquiry B ON A.RefNo = B.SW
                LEFT JOIN supplieroffer S ON S.ID = A.LinkSO
            WHERE
                A.ID = ?
        ", [$id_rpif]);

        if (!$Header) abort(404);

        $items = DB::select("
            SELECT
                A.IDM,
                A.Ordinal,
                A.Product,
                A.ProductChinese,
                A.Qty,
                UU.SW Unit,
                A.Price,
                UC.SW Currency,
                A.Supplier,
                A.Note,
                C.Photo PhotoChinese,
                D.Photo PhotoPI
            FROM
                rpifinalitem A
                JOIN supplierofferitemdetail C ON A.LinkID = C.LinkID AND A.LinkOrd = C.LinkOrd AND A.LinkDetail = C.Ordinal
                JOIN supplierofferitem B ON C.LinkID = B.IDM AND C.LinkOrd = B.Ordinal
                JOIN purchaseinquiryitem D ON B.LinkID = D.IDM AND B.LinkOrd = D.Ordinal
                JOIN unit UU ON A.Unit = UU.ID
                JOIN unit UC ON A.Currency = UC.ID
            WHERE
                A.IDM = ?
            ORDER BY
                A.Ordinal
        ", [$id_rpif]);

        return view('Buying.RPIFinal.print', compact('Header', 'items'));
    }

    // ══════════════════════════════════════════════════════════
    //  ASSIGN TO / EMAIL ACTIVITY  (konsep sama dengan Purchase Inquiry)
    // ══════════════════════════════════════════════════════════

    public function activity(Request $request){
        $key = $request->id_rpif ?? $request->id_purchaseinquiry ?? $request->id;
        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $docId = $this->resolveDocId($key);
        if (!$docId) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='RPIF' AND DocID=? ORDER BY ID DESC", [$docId]);
        $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='RPIF' AND DocID=? ORDER BY ID DESC", [$docId]);

        return response()->json($this->SetReturn(true, 'OK', ['emails' => $emails, 'assignments' => $assignments], null), 200);
    }

    // Tambah assignee (email) + selalu kirim email. Anti-dobel: email yang sudah Open dilewati.
    public function assignmentAdd(Request $request){
        $key      = $request->id_rpif ?? $request->id_purchaseinquiry ?? $request->id;
        $emailRaw = $request->emails ?? $request->email_tujuan ?? '';

        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $getHeader = $this->getRpifHeader($key);
        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        // Hanya boleh assign/kirim email kalau dokumen SUDAH disubmit (Active 'P'). Draft belum boleh.
        if (($getHeader->Status ?? '') !== 'Submitted' && ($getHeader->Active ?? '') !== 'P') {
            return response()->json($this->SetReturn(false, __('messages.document_not_submitted'), null, null), 422);
        }

        $emailList = array_values(array_unique(array_filter(
            array_map('trim', explode(',', $emailRaw)),
            fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
        )));
        if (empty($emailList)) {
            return response()->json($this->SetReturn(false, __('messages.email_cannot_be_null'), null, null), 422);
        }

        // Buang email yang SUDAH di-assign (Open) supaya tidak dobel & tidak kirim ulang.
        $existingOpen = FacadesDB::select("SELECT LOWER(AssignedEmail) AS e FROM document_assignments WHERE Module='RPIF' AND DocID=? AND Status='Open'", [$getHeader->ID]);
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
            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='RPIF' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='RPIF' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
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
                    ['Module' => 'RPIF', 'DocID' => $getHeader->ID, 'AssignedEmail' => $email],
                    [
                        'DocCode'     => $getHeader->Code ?? null,
                        'AssignedBy'  => $username,
                        'Description' => null,
                        'Status'      => 'Open',
                        'ClosedAt'    => null,
                        'created_at'  => $now,
                    ]
                );
            }

            [$sentOk, $failed, $errors] = $this->sendRpifEmailsAndLog($getHeader, $newEmails, $username, $now);

            FacadesDB::commit();

            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='RPIF' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='RPIF' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);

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
            return response()->json($this->SetReturn(false, $e->getMessage(), null, [["error" => $e->getMessage()]]), 500);
        }
    }

    // Resolusi ID rpifinal (utama) atau RefNo (= PI SW, legacy → RPI Final terakhir)
    private function resolveDocId($key){
        if (is_numeric($key)) {
            $hdr = FacadesDB::selectOne("SELECT ID FROM rpifinal WHERE ID = ? LIMIT 1", [$key]);
            if ($hdr) return $hdr->ID;
        }
        $h2 = FacadesDB::selectOne("SELECT ID FROM rpifinal WHERE RefNo = ? ORDER BY ID DESC LIMIT 1", [$key]);
        return $h2 ? $h2->ID : null;
    }

    // Header RPI Final (untuk email) berdasarkan ID (atau RefNo legacy)
    private function getRpifHeader($key){
        $docId = $this->resolveDocId($key);
        if (!$docId) return null;
        $h = FacadesDB::select("
            SELECT A.ID, A.RefNo, A.LinkSO, A.TransDate, A.Remarks, A.Status, A.Active,
                   CONCAT('RPI ', DAY(A.TransDate), '/', LPAD(MONTH(A.TransDate), 2, '0'), '/', LPAD(B.SWOrdinal, 3, '0'), ' - F', IFNULL(S.Seq, 1)) AS Code
            FROM rpifinal A
            JOIN purchaseinquiry B ON A.RefNo = B.SW
            LEFT JOIN supplieroffer S ON S.ID = A.LinkSO
            WHERE A.ID = ?
        ", [$docId]);
        return $h ? $h[0] : null;
    }

    // Kirim email RPI Final + catat ke email_logs (dipakai submit & assignmentAdd)
    private function sendRpifEmailsAndLog($getHeader, array $emailList, $username, $now){
        [$mailData, $subject] = $this->buildRpifMailData($getHeader);
        $sent = []; $failed = []; $errors = [];
        foreach ($emailList as $email) {
            $status = 'Sent'; $error = null;
            try {
                Mail::to($email)->send(new GeneralMail($mailData, $subject, 'Buying.RPIFinal.mail'));
                $sent[] = $email;
            } catch (\Exception $e) {
                $status = 'Failed'; $error = $e->getMessage();
                $failed[] = $email;
                $errors[] = $email . ': ' . $e->getMessage();
            }
            FacadesDB::table('email_logs')->insert([
                'Module'     => 'RPIF',
                'DocID'      => $getHeader->ID,
                'DocCode'    => $getHeader->Code ?? null,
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

    // Bangun payload email RPI Final (dipakai bersama submit & assignmentAdd)
    private function buildRpifMailData($getHeader){
        $items = FacadesDB::select("
            SELECT R.Ordinal, R.Product, R.ProductChinese, R.Qty, R.Price, R.Supplier, R.Note,
                   UC.SW AS CurrencySW, UU.SW AS UnitSW
            FROM rpifinalitem R
            JOIN unit UC ON R.Currency = UC.ID
            JOIN unit UU ON R.Unit     = UU.ID
            WHERE R.IDM = ?
            ORDER BY R.Ordinal
        ", [$getHeader->ID]);

        $data = [
            'refno'   => $getHeader->Code ?? '-',
            'date'    => $getHeader->TransDate ?? now()->toDateString(),
            'remarks' => $getHeader->Remarks ?? null,
            'items'   => collect($items)->map(fn($i) => [
                'product_name'   => $i->Product,
                'prod_chinese'   => $i->ProductChinese,
                'qty'            => $i->Qty,
                'unit_label'     => $i->UnitSW,
                'supplier'       => $i->Supplier,
                'currency_label' => $i->CurrencySW,
                'price'          => $i->Price,
                'note'           => $i->Note,
            ])->toArray(),
            '_attach_files' => [],
        ];
        $subject = 'RPI Final - ' . ($getHeader->Code ?? '') . ' - ' . ($getHeader->TransDate ?? '');
        return [$data, $subject];
    }
}