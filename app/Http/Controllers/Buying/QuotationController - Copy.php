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

class QuotationController extends Controller{
    private function SetReturn($success,$message,$data,$error){
        $data_return = [
            "success"=>$success,
            "message"=>$message,
            "data"=>$data,
            "error"=>$error
        ];
        return $data_return;
    }

    // ── LIST ──────────────────────────────────────────────────────
    public function index(Request $request){
        $dataRFI = DB::select("
            SELECT
                A.SW,
                A.TransDate,
                D.Remarks,
                D.`Status`,
                CONCAT('RFQ ',C.SWYear,'/',LPAD(C.SWMonth,2,'0'),'/',LPAD(C.SWOrdinal,3,'0')) Code
            FROM
                purchaseinquiry A
                JOIN rpifinal B ON A.SW = B.Refno
                JOIN requestquotation C ON A.SW = C.RefNo
                LEFT JOIN quotation D ON C.RefNo = D.RefNo
            WHERE
                A.Active = 'P'
                AND B.Active = 'P'
                AND C.Active = 'P'
            ORDER BY
                C.TransDate DESC
        ");

        return view('Buying.Quotation.index',compact('dataRFI'));
    }

    public function show(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        // Header RFQ + PI info
        $getHeader = FacadesDB::select("
            SELECT
                R.ID        idRFQ,
                R.RefNo     SW,
                R.Status    StatusRFQ,
                PI.ID       idPI,
                DATE_FORMAT(IFNULL(Q.TransDate, CURDATE()), '%Y-%m-%d') TransDate,
                IFNULL(Q.Remarks, '') Remarks,
                R.RefNo AS PISW,
                CONCAT('PI/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodePI,
                CONCAT('RFQ/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodeRFQ,
                Q.ID        idQuotation,
                Q.Status    StatusQuotation,
                Q.UserName,
                DATE_FORMAT(Q.EntryDate,'%d %M %Y') EntryDate
            FROM requestquotation R
            JOIN purchaseinquiry PI ON R.RefNo = PI.SW
            LEFT JOIN quotation Q ON R.RefNo = Q.RefNo
            WHERE PI.SW = ?
        ", [$id_purchaseinquiry]);

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, 'Data not found', null, null), 404);
        }
        $Header = $getHeader[0];

        // Mode berdasarkan status quotation
        $mode = match($Header->StatusQuotation ?? null) {
            'Draft' => 'view',
            'Sent'  => 'sent',
            default => 'create',
        };

        // Ambil items dari requestquotationitem sebagai base data
        // Jika sudah ada quotationitem, ambil dari sana (override)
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
                JOIN requestquotation RFQ ON RFQ.ID = RFQI.IDM AND RFQ.Active = 'P'
                JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                JOIN supplieroffer SO ON SOI.IDM = SO.ID AND SO.Active = 'P'
                JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
                JOIN unit UC ON QI.Currency = UC.ID
                JOIN unit UU ON QI.Unit = UU.ID
                WHERE
                    QI.IDM = ?
                ORDER BY QI.Ordinal
            ", [$Header->idQuotation]);
        } else {
            // Belum ada quotation: ambil dari rfqitem sebagai base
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
                FROM 
                    requestquotationitem RFQI
                    JOIN requestquotation RFQ ON RFQ.ID = RFQI.IDM AND RFQ.Active = 'P'
                    JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                    JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                    JOIN supplieroffer SO ON SOI.IDM = SO.ID AND SO.Active = 'P'
                    JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
                    JOIN unit UC ON RFQI.Currency = UC.ID
                    JOIN unit UU ON RFQI.Unit = UU.ID
                WHERE RFQI.IDM = ?
                ORDER BY RFQI.Ordinal
            ", [$Header->idRFQ]);
        }

        $countItems = count($items);

        $returnHTML = view('Buying.Quotation.show', compact(
            'Header', 'items', 'listuom', 'listcurrency',
            'countItems', 'mode'
        ))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // ── Store: simpan / update draft ──────────────────────────────
    public function store(Request $request){
        $payload  = $request->json()->all();
        $idRFQ    = $payload['id_rfq'];
        $transDate = $payload['trans_date'];
        $remarks  = $payload['remarks'] ?? '';
        $items    = $payload['items'] ?? [];

        DB::beginTransaction();
        try {
            $existing = DB::table('quotation')->where('LinkID', $idRFQ)->first();

            // Cek RFQ
            $rfq = DB::table('requestquotation')->where('ID', $idRFQ)->first();
            if (!$rfq) {
                return response()->json(
                    $this->SetReturn(false, 'RFQ not found.', null, null), 404
                );
            }

            if ($existing) {
                if ($existing->Status === 'Sent') {
                    return response()->json(
                        $this->SetReturn(false, 'Quotation has already been submitted and cannot be modified.', null, null), 422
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

            DB::commit();
            $msg = $existing ? 'Quotation updated successfully.' : 'Quotation draft saved successfully.';
            return response()->json($this->SetReturn(true, $msg, ['idQuo' => $idQuo], null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                $this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500
            );
        }
    }

    // ── Submit: ubah status + kirim email ke buyer ────────────────
    public function submit(Request $request){
        $payload  = $request->json()->all();
        $idQuo    = $payload['id_quotation'];
        $emailRaw = $payload['emails'] ?? '';

        DB::beginTransaction();
        try {
            $quo = DB::table('quotation')->where('ID', $idQuo)->first();
            if (!$quo) {
                return response()->json(
                    $this->SetReturn(false, 'Quotation not found.', null, null), 404
                );
            }
            if ($quo->Status === 'Sent') {
                return response()->json(
                    $this->SetReturn(false, 'Quotation has already been submitted.', null, null), 422
                );
            }

            // Ambil semua items dengan join unit
            $items = FacadesDB::select("
                SELECT
                    QI.Ordinal, QI.Product, QI.ProductChinese,
                    QI.Qty, QI.Price, QI.Supplier, QI.Note,
                    UC.SW AS CurrencySW,
                    UU.SW AS UnitSW
                FROM quotationitem QI
                JOIN unit UC ON QI.Currency = UC.ID
                JOIN unit UU ON QI.Unit     = UU.ID
                WHERE QI.IDM = ?
                ORDER BY QI.Ordinal
            ", [$idQuo]);

            // Ambil info PI untuk header email
            $piInfo = FacadesDB::select("
                SELECT
                    CONCAT('PI/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) AS Code,
                    PI.TransDate, PI.Remarks
                FROM quotation Q
                JOIN purchaseinquiry PI ON Q.RefNo = PI.SW
                WHERE Q.ID = ?
            ", [$idQuo]);
            $pi = $piInfo[0] ?? null;

            // Update status quotation
            DB::table('quotation')
                ->where('ID', $idQuo)
                ->update([
                    'Status' => 'Sent',
                    'Active' => 'P',
                ]);

            // Update status PI
            DB::table('purchaseinquiry')
                ->where('SW', $quo->RefNo)
                ->update(['Status' => 'Quotation Sent']);

            DB::commit();

            // ── Kirim email pakai GeneralMail (sama seperti RFQ) ──
            $msg = 'Quotation processed successfully.';
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    // Susun $data untuk blade — ikuti struktur GeneralMail
                    $data = [
                        'refno'   => $pi?->Code ?? '-',
                        'tanggal' => $pi?->TransDate ?? now()->toDateString(),
                        'catatan' => $pi?->Remarks ?? null,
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

                    $subject = 'Quotation - ' . ($pi?->Code ?? '') . ' - ' . ($pi?->TransDate ?? '');

                    try {
                        foreach ($emailList as $email) {
                            Mail::to($email)->send(
                                new GeneralMail($data, $subject, 'Buying.Quotation.mail')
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
            return response()->json(
                $this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500
            );
        }
    }

    // Di QuotationController.php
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
                CONCAT('PI/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodePI,
                CONCAT('RFQ/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodeRFQ
            FROM quotation Q
            JOIN purchaseinquiry PI ON Q.RefNo = PI.SW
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
            JOIN supplierofferitemdetail SOD
                ON RFQI.LinkID = SOD.LinkID
                AND RFQI.LinkOrd = SOD.LinkOrd
                AND RFQI.LinkDetail = SOD.Ordinal
            JOIN supplierofferitem SOI
                ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
            JOIN purchaseinquiryitem PII
                ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
            JOIN unit UC ON QI.Currency = UC.ID
            JOIN unit UU ON QI.Unit     = UU.ID
            WHERE QI.IDM = ?
            ORDER BY QI.Ordinal
        ", [$id_quotation]);

        return view('Buying.Quotation.print', compact('Header', 'items'));
    }
}