<?php
namespace App\Http\Controllers\Buying;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB as FacadesDB;
use App\Mail\GeneralMail;

class PurchaseOrderController extends Controller{
    private function SetReturn($success, $message, $data, $error)
    {
        return compact('success', 'message', 'data', 'error');
    }

    // ── Index: daftar Quotation yang sudah Sent ────────────────
    public function index(){
        $dataQuo = FacadesDB::select("
            SELECT
                Q.ID        idQuotation,
                Q.RefNo     SW,
                Q.TransDate,
                Q.Remarks,
                Q.Status    StatusQuotation,
                PO.ID       idPO,
                PO.Status   StatusPO,
                CONCAT('PI/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodePI,
                CONCAT('QUO/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodeQuo
            FROM quotation Q
            JOIN purchaseinquiry PI ON Q.RefNo = PI.SW
            LEFT JOIN purchaseorder PO ON Q.ID = PO.Quotation
            WHERE Q.Status = 'Sent'
            AND Q.Active = 'P'
            ORDER BY Q.ID DESC
        ");

        return view('Buying.PurchaseOrder.index', compact('dataQuo'));
    }

    // ── Show: load form PO dari Quotation ──────────────────────
    public function show(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom      = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");
        $listpaymentterm = FacadesDB::select("SELECT ID, DescriptionEN FROM paymenttermm");

        $getHeader = FacadesDB::select("
            SELECT
                Q.ID        idQuotation,
                Q.RefNo     SW,
                Q.Status    StatusQuotation,
                PI.ID       idPI,
                DATE_FORMAT(IFNULL(PO.TransDate, CURDATE()), '%Y-%m-%d') TransDate,
                DATE_FORMAT(IFNULL(PO.DeliveryDate, DATE_ADD(CURDATE(), INTERVAL 30 DAY)), '%Y-%m-%d') DeliveryDate,
                IFNULL(PO.Supplier, '') Supplier,
                IFNULL(PO.PaymentTerm, '') PaymentTerm,
                IFNULL(PO.Currency, '') Currency,
                IFNULL(PO.ExchangeRate, '') ExchangeRate,
                IFNULL(PO.Remarks, '') Remarks,
                CONCAT('PI/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodePI,
                CONCAT('QUO/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodeQuo,
                PO.ID       idPO,
                PO.Status   StatusPO,
                PO.UserName,
                DATE_FORMAT(PO.EntryDate,'%d %M %Y') EntryDate
            FROM quotation Q
            JOIN purchaseinquiry PI ON Q.RefNo = PI.SW
            LEFT JOIN purchaseorder PO ON Q.ID = PO.Quotation
            WHERE PI.SW = ?
            AND Q.Active = 'P'
        ", [$id_purchaseinquiry]);

        if (!$getHeader) {
            return response()->json($this->SetReturn(false, 'Data tidak ditemukan', null, null), 404);
        }
        $Header = $getHeader[0];

        $mode = match($Header->StatusPO ?? null) {
            'Draft' => 'view',
            'Sent'  => 'sent',
            default => 'create',
        };

        // Ambil items — dari PO item jika sudah ada, dari quotationitem jika belum
        if ($Header->idPO) {
            $items = FacadesDB::select("
                SELECT
                    POI.IDM,
                    POI.Ordinal,
                    POI.Product,
                    POI.ProductChinese,
                    POI.Qty,
                    POI.Price,
                    POI.Total,
                    POI.Supplier,
                    POI.Note,
                    POI.LinkID IDQuot,
                    POI.LinkOrd OrdQuot,
                    UC.SW CurrencySW,
                    UC.ID CurrencyID,
                    UU.SW UnitSW,
                    UU.ID UnitID,
                    PII.Photo PhotoPI,
                    SOD.Photo PhotoSupplier 
                FROM
                    purchaseorderitem POI
                    JOIN unit UC ON POI.Currency = UC.ID
                    JOIN unit UU ON POI.Unit = UU.ID
                    JOIN quotationitem QI ON POI.LinkID = QI.IDM AND POI.LinkOrd = QI.Ordinal
                    LEFT JOIN requestquotationitem RFQI ON QI.LinkID = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                    LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                    LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                    LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
                WHERE
                    POI.IDM = ?
                ORDER BY
                    POI.Ordinal
            ", [$Header->idPO]);
        } else {
            // Belum ada PO: base dari quotationitem
            $items = FacadesDB::select("
                SELECT
                    QI.IDM IDQuot,
                    QI.Ordinal OrdQuot,
                    QI.Product,
                    QI.ProductChinese,
                    QI.Qty,
                    QI.Price,
                    ( QI.Qty * QI.Price ) Total,
                    QI.Supplier,
                    QI.Note,
                    QI.LinkID,
                    QI.LinkOrd,
                    UC.SW CurrencySW,
                    UC.ID CurrencyID,
                    UU.SW UnitSW,
                    UU.ID UnitID,
                    PII.Photo PhotoPI,
                    SOD.Photo PhotoSupplier 
                FROM
                    quotationitem QI
                    JOIN unit UC ON QI.Currency = UC.ID
                    JOIN unit UU ON QI.Unit = UU.ID
                    LEFT JOIN requestquotationitem RFQI ON QI.LinkID = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                    LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                    LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                    LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal 
                WHERE
                    QI.IDM = ? 
                ORDER BY
                    QI.Ordinal
            ", [$Header->idQuotation]);
        }

        $countItems = count($items);

        $returnHTML = view('Buying.PurchaseOrder.show', compact(
            'Header', 'items', 'listuom', 'listcurrency',
            'countItems', 'mode', 'listpaymentterm'
        ))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // ── Save: simpan / update draft ────────────────────────────
    public function store(Request $request){
        $payload = $request->json()->all();
        $idQuo   = $payload['id_quotation'];

        DB::beginTransaction();
        try {
            $quo = DB::table('quotation')->where('ID', $idQuo)->first();
            if (!$quo) {
                return response()->json(
                    $this->SetReturn(false, 'Quotation tidak ditemukan.', null, null), 404
                );
            }

            $existing = DB::table('purchaseorder')->where('Quotation', $idQuo)->first();

            if ($existing) {
                if ($existing->Status === 'Sent') {
                    return response()->json(
                        $this->SetReturn(false, 'PO sudah di-submit, tidak bisa diubah.', null, null), 422
                    );
                }
                DB::table('purchaseorder')->where('ID', $existing->ID)->update([
                    'TransDate'      => $payload['trans_date'],
                    'DeliveryDate'   => $payload['delivery_date'],
                    'Currency'   => $payload['currency'],
                    'ExchangeRate'   => $payload['exchangerate'],
                    'Supplier'       => $payload['supplier'],
                    'PaymentTerm'   => $payload['payment_terms'],
                    'Remarks'        => $payload['remarks'],
                ]);
                $idPO = $existing->ID;
                DB::table('purchaseorderitem')->where('IDM', $idPO)->delete();
            } else {
                $GenerateSW = DB::select("
                SELECT
                    CASE WHEN MAX( SWOrdinal ) IS NULL THEN '1' ELSE MAX( SWOrdinal )+ 1 END AS SWOrdinal,
                    CONCAT(
                        'POIP',
                        '-',
                        DATE_FORMAT( CURDATE(), '%Y' ),
                        '/',
                        LPad( MONTH ( CURDATE()), 2, '0' ),
                        '/',
                        LPad( CASE WHEN MAX( SWOrdinal ) IS NULL THEN '1' ELSE MAX( SWOrdinal )+ 1 END, 3, '0' )
                    ) SW
                FROM
                    purchaseorder 
                WHERE
                    MONTH ( TransDate ) = MONTH (
                    CURDATE()) AND YEAR(TransDate) = YEAR(CURDATE())
                ORDER BY
                    SWOrdinal
                ");
                $SWOrdinal = $GenerateSW[0]->SWOrdinal;
                $SW = $GenerateSW[0]->SW;

                $idPO = DB::table('purchaseorder')->insertGetId([
                    'UserName'       => session('UserEntry'),
                    'TransDate'      => $payload['trans_date'],
                    'DeliveryDate'   => $payload['delivery_date'],
                    'RefNo'          => $quo->RefNo,
                    'Quotation'         => $idQuo,
                    'Supplier'       => $payload['supplier'],
                    'PaymentTerm'   => $payload['payment_terms'],
                    'Remarks'        => $payload['remarks'],
                    'Active'         => 'A',
                    'Status'         => 'Draft',
                    'SW'             => $SW,
                    'SWOrdinal'      => $SWOrdinal
                ]);
            }

            // Insert items
            foreach ($payload['items'] as $i => $item) {
                $idUnit     = DB::table('unit')->where('SW', $item['uom'])->value('ID');
                $idCurrency = DB::table('unit')->where('SW', $item['currency'])->value('ID');
                $qty        = (float) $item['qty'];
                $price      = (float) $item['price'];

                DB::table('purchaseorderitem')->insert([
                    'IDM'            => $idPO,
                    'Ordinal'        => $i + 1,
                    'Product'        => $item['product'],
                    'ProductChinese' => $item['product_chinese'],
                    'Qty'            => $qty,
                    'Unit'           => $idUnit,
                    'Price'          => $price,
                    'Currency'       => $idCurrency,
                    'Total'     => $qty * $price,
                    'Supplier'       => $item['supplier'],
                    'Note'           => $item['note'] ?? null,
                    // 'LinkQuoItem'    => $item['link_quo_item'],
                    'LinkID'         => $item['link_id'],
                    'LinkOrd'        => $item['link_ord'],
                    // 'LinkDetail'     => $item['link_detail'],
                ]);
            }

            DB::commit();
            $msg = $existing ? 'PO berhasil diperbarui.' : 'Draft PO berhasil disimpan.';
            return response()->json($this->SetReturn(true, $msg, ['idPO' => $idPO], null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                $this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500
            );
        }
    }

    // ── Submit: ubah status + kirim email ──────────────────────
    public function submit(Request $request){
        $payload  = $request->json()->all();
        $idPO     = $payload['id_po'];
        $emailRaw = $payload['emails'] ?? '';

        DB::beginTransaction();
        try {
            $po = DB::table('purchaseorder')->where('ID', $idPO)->first();
            if (!$po) {
                return response()->json(
                    $this->SetReturn(false, 'PO tidak ditemukan.', null, null), 404
                );
            }
            if ($po->Status === 'Sent') {
                return response()->json(
                    $this->SetReturn(false, 'PO sudah pernah di-submit.', null, null), 422
                );
            }

            // ── Ambil Header (pakai query dari print) ─────────────
            $Header = FacadesDB::selectOne("
                SELECT
                    PO.ID idPO, PO.TransDate, PO.DeliveryDate, PO.SW,
                    PO.Supplier, PT.DescriptionEN PaymentTerm, PO.Remarks, PO.Status, PO.UserName,
                    PO.EntryDate,
                    CONCAT('PI/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodePI,
                    CONCAT('QUO/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodeQuo
                FROM purchaseorder PO
                JOIN purchaseinquiry PI ON PO.RefNo = PI.SW
                JOIN paymenttermm PT ON PO.PaymentTerm = PT.ID
                WHERE PO.ID = ?
            ", [$idPO]);

            // ── Ambil Items (pakai query dari print) ───────────────
            $items = FacadesDB::select("
                SELECT
                    POI.Ordinal,
                    POI.Product,
                    POI.ProductChinese,
                    POI.Qty,
                    POI.Price,
                    POI.Total,
                    POI.Supplier,
                    POI.Note,
                    UC.SW  CurrencySW,
                    UU.SW  UnitSW,
                    PII.Photo  PhotoPI,
                    SOD.Photo  PhotoSupplier
                FROM purchaseorderitem POI
                JOIN unit UC ON POI.Currency = UC.ID
                JOIN unit UU ON POI.Unit     = UU.ID
                LEFT JOIN quotationitem QI
                    ON POI.LinkID = QI.IDM AND POI.LinkOrd = QI.Ordinal
                LEFT JOIN requestquotationitem RFQI
                    ON QI.LinkID = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                LEFT JOIN supplierofferitemdetail SOD
                    ON RFQI.LinkID = SOD.LinkID
                    AND RFQI.LinkOrd = SOD.LinkOrd
                    AND RFQI.LinkDetail = SOD.Ordinal
                LEFT JOIN supplierofferitem SOI
                    ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                LEFT JOIN purchaseinquiryitem PII
                    ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
                WHERE POI.IDM = ?
                ORDER BY POI.Ordinal
            ", [$idPO]);

            // ── Update status ──────────────────────────────────────
            DB::table('purchaseorder')
                ->where('ID', $idPO)
                ->update(['Status' => 'Sent', 'Active' => 'P']);

            DB::table('purchaseinquiry')
                ->where('SW', $po->RefNo)
                ->update(['Status' => 'PO Sent']);

            DB::commit();

            // ── Kirim email ────────────────────────────────────────
            $msg = 'Purchase Order berhasil diproses.';
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    // Susun $data — key sesuai blade mail
                    $data = [
                        'code_po'         => $Header->SW,
                        'code_quo'        => $Header->CodeQuo,
                        'code_pi'         => $Header->CodePI,
                        'po_date'         => $Header->TransDate,
                        'delivery_date'   => $Header->DeliveryDate,
                        'supplier'        => $Header->Supplier,
                        'payment_terms'   => $Header->PaymentTerm,
                        'status'          => 'Sent',
                        'entry_by'        => $Header->UserName,
                        'entry_date'      => \Carbon\Carbon::parse($Header->EntryDate ?? now())->format('d M Y'),
                        'remarks'         => $Header->Remarks ?? null,
                        '_attach_files'   => [],

                        // Items — key sesuai blade mail
                        'items' => collect($items)->map(fn($i) => [
                            'product'         => $i->Product,
                            'product_chinese' => $i->ProductChinese,
                            'qty'             => $i->Qty,
                            'uom'             => $i->UnitSW,
                            'currency'        => $i->CurrencySW,
                            'price'           => $i->Price,
                            'total_price'     => $i->Total,
                            'supplier'        => $i->Supplier,
                            'note'            => $i->Note,
                            // Foto — $message->embed() akan handle di GeneralMail
                            'photo_pi'        => $i->PhotoPI,
                            'photo_supplier'  => $i->PhotoSupplier, // JSON array string
                        ])->toArray(),
                    ];

                    $subject = 'PO - ' . $Header->SW . ' - '
                            . \Carbon\Carbon::parse($Header->TransDate)->format('d M Y');

                    try {
                        foreach ($emailList as $email) {
                            Mail::to($email)->send(
                                new GeneralMail($data, $subject, 'Buying.PurchaseOrder.mail')
                            );
                        }
                        $msg .= ' Email terkirim ke: ' . implode(', ', $emailList) . '.';
                    } catch (\Exception $e) {
                        $msg .= ' Peringatan: email gagal — ' . $e->getMessage();
                    }
                } else {
                    $msg .= ' Email tidak valid, dilewati.';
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

    // ── Print ──────────────────────────────────────────────────
    public function print(Request $request){
        $id_po = $request->id_po;

        $Header = FacadesDB::selectOne("
            SELECT
                PO.ID idPO, PO.TransDate, PO.DeliveryDate, PO.SW code_po, UC.SW Currency, PO.ExchangeRate,
                PO.Supplier, PT.DescriptionEN PaymentTerm, PO.Remarks, PO.Status, PO.UserName,
                IFNULL(PO.Type, '') Type,
                CONCAT('PI/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodePI,
                CONCAT('QUO/',PI.SWYear,'/',LPAD(PI.SWMonth,2,'0'),'/',LPAD(PI.SWOrdinal,3,'0')) CodeQuo
            FROM purchaseorder PO
            JOIN purchaseinquiry PI ON PO.RefNo = PI.SW
            JOIN paymenttermm PT ON PO.PaymentTerm = PT.ID
            JOIN unit UC ON PO.Currency = UC.ID
            WHERE PO.ID = ?
        ", [$id_po]);

        if (!$Header) abort(404);

        $items = FacadesDB::select("
            SELECT
                POI.Ordinal,
                POI.Product,
                POI.ProductChinese,
                POI.Qty,
                POI.Price,
                POI.Total,
                POI.Supplier,
                POI.Note,
                UC.SW CurrencySW,
                UU.SW UnitSW,
                PII.Photo PhotoPI,
                SOD.Photo PhotoSupplier 
            FROM
                purchaseorderitem POI
                JOIN unit UC ON POI.Currency = UC.ID
                JOIN unit UU ON POI.Unit = UU.ID
                LEFT JOIN quotationitem QI ON POI.LinkID = QI.IDM AND POI.LinkOrd = QI.Ordinal
                LEFT JOIN requestquotationitem RFQI ON QI.LinkID = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal 
            WHERE
                POI.IDM = ?
            ORDER BY
                POI.Ordinal
        ", [$id_po]);

        // PO Internal dicetak tanpa kop surat perusahaan (langsung ke judul).
        $isInternal = \App\Helpers\DocType::isInternal($Header->Type ?? null);

        return view('Buying.PurchaseOrder.print', compact('Header', 'items', 'isInternal'));
    }
}