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
        $tanggal = date('Y-m-d');

        // Hanya tampilkan PI yang sudah punya RPI Final status 'Final'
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
                A.SWYear,'/',LPAD(A.SWOrdinal,3,'0'),' - F'
            ) END AS Code
        FROM
            purchaseinquiry A
            JOIN rpifinal F ON A.SW = F.RefNo AND F.Status NOT IN ('Draft','Rejected') AND F.Active = 'P'
            LEFT JOIN requestquotation R ON A.SW = R.RefNo
        WHERE
            A.Active = 'P'
        ORDER BY
            CASE WHEN R.ID IS NULL THEN 0 ELSE 1 END ASC,F.ID DESC, R.ID DESC, R.TransDate DESC, F.TransDate DESC
        ");

        return view('Buying.RequestQuotation.index', compact('tanggal','dataRFQ'));
    }

    public function show(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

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
                A.SWYear,'/',LPAD(A.SWOrdinal,3,'0'),' - F'
            ) END AS Code,
            A.ID   idPI,
            F.ID   idRPIF,
            R.ID   idRFQ
        FROM
            purchaseinquiry A
            JOIN rpifinal F ON A.SW = F.RefNo AND F.Status NOT IN ('Draft','Rejected') AND F.Active = 'P'
            LEFT JOIN requestquotation R ON A.SW = R.RefNo
        WHERE
            A.SW = ?
            AND A.Active = 'P'
        ",[$id_purchaseinquiry]);

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, "Data Not Found", null, null), 404);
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

        $returnHTML = view('Buying.RequestQuotation.show', compact(
            'Header','items','countItems','mode'
        ))->render();

        return response()->json($this->SetReturn(true, "Success", [
            'html'   => $returnHTML,
            'items'  => $items,
            'header' => $Header,
        ], null), 200);
    }

    // ── Simpan Draft: copy items dari rpifinalitem ────────────────
    public function store(Request $request){
        $payload = $request->json()->all();
        $idPI    = $payload['id_purchaseinquiry'];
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
            // Cari rpifinal yang sudah Final
            $rpif = DB::table('rpifinal')
                ->where('RefNo', $idPI)
                ->whereIn('Status', ['Submitted','Closed'])
                ->first();

            if (!$rpif) {
                return response()->json($this->SetReturn(false, 'RPI Final not found or not yet finalized.', null, null), 404);
            }

            $existing = DB::table('requestquotation')->where('RefNo', $idPI)->first();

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
            $msg = $existing ? 'RFQ updated successfully.' : 'RFQ draft saved successfully.';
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
                return response()->json($this->SetReturn(false, 'RFQ not found.', null, null), 404);
            }
            if ($rfq->Status === 'Submitted') {
                return response()->json($this->SetReturn(false, 'RFQ has already been submitted.', null, null), 422);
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

            // ── Kirim email ──
            $msg = 'RFQ submitted successfully.';
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    $data = [
                        'refno'   => $pi?->Code ?? '-',
                        'tanggal' => $pi?->TransDate ?? now()->toDateString(),
                        'catatan' => $rfq->Remarks ?? null,
                        'items'   => collect($items)->map(fn($i) => [
                            'product_name'  => $i->Product,
                            'prod_chinese'  => $i->ProductChinese,
                            'qty'           => $i->Qty,
                            'unit_label'    => $i->UnitSW,
                            'supplier'      => $i->Supplier,
                            'currency_label'=> $i->CurrencySW,
                            'price'         => $i->Price,
                            'note'          => $i->Note,
                        ])->toArray(),
                        '_attach_files' => [],
                    ];

                    $subject = 'Request for Quotation - ' . ($pi?->Code ?? '') . ' - ' . ($pi?->TransDate ?? '');

                    try {
                        foreach ($emailList as $email) {
                            Mail::to($email)->send(
                                new GeneralMail($data, $subject, 'Buying.RequestQuotation.mail')
                            );
                        }
                        $msg .= ' Email sent to: ' . implode(', ', $emailList) . '.';
                    } catch (\Exception $e) {
                        $msg .= ' Warning: Failed to send email. — ' . $e->getMessage();
                    }
                } else {
                    $msg .= ' Invalid email address, skipped.';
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
                LPAD( C.SWOrdinal, 3, '0' ), ' - F') AS CodeRPI,
                CONCAT('RFQ ',LPAD(DAY(A.TransDate),2,'0'),'/' ,LPAD(A.SWMonth,2,'0'),'/',A.SWYear,'/',LPAD(A.SWOrdinal,3,'0')) AS CodeRFQ
            FROM
                requestquotation A
                JOIN rpifinal B ON A.RefNo = B.RefNo
                JOIN purchaseinquiry C ON B.RefNo = C.SW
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
}