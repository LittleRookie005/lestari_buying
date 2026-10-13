<?php

namespace App\Http\Controllers\Buying;

use App\Mail\GeneralMail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Mail;

use App\Helpers\StatusTracker;

class QuotationController extends Controller{
    private function SetReturn($success,$message,$data,$error){
        return [
            "success"=>$success,
            "message"=>$message,
            "data"=>$data,
            "error"=>$error
        ];
    }

    // ── LIST ──────────────────────────────────────────────────────
    public function index(Request $request){
        $level    = strtolower(session('LevelUser') ?? '');
        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly($level, 'QTN');
        if ($viewOnly && !$request->has('open') && !$request->has('open_id')) {
            return redirect('/');
        }

        // Hanya tampilkan RFQ yang sudah Sent, LEFT JOIN quotation (partial offer: 1 QTN per RFQ via LinkID)
        $dataRFI = DB::select("
            SELECT
                A.SW,
                C.ID idRFQ,
                A.TransDate,
                D.Remarks,
                D.`Status`,
                D.TransDate DateQuo,
                CASE WHEN D.ID IS NOT NULL THEN
                    CONCAT('QUO ',LPAD(DAY(D.TransDate),2,'0'),'/',LPAD(D.SWMonth,2,'0'), '/',D.SWYear,'/',LPAD(D.SWOrdinal,3,'0'))
                ELSE
                    CONCAT('RFQ ',LPAD(DAY(C.TransDate),2,'0'),'/' ,LPAD(C.SWMonth,2,'0'),'/',C.SWYear,'/',LPAD(C.SWOrdinal,3,'0'))
                END AS Code
            FROM
                requestquotation C
                JOIN purchaseinquiry A ON A.SW = C.RefNo
                LEFT JOIN quotation D ON D.LinkID = C.ID
            WHERE
                A.Active = 'P'
                AND C.Active = 'P'
                AND C.Status <> 'Rejected'
            ORDER BY
                CASE WHEN D.ID IS NULL THEN 0 ELSE 1 END ASC, C.ID DESC, D.ID DESC, C.TransDate DESC
        ");

        // Deep-link: ?open_id=<RFQ ID> atau ?open=<PI SW> (legacy → RFQ terakhir)
        $openId = $request->open_id;
        if (!$openId && $request->open) {
            $openId = DB::table('requestquotation')->where('RefNo', $request->open)->where('Active', 'P')->orderByDesc('ID')->value('ID');
        }

        return view('Buying.Quotation.index', compact('dataRFI','viewOnly','openId'));
    }

    public function show(Request $request){
        $idRFQ = $request->id_rfq;

        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("
            SELECT
                R.ID        idRFQ,
                R.RefNo     SW,
                R.Status    StatusRFQ,
                PI.ID       idPI,
                DATE_FORMAT(IFNULL(Q.TransDate, CURDATE()), '%Y-%m-%d') TransDate,
                IFNULL(Q.Remarks, '') Remarks,
                R.RefNo AS PISW,
                CONCAT(
                    'RPI ',
                    DAY ( RF.TransDate ),
                    '/',
                    LPAD( MONTH ( RF.TransDate ), 2, '0' ),
                    '/',
                LPAD( PI.SWOrdinal, 3, '0' ), ' - F', IFNULL(S.Seq, 1)) AS CodePI,
                CONCAT('RFQ ',LPAD(DAY(R.TransDate),2,'0'),'/' ,LPAD(R.SWMonth,2,'0'),'/',R.SWYear,'/',LPAD(R.SWOrdinal,3,'0')) CodeRFQ,
                CASE WHEN Q.ID IS NOT NULL THEN
                    CONCAT('QUO ',LPAD(DAY(Q.TransDate),2,'0'),'/',LPAD(Q.SWMonth,2,'0'), '/',Q.SWYear,'/',LPAD(Q.SWOrdinal,3,'0'))
                ELSE NULL END AS CodeQuo,
                Q.ID        idQuotation,
                Q.Status    StatusQuotation,
                Q.UserName,
                DATE_FORMAT(Q.EntryDate,'%d %M %Y') EntryDate
            FROM requestquotation R
            JOIN purchaseinquiry PI ON R.RefNo = PI.SW
            LEFT JOIN rpifinal RF ON RF.ID = R.LinkPIF
            LEFT JOIN supplieroffer S ON S.ID = RF.LinkSO
            LEFT JOIN quotation Q ON Q.LinkID = R.ID
            WHERE R.ID = ?
              AND R.Active = 'P'
        ", [$idRFQ]);

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $Header = $getHeader[0];

        // $mode = match($Header->StatusQuotation ?? null) {
        //     'Draft' => 'view',
        //     'Submitted'  => 'submitted',
        //     default => 'create',
        // };

        $mode = match (true) {
            empty($Header->StatusQuotation) => 'create',
            $Header->StatusQuotation === 'Draft' => 'view',
            default => 'submitted',
        };   

        // Ambil items: dari quotationitem jika sudah ada, dari requestquotationitem jika belum
        if ($Header->idQuotation) {
            $items = FacadesDB::select("
                SELECT
                    QI.IDM idQuotation, QI.Ordinal OrdQuotation,
                    QI.Product, QI.ProductChinese,
                    QI.Qty, QI.Price,
                    QI.Supplier, QI.Note,
                    QI.LinkID idRFQ, QI.LinkOrd OrdRFQ,
                    UC.SW  CurrencySW,
                    UC.ID  CurrencyID,
                    UU.SW  UnitSW,
                    UU.ID  UnitID,
                    PII.Photo PhotoPI,
                    SOD.Photo PhotoSupplier
                FROM quotationitem QI
                JOIN requestquotationitem RFQI ON QI.LinkID = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
                JOIN unit UC ON QI.Currency = UC.ID
                JOIN unit UU ON QI.Unit = UU.ID
                WHERE QI.IDM = ?
                ORDER BY QI.Ordinal
            ", [$Header->idQuotation]);
        } else {
            $items = FacadesDB::select("
                SELECT
                    RFQI.IDM idRFQ, RFQI.Ordinal OrdRFQ,
                    RFQI.Product, RFQI.ProductChinese,
                    RFQI.Qty, RFQI.Price,
                    RFQI.Supplier, RFQI.Note,
                    RFQI.LinkID, RFQI.LinkOrd,
                    UC.SW  CurrencySW,
                    UC.ID  CurrencyID,
                    UU.SW  UnitSW,
                    UU.ID  UnitID,
                    PII.Photo PhotoPI,
                    SOD.Photo PhotoSupplier
                FROM requestquotationitem RFQI
                LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
                JOIN unit UC ON RFQI.Currency = UC.ID
                JOIN unit UU ON RFQI.Unit = UU.ID
                WHERE RFQI.IDM = ?
                ORDER BY RFQI.Ordinal
            ", [$Header->idRFQ]);
        }

        $countItems = count($items);

        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly(strtolower(session('LevelUser') ?? ''), 'QTN');
        $returnHTML = view('Buying.Quotation.show', compact(
            'Header', 'items', 'listuom', 'listcurrency',
            'countItems', 'mode', 'viewOnly'
        ))->render();

        return response()->json(
            $this->SetReturn(true, __('messages.success'), ['html' => $returnHTML], null)
        );
    }

    // ── Store: simpan / update draft ──────────────────────────────
    public function store(Request $request){
        $payload  = $request->json()->all();
        $idRFQ    = $payload['id_rfq'];
        $transDate = $payload['trans_date'];
        $remarks  = $payload['remarks'] ?? '';
        $items    = $payload['items'] ?? [];
        $tanggal  = now()->toDateString();

        // Generate SW
        $getID = FacadesDB::selectOne("
            SELECT
                CASE WHEN MAX(SWOrdinal) IS NULL THEN '1' ELSE MAX(SWOrdinal)+1 END AS ID,
                DATE_FORMAT('$tanggal', '%y') AS tahun,
                LPAD(MONTH('$tanggal'), 2, '0') AS bulan,
                CONCAT(
                    DATE_FORMAT('$tanggal', '%y'),
                    LPAD(MONTH('$tanggal'), 2, '0'),
                    LPAD(CASE WHEN MAX(SWOrdinal) IS NULL THEN '1' ELSE MAX(SWOrdinal)+1 END, 3, '0')
                ) Counter1,
                '$tanggal' tglNow
            FROM quotation
            WHERE SWYear = DATE_FORMAT('$tanggal', '%y')
              AND SWMonth = MONTH('$tanggal')
        ");

        $SW = $getID->Counter1;
        $SWOrdinal = $getID->ID;
        $SWYear = $getID->tahun;
        $SWMonth = date("n", strtotime($tanggal));

        DB::beginTransaction();
        try {
            $rfq = DB::table('requestquotation')->where('ID', $idRFQ)->first();
            if (!$rfq) {
                return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
            }

            $existing = DB::table('quotation')->where('LinkID', $idRFQ)->first();

            if ($existing) {
                if ($existing->Status === 'Submitted') {
                    return response()->json(
                        $this->SetReturn(false, __('messages.quotation_cannot_modify'), null, null), 422
                    );
                }
                DB::table('quotation')->where('ID', $existing->ID)->update([
                    'TransDate' => $transDate,
                    'Remarks'   => $remarks,
                ]);
                $idQuo = $existing->ID;
                DB::table('quotationitem')->where('IDM', $idQuo)->delete();
            } else {
                $idQuo = DB::table('quotation')->insertGetId([
                    'UserName'  => session('UserEntry'),
                    'TransDate' => $transDate,
                    'RefNo'     => $rfq->RefNo,
                    'Remarks'   => $remarks,
                    'Active'    => 'A',
                    'Status'    => 'Draft',
                    'LinkID'    => $idRFQ,
                    'SW'        => $SW,
                    'SWYear'    => $SWYear,
                    'SWMonth'   => $SWMonth,
                    'SWOrdinal' => $SWOrdinal,
                ]);
            }

            // Insert items
            foreach ($items as $i => $item) {
                $idUnit     = DB::table('unit')->where('SW', $item['uom'])->value('ID');
                $idCurrency = DB::table('unit')->where('SW', $item['currency'])->value('ID');

                DB::table('quotationitem')->insert([
                    'IDM'           => $idQuo,
                    'Ordinal'       => $i + 1,
                    'Product'       => $item['product'],
                    'ProductChinese'=> $item['product_chinese'],
                    'Qty'           => $item['qty'],
                    'Unit'          => $idUnit,
                    'Price'         => $item['price'],
                    'Currency'      => $idCurrency,
                    'Supplier'      => $item['supplier'],
                    'Note'          => $item['note'] ?? null,
                    'LinkID'        => $item['link_id'],
                    'LinkOrd'       => $item['link_ord'],
                ]);
            }

            StatusTracker::onSave('QTN', $idQuo);

            DB::commit();
            // $msg = $existing ? 'Quotation updated successfully.' : 'Quotation draft saved successfully.';
            $msg = $existing ? __('messages.updated_successfully') : __('messages.save_success');
            return response()->json($this->SetReturn(true, $msg, ['idQuo' => $idQuo], null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }

    // ── Submit: ubah status + kirim email ──────────────────────────
    public function submit(Request $request){
        $payload  = $request->json()->all();
        $idQuo    = $payload['id_quotation'];
        $emailRaw = $payload['emails'] ?? '';

        DB::beginTransaction();
        try {
            $quo = DB::table('quotation')->where('ID', $idQuo)->first();
            if (!$quo) {
                return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
            }
            if ($quo->Status === 'Sent') {
                return response()->json($this->SetReturn(false, __('messages.quotation_already_submitted'), null, null), 422);
            }

            // Update status quotation
            DB::table('quotation')
                ->where('ID', $idQuo)
                ->update(['Status' => 'Sent', 'Active' => 'P']);

            StatusTracker::onSubmit('QTN', $idQuo);

            DB::commit();

            // ── Kirim email + catat log + assignment (logika SAMA dengan assignmentAdd) ──
            $username = session('UserEntry');
            $now      = date('Y-m-d H:i:s');

            $msg = __('messages.quotation_submitted');
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    $hdr = $this->getQuoHeader($idQuo);
                    [$sentOk, $failed] = $this->sendQuoEmailsAndLog($hdr, $emailList, $username, $now);
                    if (!empty($sentOk)) $msg .= ' ' . __('messages.email_sent_to') . ': ' . implode(', ', $sentOk) . '.';
                    if (!empty($failed)) $msg .= ' ' . __('messages.failed_send_email_msg') . implode(', ', $failed) . '.';

                    foreach ($emailList as $email) {
                        FacadesDB::table('document_assignments')->updateOrInsert(
                            ['Module' => 'QTN', 'DocID' => $idQuo, 'AssignedEmail' => $email],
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
        $id_quotation = $request->id_quotation;

        $Header = FacadesDB::selectOne("
            SELECT
                Q.ID        idQuotation,
                Q.RefNo,
                Q.TransDate,
                Q.Remarks,
                Q.Status    StatusQuotation,
                Q.UserName,
                CONCAT(
                    'RPI ',
                    DAY ( RPI.TransDate ),
                    '/',
                    LPAD( MONTH ( RPI.TransDate ), 2, '0' ),
                    '/',
                LPAD( PI.SWOrdinal, 3, '0' ), ' - F', IFNULL(S.Seq, 1)) AS CodePI,
                CONCAT('RFQ ',LPAD(DAY(R.TransDate),2,'0'),'/' ,LPAD(R.SWMonth,2,'0'),'/',R.SWYear,'/',LPAD(R.SWOrdinal,3,'0')) CodeRFQ,
                CONCAT('QUO ',LPAD(DAY(Q.TransDate),2,'0'),'/',LPAD(Q.SWMonth,2,'0'), '/',Q.SWYear,'/',LPAD(Q.SWOrdinal,3,'0')) CodeQuo
            FROM quotation Q
            JOIN purchaseinquiry PI ON Q.RefNo = PI.SW
            JOIN requestquotation R ON R.ID = Q.LinkID
            LEFT JOIN rpifinal RPI ON RPI.ID = R.LinkPIF
            LEFT JOIN supplieroffer S ON S.ID = RPI.LinkSO
            WHERE Q.ID = ?
        ", [$id_quotation]);

        if (!$Header) abort(404);

        $items = FacadesDB::select("
            SELECT
                QI.Ordinal, QI.Product, QI.ProductChinese,
                QI.Qty, QI.Price, QI.Supplier, QI.Note,
                UC.SW  CurrencySW,
                UU.SW  UnitSW,
                PII.Photo  PhotoPI,
                SOD.Photo  PhotoSupplier
            FROM quotationitem QI
            JOIN requestquotationitem RFQI
                ON QI.LinkID = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
            LEFT JOIN supplierofferitemdetail SOD
                ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
            LEFT JOIN supplierofferitem SOI
                ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
            LEFT JOIN purchaseinquiryitem PII
                ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
            JOIN unit UC ON QI.Currency = UC.ID
            JOIN unit UU ON QI.Unit     = UU.ID
            WHERE QI.IDM = ?
            ORDER BY QI.Ordinal
        ", [$id_quotation]);

        return view('Buying.Quotation.print', compact('Header', 'items'));
    }

    // ══════════════════════════════════════════════════════════
    //  ASSIGN TO / EMAIL ACTIVITY  (konsep sama dengan Request Quotation)
    // ══════════════════════════════════════════════════════════

    public function activity(Request $request){
        $key = $request->id_quotation ?? $request->id_purchaseinquiry ?? $request->id;
        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $docId = $this->resolveDocId($key);
        if (!$docId) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='QTN' AND DocID=? ORDER BY ID DESC", [$docId]);
        $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='QTN' AND DocID=? ORDER BY ID DESC", [$docId]);

        return response()->json($this->SetReturn(true, 'OK', ['emails' => $emails, 'assignments' => $assignments], null), 200);
    }

    // Tambah assignee (email) + selalu kirim email. Anti-dobel: email yang sudah Open dilewati.
    public function assignmentAdd(Request $request){
        $key      = $request->id_quotation ?? $request->id_purchaseinquiry ?? $request->id;
        $emailRaw = $request->emails ?? $request->email_tujuan ?? '';

        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $getHeader = $this->getQuoHeader($key);
        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        // Hanya boleh assign/kirim email kalau dokumen SUDAH disubmit (Active 'P'). Draft belum boleh.
        if (($getHeader->Status ?? '') !== 'Sent' && ($getHeader->Active ?? '') !== 'P') {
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
        $existingOpen = FacadesDB::select("SELECT LOWER(AssignedEmail) AS e FROM document_assignments WHERE Module='QTN' AND DocID=? AND Status='Open'", [$getHeader->ID]);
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
            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='QTN' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='QTN' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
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
                    ['Module' => 'QTN', 'DocID' => $getHeader->ID, 'AssignedEmail' => $email],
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

            [$sentOk, $failed, $errors] = $this->sendQuoEmailsAndLog($getHeader, $newEmails, $username, $now);

            FacadesDB::commit();

            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='QTN' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='QTN' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);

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

    // Resolusi RefNo (= PI SW) atau ID -> ID numerik quotation
    private function resolveDocId($key){
        if (is_numeric($key)) {
            $h2 = FacadesDB::selectOne("SELECT ID FROM quotation WHERE ID = ? LIMIT 1", [$key]);
            if ($h2) return $h2->ID;
        }
        $hdr = FacadesDB::selectOne("SELECT ID FROM quotation WHERE RefNo = ? ORDER BY ID DESC LIMIT 1", [$key]);
        if ($hdr) return $hdr->ID;
        return null;
    }

    // Header Quotation (untuk email) berdasarkan ID atau RefNo (= PI SW)
    private function getQuoHeader($key){
        $h = FacadesDB::select("
            SELECT ID, RefNo, TransDate, Remarks, Status, Active,
                   CONCAT('QUO ',LPAD(DAY(TransDate),2,'0'),'/',LPAD(SWMonth,2,'0'),'/',SWYear,'/',LPAD(SWOrdinal,3,'0')) AS Code
            FROM quotation
            WHERE ID = ? OR RefNo = ?
            ORDER BY (ID = ?) DESC, ID DESC
            LIMIT 1
        ", [is_numeric($key) ? (int)$key : 0, $key, is_numeric($key) ? (int)$key : 0]);
        return $h ? $h[0] : null;
    }

    // Kirim email Quotation + catat ke email_logs (dipakai submit & assignmentAdd)
    private function sendQuoEmailsAndLog($getHeader, array $emailList, $username, $now){
        [$mailData, $subject] = $this->buildQuoMailData($getHeader);
        $sent = []; $failed = []; $errors = [];
        foreach ($emailList as $email) {
            $status = 'Sent'; $error = null;
            try {
                Mail::to($email)->send(new GeneralMail($mailData, $subject, 'Buying.Quotation.mail'));
                $sent[] = $email;
            } catch (\Exception $e) {
                $status = 'Failed'; $error = $e->getMessage();
                $failed[] = $email;
                $errors[] = $email . ': ' . $e->getMessage();
            }
            FacadesDB::table('email_logs')->insert([
                'Module'     => 'QTN',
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

    // Bangun payload email Quotation (dipakai bersama submit & assignmentAdd)
    private function buildQuoMailData($getHeader){
        $items = FacadesDB::select("
            SELECT QI.Ordinal, QI.Product, QI.ProductChinese, QI.Qty, QI.Price, QI.Supplier, QI.Note,
                   UC.SW AS CurrencySW, UU.SW AS UnitSW
            FROM quotationitem QI
            JOIN unit UC ON QI.Currency = UC.ID
            JOIN unit UU ON QI.Unit     = UU.ID
            WHERE QI.IDM = ?
            ORDER BY QI.Ordinal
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
        $subject = 'Quotation - ' . ($getHeader->Code ?? '') . ' - ' . ($getHeader->TransDate ?? '');
        return [$data, $subject];
    }
}