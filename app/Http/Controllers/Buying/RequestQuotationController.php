<?php

namespace App\Http\Controllers\Buying;

use App\Mail\GeneralMail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Mail;

use App\Helpers\StatusTracker;

class RequestQuotationController extends Controller{
    private function SetReturn($success,$message,$data,$error){
        return [
            "success"=>$success,
            "message"=>$message,
            "data"=>$data,
            "error"=>$error
        ];
    }

    public function index(){
        $level    = strtolower(session('LevelUser') ?? '');
        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly($level, 'RFQ');
        if ($viewOnly && !request()->has('open') && !request()->has('open_id')) {
            return redirect('/');
        }

        $tanggal = date('Y-m-d');

        // Partial offer: 1 baris per RPI Final yang sudah final (tiap RPI Final → RFQ sendiri)
        $dataRFQ = FacadesDB::select("
        SELECT
            A.SW,
            R.TransDate,
            F.Remarks  AS RPIFRemarks,
            R.Remarks  AS RFQRemarks,
            R.`Status` AS RFQStatus,
            F.ID       AS idRPIF,
            R.ID       AS idRFQ,
						F.TransDate AS DateRPIF,
            CASE WHEN R.ID IS NOT NULL THEN
						CONCAT(
                'RFQ ', DAY(R.TransDate), '/',LPAD(R.SWMonth,2,'0') ,'/',
                R.SWYear,'/',LPAD(R.SWOrdinal,3,'0')
            ) ELSE
            CONCAT(
                'RPI ', DAY(F.TransDate), '/',LPAD(MONTH(F.TransDate),2,'0'),'/',
                A.SWYear,'/',LPAD(A.SWOrdinal,3,'0'),' - F', IFNULL(S.Seq, 1)
            ) END AS Code
        FROM
            rpifinal F
            JOIN purchaseinquiry A ON A.SW = F.RefNo
            LEFT JOIN supplieroffer S ON S.ID = F.LinkSO
            LEFT JOIN requestquotation R ON R.LinkPIF = F.ID
        WHERE
            A.Active = 'P'
            AND F.Status NOT IN ('Draft','Rejected') AND F.Active = 'P'
        ORDER BY
            CASE WHEN R.ID IS NULL THEN 0 ELSE 1 END ASC,F.ID DESC, R.ID DESC, R.TransDate DESC, F.TransDate DESC
        ");

        // Deep-link: ?open_id=<RPI Final ID> atau ?open=<PI SW> (legacy → RPI Final terakhir)
        $openId = request('open_id');
        if (!$openId && request('open')) {
            $openId = FacadesDB::table('rpifinal')->where('RefNo', request('open'))->where('Active', 'P')->orderByDesc('ID')->value('ID');
        }

        return view('Buying.RequestQuotation.index', compact('tanggal','dataRFQ','viewOnly','openId'));
    }

    public function show(Request $request){
        $idRPIF = $request->id_rpif;

        $getHeader = FacadesDB::select("
        SELECT
            A.SW,
            DATE_FORMAT(IFNULL(R.TransDate, CURDATE()), '%d %M %Y') TransDate,
            R.Remarks,
            R.`Status`,
            CASE WHEN R.ID IS NOT NULL THEN
						CONCAT(
                'RFQ ', DAY(R.TransDate), '/',LPAD(R.SWMonth,2,'0') ,'/',
                R.SWYear,'/',LPAD(R.SWOrdinal,3,'0')
            ) ELSE
            CONCAT(
                'RPI ', DAY(F.TransDate), '/',LPAD(MONTH(F.TransDate),2,'0'),'/',
                A.SWYear,'/',LPAD(A.SWOrdinal,3,'0'),' - F', IFNULL(S.Seq, 1)
            ) END AS Code,
            A.ID   idPI,
            F.ID   idRPIF,
            R.ID   idRFQ
        FROM
            rpifinal F
            JOIN purchaseinquiry A ON A.SW = F.RefNo
            LEFT JOIN supplieroffer S ON S.ID = F.LinkSO
            LEFT JOIN requestquotation R ON R.LinkPIF = F.ID
        WHERE
            F.ID = ?
            AND A.Active = 'P'
            AND F.Status NOT IN ('Draft','Rejected') AND F.Active = 'P'
        ",[$idRPIF]);

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $Header = $getHeader[0];

        // create = belum ada RFQ, view = Draft, sent = sudah dikirim
        // $mode = match($Header->Status) {
        //     'Draft' => 'view',
        //     'Submitted'  => 'submitted',
        //     'Quotation Sent' => 'sent',
        //     default => 'create',
        // };

        $mode = match (true) {
            empty($Header->Status) => 'create',
            $Header->Status === 'Draft' => 'view',
            default => 'submitted',
        };        

        // Ambil items dari rpifinalitem (data sudah final, read-only)
        $items = FacadesDB::select("
            SELECT
                R.Ordinal,
                R.Product,
                R.ProductChinese,
                R.Qty,
                R.Price,
                R.Supplier,
                R.Note,
                UC.SW AS CurrencySW,
                UU.SW AS UnitSW,
                R.LinkID,
                R.LinkOrd,
                R.LinkDetail,
                SD.Photo AS PhotoChinese,
                PI.Photo AS PhotoPI
            FROM rpifinalitem R
            JOIN unit UC ON R.Currency = UC.ID
            JOIN unit UU ON R.Unit     = UU.ID
            LEFT JOIN supplierofferitemdetail SD
                ON R.LinkID = SD.LinkID AND R.LinkOrd = SD.LinkOrd AND R.LinkDetail = SD.Ordinal
            LEFT JOIN supplierofferitem SI
                ON SD.LinkID = SI.IDM AND SD.LinkOrd = SI.Ordinal
            LEFT JOIN purchaseinquiryitem PI
                ON SI.LinkID = PI.IDM AND SI.LinkOrd = PI.Ordinal
            WHERE R.IDM = ?
            ORDER BY R.Ordinal
        ", [$Header->idRPIF]);

        $countItems = count($items);

        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly(strtolower(session('LevelUser') ?? ''), 'RFQ');
        $returnHTML = view('Buying.RequestQuotation.show', compact(
            'Header','items','countItems','mode','viewOnly'
        ))->render();

        return response()->json($this->SetReturn(true, __('messages.success'), [
            'html'   => $returnHTML,
            'items'  => $items,
            'header' => $Header,
        ], null), 200);
    }

    // ── Simpan Draft: copy items dari rpifinalitem ────────────────
    public function store(Request $request){
        $payload = $request->json()->all();
        $idRPIF  = $payload['id_rpif'] ?? null;
        $remarks = $payload['remarks'] ?? null;
        $tanggal = now()->toDateString();

        $getID = FacadesDB::selectOne("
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
            requestquotation 
        WHERE
            SWYear = DATE_FORMAT( '$tanggal', '%y' ) 
            AND SWMonth = MONTH (
            '$tanggal')
        ");

        $SW = $getID->Counter1;
        $SWOrdinal = $getID->ID;
        $SWYear = $getID->tahun;
        $SWMonth = date("n", strtotime($tanggal));

        DB::beginTransaction();
        try {
            // Cari rpifinal yang sudah Final (partial offer: 1 RFQ per RPI Final)
            $rpif = DB::table('rpifinal')
                ->where('ID', $idRPIF)
                ->whereIn('Status', ['Submitted','Closed'])
                ->first();

            if (!$rpif) {
                return response()->json($this->SetReturn(false, __('messages.rpi_final_not_finalized'), null, null), 404);
            }
            $idPI = $rpif->RefNo;

            $existing = DB::table('requestquotation')->where('LinkPIF', $rpif->ID)->first();

            if ($existing) {
                if ($existing->Status !== 'Submitted') {
                    DB::table('requestquotation')
                        ->where('ID', $existing->ID)
                        ->update([
                            'TransDate' => now()->toDateString(),
                            'Remarks'   => $remarks
                        ]);
                }
                $idRFQ = $existing->ID;
                // Hapus detail lama
                DB::table('requestquotationitem')->where('IDM', $idRFQ)->delete();
            } else {
                $idRFQ = DB::table('requestquotation')->insertGetId([
                    'RefNo'     => $idPI,
                    'LinkPIF'   => $rpif->ID,
                    'UserName'  => session('UserEntry'),
                    'TransDate' => now()->toDateString(),
                    'Status'    => 'Draft',
                    'Active'    => 'A',
                    'Remarks'   => $remarks,
                    'SW'        => $SW,
                    'SWYear'    => $SWYear,
                    'SWMonth'   => $SWMonth,
                    'SWOrdinal' => $SWOrdinal
                ]);
            }

            // Copy items dari rpifinalitem → requestquotationitem
            $rpifItems = DB::table('rpifinalitem')->where('IDM', $rpif->ID)->orderBy('Ordinal')->get();

            foreach ($rpifItems as $item) {
                DB::table('requestquotationitem')->insert([
                    'IDM'            => $idRFQ,
                    'Ordinal'        => $item->Ordinal,
                    'Product'        => $item->Product,
                    'ProductChinese' => $item->ProductChinese,
                    'Qty'            => $item->Qty,
                    'Unit'           => $item->Unit,
                    'Currency'       => $item->Currency,
                    'Price'          => $item->Price,
                    'Supplier'       => $item->Supplier,
                    'LinkID'         => $item->LinkID,
                    'LinkOrd'        => $item->LinkOrd,
                    'LinkDetail'     => $item->LinkDetail,
                ]);
            }

            // DB::table('rpifinal')
            //     ->where('RefNo', $idPI)
            //     ->update(['Status' => 'Quoted']);

            StatusTracker::onSave('RFQ', $idRFQ);

            DB::commit();
            $msg = $existing ? __('messages.rfq_updated') : __('messages.rfq_draft_saved');
            return response()->json($this->SetReturn(true, $msg, ['idRFQ' => $idRFQ], null));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }

    // ── Submit RFQ: ubah status + kirim email ─────────────────────
    public function submit(Request $request){
        $payload  = $request->json()->all();
        $idRFQ    = $payload['id_rfq'];
        $emailRaw = $payload['emails'] ?? '';

        DB::beginTransaction();
        try {
            $rfq = DB::table('requestquotation')->where('ID', $idRFQ)->first();
            if (!$rfq) {
                return response()->json($this->SetReturn(false, __('messages.rfq_not_found'), null, null), 404);
            }
            if ($rfq->Status === 'Submitted') {
                return response()->json($this->SetReturn(false, __('messages.rfq_already_submitted'), null, null), 422);
            }

            // Ambil items untuk email
            $items = FacadesDB::select("
                SELECT
                    R.Ordinal, R.Product, R.ProductChinese,
                    R.Qty, R.Price, R.Supplier, R.Note,
                    UC.SW AS CurrencySW,
                    UU.SW AS UnitSW
                FROM requestquotationitem R
                JOIN unit UC ON R.Currency = UC.ID
                JOIN unit UU ON R.Unit     = UU.ID
                WHERE R.IDM = ?
                ORDER BY R.Ordinal
            ", [$idRFQ]);

            // Ambil info PI untuk header email
            $piInfo = FacadesDB::select("
                SELECT
                    CONCAT('RFQ ',LPAD(DAY(TransDate),2,'0'),'/' ,LPAD(SWMonth,2,'0'),'/',SWYear,'/',LPAD(SWOrdinal,3,'0')) AS Code,
                    TransDate, Remarks
                FROM requestquotation WHERE SW = ?
            ", [$rfq->SW]);
            $pi = $piInfo[0] ?? null;

            // Update status
            DB::table('requestquotation')
                ->where('ID', $idRFQ)
                ->update(['Status' => 'Submitted', 'Active' => 'P']);

            // DB::table('rpifinal')
            //     ->where('RefNo', $rfq->RefNo)
            //     ->update(['Status' => 'RFQ Sent']);

            // DB::table('purchaseinquiry')
            //     ->where('SW', $rfq->RefNo)
            //     ->update(['Status' => 'RFQ Sent']);

            StatusTracker::onSubmit('RFQ', $idRFQ);

            DB::commit();

            // ── Kirim email + catat log + assignment (logika SAMA dengan assignmentAdd) ──
            $username = session('UserEntry');
            $now      = date('Y-m-d H:i:s');

            $msg = __('messages.rfq_submitted');
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    $hdr = $this->getRfqHeader($idRFQ);
                    [$sentOk, $failed] = $this->sendRfqEmailsAndLog($hdr, $emailList, $username, $now);
                    if (!empty($sentOk)) $msg .= ' ' . __('messages.email_sent_to') . ': ' . implode(', ', $sentOk) . '.';
                    if (!empty($failed)) $msg .= ' ' . __('messages.failed_send_email_msg') . implode(', ', $failed) . '.';

                    foreach ($emailList as $email) {
                        FacadesDB::table('document_assignments')->updateOrInsert(
                            ['Module' => 'RFQ', 'DocID' => $idRFQ, 'AssignedEmail' => $email],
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

            return response()->json($this->SetReturn(true, $msg, null, null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }

    public function print(Request $request){
        $id_rfq = $request->id_rfq;

        $Header = DB::selectOne("
            SELECT
                A.ID idRFQ,
                A.RefNo,
                A.TransDate,
                A.STATUS,
                A.Remarks,
                CONCAT(
                    'RPI ',
                    DAY ( B.TransDate ),
                    '/',
                    LPAD( MONTH ( B.TransDate ), 2, '0' ),
                    '/',
                LPAD( C.SWOrdinal, 3, '0' ), ' - F', IFNULL(S.Seq, 1)) AS CodeRPI,
                CONCAT('RFQ ',LPAD(DAY(A.TransDate),2,'0'),'/' ,LPAD(A.SWMonth,2,'0'),'/',A.SWYear,'/',LPAD(A.SWOrdinal,3,'0')) AS CodeRFQ
            FROM
                requestquotation A
                JOIN rpifinal B ON B.ID = A.LinkPIF
                JOIN purchaseinquiry C ON B.RefNo = C.SW
                LEFT JOIN supplieroffer S ON S.ID = B.LinkSO
            WHERE
                A.ID = ?
        ", [$id_rfq]);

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
                requestquotationitem A
                JOIN supplierofferitemdetail C
                    ON A.LinkID = C.LinkID AND A.LinkOrd = C.LinkOrd AND A.LinkDetail = C.Ordinal
                JOIN supplierofferitem B
                    ON C.LinkID = B.IDM AND C.LinkOrd = B.Ordinal
                JOIN purchaseinquiryitem D
                    ON B.LinkID = D.IDM AND B.LinkOrd = D.Ordinal
                JOIN unit UU ON A.Unit = UU.ID
                JOIN unit UC ON A.Currency = UC.ID
            WHERE
                A.IDM = ?
            ORDER BY
                A.Ordinal
        ", [$id_rfq]);

        return view('Buying.RequestQuotation.print', compact('Header', 'items'));
    }

    // ══════════════════════════════════════════════════════════
    //  ASSIGN TO / EMAIL ACTIVITY  (konsep sama dengan Purchase Inquiry)
    // ══════════════════════════════════════════════════════════

    public function activity(Request $request){
        $key = $request->id_rfq ?? $request->id_purchaseinquiry ?? $request->id;
        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $docId = $this->resolveDocId($key);
        if (!$docId) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='RFQ' AND DocID=? ORDER BY ID DESC", [$docId]);
        $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='RFQ' AND DocID=? ORDER BY ID DESC", [$docId]);

        return response()->json($this->SetReturn(true, 'OK', ['emails' => $emails, 'assignments' => $assignments], null), 200);
    }

    // Tambah assignee (email) + selalu kirim email. Anti-dobel: email yang sudah Open dilewati.
    public function assignmentAdd(Request $request){
        $key      = $request->id_rfq ?? $request->id_purchaseinquiry ?? $request->id;
        $emailRaw = $request->emails ?? $request->email_tujuan ?? '';

        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $getHeader = $this->getRfqHeader($key);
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
        $existingOpen = FacadesDB::select("SELECT LOWER(AssignedEmail) AS e FROM document_assignments WHERE Module='RFQ' AND DocID=? AND Status='Open'", [$getHeader->ID]);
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
            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='RFQ' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='RFQ' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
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
                    ['Module' => 'RFQ', 'DocID' => $getHeader->ID, 'AssignedEmail' => $email],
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

            [$sentOk, $failed, $errors] = $this->sendRfqEmailsAndLog($getHeader, $newEmails, $username, $now);

            FacadesDB::commit();

            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='RFQ' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='RFQ' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);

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

    // Resolusi ID requestquotation (utama) atau RefNo (= PI SW, legacy → RFQ terakhir)
    private function resolveDocId($key){
        if (is_numeric($key)) {
            $hdr = FacadesDB::selectOne("SELECT ID FROM requestquotation WHERE ID = ? LIMIT 1", [$key]);
            if ($hdr) return $hdr->ID;
        }
        $h2 = FacadesDB::selectOne("SELECT ID FROM requestquotation WHERE RefNo = ? ORDER BY ID DESC LIMIT 1", [$key]);
        return $h2 ? $h2->ID : null;
    }

    // Header RFQ (untuk email) berdasarkan ID (atau RefNo legacy)
    private function getRfqHeader($key){
        $docId = $this->resolveDocId($key);
        if (!$docId) return null;
        $h = FacadesDB::select("
            SELECT ID, RefNo, LinkPIF, TransDate, Remarks, Status, Active,
                   CONCAT('RFQ ',LPAD(DAY(TransDate),2,'0'),'/',LPAD(SWMonth,2,'0'),'/',SWYear,'/',LPAD(SWOrdinal,3,'0')) AS Code
            FROM requestquotation
            WHERE ID = ?
        ", [$docId]);
        return $h ? $h[0] : null;
    }

    // Kirim email RFQ + catat ke email_logs (dipakai submit & assignmentAdd)
    private function sendRfqEmailsAndLog($getHeader, array $emailList, $username, $now){
        [$mailData, $subject] = $this->buildRfqMailData($getHeader);
        $sent = []; $failed = []; $errors = [];
        foreach ($emailList as $email) {
            $status = 'Sent'; $error = null;
            try {
                Mail::to($email)->send(new GeneralMail($mailData, $subject, 'Buying.RequestQuotation.mail'));
                $sent[] = $email;
            } catch (\Exception $e) {
                $status = 'Failed'; $error = $e->getMessage();
                $failed[] = $email;
                $errors[] = $email . ': ' . $e->getMessage();
            }
            FacadesDB::table('email_logs')->insert([
                'Module'     => 'RFQ',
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

    // Bangun payload email RFQ (dipakai bersama submit & assignmentAdd)
    private function buildRfqMailData($getHeader){
        $items = FacadesDB::select("
            SELECT R.Ordinal, R.Product, R.ProductChinese, R.Qty, R.Price, R.Supplier, R.Note,
                   UC.SW AS CurrencySW, UU.SW AS UnitSW
            FROM requestquotationitem R
            JOIN unit UC ON R.Currency = UC.ID
            JOIN unit UU ON R.Unit     = UU.ID
            WHERE R.IDM = ?
            ORDER BY R.Ordinal
        ", [$getHeader->ID]);

        $data = [
            'refno'   => $getHeader->Code ?? '-',
            'tanggal' => $getHeader->TransDate ?? now()->toDateString(),
            'catatan' => $getHeader->Remarks ?? null,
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
        $subject = 'Request for Quotation - ' . ($getHeader->Code ?? '') . ' - ' . ($getHeader->TransDate ?? '');
        return [$data, $subject];
    }
}