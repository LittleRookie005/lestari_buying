<?php
namespace App\Http\Controllers\Buying;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Mail\GeneralMail;

use App\Helpers\StatusTracker;

class PurchaseInvoiceController extends Controller{

    private function SetReturn($success, $message, $data, $error){
        return compact('success', 'message', 'data', 'error');
    }

    // ── Index: daftar Invoice ──────────────────────────────────────
    public function index(){
        $dataINV = DB::select("
            SELECT
                PI.ID,
                PI.SW                                           CodePI,
                IFNULL(PI.Supplier, '-')                        Supplier,
                DATE_FORMAT(PI.TransDate, '%d %M %Y')           TransDate,
                DATE_FORMAT(PI.DueDate, '%d %M %Y')             DueDate,
                COUNT(PII.Ordinal)                              TotalItem,
                IFNULL(PI.GrandTotal, 0)                        GrandTotal,
                PI.Status                                       StatusPI,
                UC.SW Currency
            FROM
                purchaseinvoice PI
                JOIN purchaseinvoiceitem PII ON PI.ID = PII.IDM
                JOIN unit UC ON PI.Currency = UC.ID
            WHERE
                PI.Active <> 'C'
            GROUP BY
                PI.ID
            ORDER BY
                PI.ID DESC
        ");

        return view('Buying.PurchaseInvoice.index', compact('dataINV'));
    }

    // ── Create: form Invoice kosong ───────────────────────────────
    public function create(){
        $listuom         = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency    = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");
        $listpaymentterm = DB::select("SELECT ID, DescriptionEN FROM paymenttermm");

        $Header = (object) [
            'ID'            => null,
            'SW'            => null,
            'TransDate'     => date('Y-m-d'),
            'DueDate'       => date('Y-m-d', strtotime('+30 days')),
            'Supplier'      => 'PT. Cinyie Jewellry Equipment Indonesia',
            'Currency'      => '26',
            'idSJ'          => null,
            'ExchangeRate'  => '',
            'PaymentTerm'   => '',
            'Remarks'       => '',
            'Status'        => null,
            'SubTotal'      => 0,
            'DiscountAmount'=> 0,
            'ChargesTotal'  => 0,
            'GrandTotal'    => 0,
            'UserName'      => session('UserEntry'),
        ];

        $items      = [];
        $charges    = [];
        $countItems = 0;
        $mode       = 'create';

        $returnHTML = view('Buying.PurchaseInvoice.show', compact(
            'Header', 'items', 'charges', 'listuom', 'listcurrency',
            'countItems', 'mode', 'listpaymentterm'
        ))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // ── Show: load Invoice yang sudah ada ─────────────────────────
    public function show(Request $request){
        $id_inv = $request->id_inv;

        $listuom         = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency    = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");
        $listpaymentterm = DB::select("SELECT ID, DescriptionEN FROM paymenttermm");

        $Header = DB::selectOne("
            SELECT
                PI.ID,
                PI.SW,
                DATE_FORMAT(PI.TransDate, '%Y-%m-%d')       TransDate,
                DATE_FORMAT(PI.DueDate, '%Y-%m-%d')         DueDate,
                IFNULL(PI.Supplier, '')                     Supplier,
                IFNULL(PI.PaymentTerm, '')                  PaymentTerm,
                IFNULL(PI.Currency, '')                     Currency,
                IFNULL(PI.ExchangeRate, '')                 ExchangeRate,
                IFNULL(PI.Remarks, '')                      Remarks,
                IFNULL(PI.SubTotal, 0)                      SubTotal,
                IFNULL(PI.DiscountAmount, 0)                DiscountAmount,
                IFNULL(PI.ChargesTotal, 0)                  ChargesTotal,
                IFNULL(PI.GrandTotal, 0)                    GrandTotal,
                PI.Status,
                PI.UserName,
                DATE_FORMAT(PI.EntryDate, '%d %M %Y')       EntryDate,
                SJI.IDM idSJ
            FROM purchaseinvoice PI
            LEFT JOIN surat_jalan_item SJI ON PI.ID = SJI.LinkID
            WHERE PI.ID = ?
            GROUP BY PI.ID
        ", [$id_inv]);

        if (!$Header) {
            return response()->json($this->SetReturn(false, 'Invoice not found.', null, null), 404);
        }

        $mode = match ($Header->Status ?? null) {
            'Draft' => 'view',
            'Sent'  => 'sent',
            default => 'view',
        };

        $items = DB::select("
            SELECT
                PII.Ordinal,
                PII.Product,
                PII.ProductChinese,
                PII.Qty,
                PII.Price,
                PII.Total,
                PII.Discount,
                PII.Note,
                PII.LinkID,
                PII.LinkOrd,
                UC.SW                                       CurrencySW,
                UC.ID                                       CurrencyID,
                UU.SW                                       UnitSW,
                UU.ID                                       UnitID
            FROM
                purchaseinvoiceitem PII
                JOIN unit UC ON PII.Currency = UC.ID
                JOIN unit UU ON PII.Unit     = UU.ID
            WHERE
                PII.IDM = ?
            ORDER BY
                PII.Ordinal
        ", [$id_inv]);

        $countItems = count($items);

        $charges = DB::select("
            SELECT
                PIC.Ordinal,
                PIC.Description,
                PIC.Amount,
                PIC.Note
            FROM purchaseinvoicecharge PIC
            WHERE PIC.IDM = ?
            ORDER BY PIC.Ordinal
        ", [$id_inv]);

        $returnHTML = view('Buying.PurchaseInvoice.show', compact(
            'Header', 'items', 'charges', 'listuom', 'listcurrency',
            'countItems', 'mode', 'listpaymentterm'
        ))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // ── Available Items: PO items yang belum masuk invoice ─────────
    // public function availableItems(Request $request){
    //     $q          = trim($request->get('q', ''));
    //     $debug      = $request->boolean('debug');
    //     $currentInv = (int) ($request->get('current_inv') ?: 0);

    //     $rows = DB::select("
    //         SELECT
    //             POI.IDM                                             IDQuot,
    //             POI.Ordinal                                         OrdQuot,
    //             PO.SW                                               CodePO,
    //             PO.SW                                               RefNo,
    //             POI.Product,
    //             POI.ProductChinese,
    //             POI.Qty,
    //             POI.Price,
    //             (POI.Qty * POI.Price)                               Total,
    //             IFNULL(POI.Supplier, PO.Supplier)                   Supplier,
    //             POI.Note,
    //             POI.LinkID,
    //             POI.LinkOrd,
    //             POI.Unit                                            UnitID,
    //             POI.Currency                                        CurrencyID,
    //             UU.SW                                               UnitSW,
    //             UC.SW                                               CurrencySW,
    //             (
    //                 SELECT COUNT(*)
    //                 FROM purchaseinvoiceitem PIX
    //                 JOIN purchaseinvoice PIH ON PIX.IDM = PIH.ID
    //                 WHERE PIX.LinkID  = POI.IDM
    //                   AND PIX.LinkOrd = POI.Ordinal
    //                   AND PIH.ID <> ?
    //                   AND (PIH.Active IS NULL OR PIH.Active <> 'C')
    //             )                                                   UsedByOther
    //         FROM
    //             purchaseorderitem POI
    //             JOIN purchaseorder PO ON POI.IDM = PO.ID
    //             JOIN unit UU         ON POI.Unit     = UU.ID
    //             JOIN unit UC         ON POI.Currency  = UC.ID
    //         WHERE
    //             PO.Status = 'Sent'
    //             AND (PO.Active IS NULL OR PO.Active <> 'C')
    //         ORDER BY
    //             POI.IDM DESC, POI.Ordinal
    //     ", [$currentInv]);

    //     if ($debug) {
    //         return response()->json($this->SetReturn(true, 'DEBUG', [
    //             'current_inv' => $currentInv,
    //             'total_rows'  => count($rows),
    //             'rows'        => $rows,
    //         ], null));
    //     }

    //     $result = [];
    //     foreach ($rows as $r) {
    //         if ((int) $r->UsedByOther > 0) {
    //             continue;
    //         }
    //         if ($q !== '') {
    //             $hay = strtolower($r->Product . ' ' . $r->ProductChinese . ' ' .
    //                               $r->Supplier . ' ' . $r->CodePO . ' ' . $r->RefNo);
    //             if (strpos($hay, strtolower($q)) === false) {
    //                 continue;
    //             }
    //         }
    //         $result[] = $r;
    //     }

    //     return response()->json($this->SetReturn(true, 'Success', ['items' => $result], null));
    // } 

    public function availableItems(Request $request){
        $q          = trim($request->get('q', ''));
        $debug      = $request->boolean('debug');
        $currentInv = (int) ($request->get('current_inv') ?: 0);

        $rows = DB::select("
            SELECT
                POI.IDM                                             IDQuot,
                POI.Ordinal                                         OrdQuot,
                PO.SW                                               CodePO,
                PO.SW                                               RefNo,
                POI.Product,
                POI.ProductChinese,
                POI.Qty                                             QtyPO,
                POI.Price,
                IFNULL(POI.Supplier, PO.Supplier)                   Supplier,
                POI.Note,
                POI.LinkID,
                POI.LinkOrd,
                POI.Unit                                            UnitID,
                POI.Currency                                        CurrencyID,
                UU.SW                                               UnitSW,
                UC.SW                                               CurrencySW,
                IFNULL((
                    SELECT SUM(PIX.Qty)
                    FROM purchaseinvoiceitem PIX
                    JOIN purchaseinvoice PIH ON PIX.IDM = PIH.ID
                    WHERE PIX.LinkID  = POI.IDM
                    AND PIX.LinkOrd = POI.Ordinal
                    AND PIH.ID <> ?
                    AND (PIH.Active IS NULL OR PIH.Active <> 'C')
                ), 0)                                               QtyUsedOther
            FROM
                purchaseorderitem POI
                JOIN purchaseorder PO ON POI.IDM = PO.ID
                JOIN unit UU         ON POI.Unit     = UU.ID
                JOIN unit UC         ON POI.Currency  = UC.ID
            WHERE
                PO.Status IN ('Sent', 'Partial Delivery', 'Fully Delivered', 'Partial Invoice')
                AND (PO.Active IS NULL OR PO.Active <> 'C')
            ORDER BY
                POI.IDM DESC, POI.Ordinal
        ", [$currentInv]);

        if ($debug) {
            return response()->json($this->SetReturn(true, 'DEBUG', [
                'current_inv' => $currentInv,
                'total_rows'  => count($rows),
                'rows'        => $rows,
            ], null));
        }

        $result = [];
        foreach ($rows as $r) {
            $qtyPending = $r->QtyPO - $r->QtyUsedOther;

            if ($qtyPending <= 0) {
                continue;
            }

            if ($q !== '') {
                $hay = strtolower($r->Product . ' ' . $r->ProductChinese . ' ' .
                                $r->Supplier . ' ' . $r->CodePO . ' ' . $r->RefNo);
                if (strpos($hay, strtolower($q)) === false) {
                    continue;
                }
            }

            $r->Qty        = $qtyPending;
            $r->QtyPending = $qtyPending;
            $r->Total      = $qtyPending * $r->Price;

            $result[] = $r;
        }

        return response()->json($this->SetReturn(true, 'Success', ['items' => $result], null));
    }

    // ── Save: simpan / update draft Invoice ───────────────────────
    public function store(Request $request){
        $payload = $request->json()->all();
        $idInv   = $payload['id_inv'] ?? null;

        if (empty($payload['items'])) {
            return response()->json(
                $this->SetReturn(false, 'Please select at least one item.', null, null), 422
            );
        }

        $required = [
            'trans_date'    => 'Invoice Date',
            'currency'      => 'Currency',
            // 'exchangerate'  => 'Exchange Rate',
            'supplier'      => 'Supplier',
            'payment_terms' => 'Payment Terms',
        ];

        $errors = [];
        foreach ($required as $field => $label) {
            if (empty($payload[$field])) {
                $errors[] = $label;
            }
        }
        if (!empty($errors)) {
            $message = 'The following fields are required:' . implode(', ', $errors);
            return response()->json(
                $this->SetReturn(false, $message, null, null), 422
            );
        }

        DB::beginTransaction();
        try {

            // Validasi: qty item tidak boleh melebihi sisa QtyPO yang belum diinvoice
            // foreach ($payload['items'] as $item) {
            //     $linkId  = (int) $item['link_id'];
            //     $linkOrd = (int) $item['link_ord'];
            //     if (!$linkId) continue;

            //     $qtyPO = (float) DB::table('purchaseorderitem')
            //         ->where('IDM', $linkId)
            //         ->where('Ordinal', $linkOrd)
            //         ->value('Qty') ?? 0;

            //     $qtyUsedOther = (float) DB::table('purchaseinvoiceitem as pii')
            //         ->join('purchaseinvoice as pih', 'pii.IDM', '=', 'pih.ID')
            //         ->where('pii.LinkID', $linkId)
            //         ->where('pii.LinkOrd', $linkOrd)
            //         ->when($idInv, fn ($qb) => $qb->where('pii.IDM', '<>', $idInv))
            //         ->where(fn ($qb) => $qb
            //             ->whereNull('pih.Active')
            //             ->orWhere('pih.Active', '<>', 'C')
            //         )
            //         ->sum('pii.Qty');

            //     $qtyPending = $qtyPO - $qtyUsedOther;
            //     $qtyInput   = (float) $item['qty'];

            //     if ($qtyInput > $qtyPending) {
            //         DB::rollBack();
            //         return response()->json($this->SetReturn(
            //             false,
            //             "Item \"{$item['product']}\": qty melebihi sisa PO. " .
            //             "Sisa tersedia: {$qtyPending}, qty diinput: {$qtyInput}.",
            //             null, null
            //         ), 422);
            //     }
            // }          
            
            $qtyPOMap = [];

            foreach ($payload['items'] as $item) {
                $linkId  = (int) $item['link_id'];
                $linkOrd = (int) $item['link_ord'];
                if (!$linkId) continue;

                $qtyPO = (float) DB::table('purchaseorderitem')
                    ->where('IDM', $linkId)
                    ->where('Ordinal', $linkOrd)
                    ->value('Qty') ?? 0;

                $qtyPOMap["{$linkId}-{$linkOrd}"] = $qtyPO;

                $qtyUsedOther = (float) DB::table('purchaseinvoiceitem as pii')
                    ->join('purchaseinvoice as pih', 'pii.IDM', '=', 'pih.ID')
                    ->where('pii.LinkID', $linkId)
                    ->where('pii.LinkOrd', $linkOrd)
                    ->when($idInv, fn ($qb) => $qb->where('pii.IDM', '<>', $idInv))
                    ->where(fn ($qb) => $qb
                        ->whereNull('pih.Active')
                        ->orWhere('pih.Active', '<>', 'C')
                    )
                    ->sum('pii.Qty');

                $qtyPending = $qtyPO - $qtyUsedOther;
                $qtyInput   = (float) $item['qty'];

                if ($qtyInput > $qtyPending) {
                    DB::rollBack();
                    return response()->json($this->SetReturn(
                        false,
                        "Item \"{$item['product']}\": quantity exceeds the remaining PO quantity. " .
                        "Available quantity: {$qtyPending}, entered quantity: {$qtyInput}.",
                        null, null
                    ), 422);
                }
            }

            // Hitung SubTotal, DiscountAmount, ChargesTotal, GrandTotal
            $subTotal       = 0;
            $discountAmount = 0;
            foreach ($payload['items'] as $item) {
                $qty      = (float) $item['qty'];
                $price    = (float) $item['price'];
                $discount = (float) ($item['discount'] ?? 0);
                $subTotal       += $qty * $price;
                $discountAmount += $discount;
            }

            $chargesTotal = 0;
            foreach (($payload['charges'] ?? []) as $charge) {
                $chargesTotal += (float) ($charge['amount'] ?? 0);
            }

            $grandTotal = max($subTotal - $discountAmount + $chargesTotal, 0);

            if ($idInv) {
                // ── UPDATE ──
                $existing = DB::table('purchaseinvoice')->where('ID', $idInv)->first();
                if (!$existing) {
                    DB::rollBack();
                    return response()->json(
                        $this->SetReturn(false, 'Invoice not found.', null, null), 404
                    );
                }
                if ($existing->Status === 'Sent') {
                    DB::rollBack();
                    return response()->json(
                        $this->SetReturn(false, 'Invoice has already been submitted and cannot be modified.', null, null), 422
                    );
                }

                DB::table('purchaseinvoice')->where('ID', $idInv)->update([
                    'TransDate'      => $payload['trans_date'],
                    'DueDate'        => $payload['due_date'],
                    'Currency'       => $payload['currency'],
                    'ExchangeRate'   => $payload['exchangerate'] ?: null,
                    'Supplier'       => $payload['supplier'],
                    'PaymentTerm'    => $payload['payment_terms'],
                    'Remarks'        => $payload['remarks'],
                    'SubTotal'       => $subTotal,
                    'DiscountAmount' => $discountAmount,
                    'ChargesTotal'   => $chargesTotal,
                    'GrandTotal'     => $grandTotal,
                ]);

                DB::table('purchaseinvoiceitem')->where('IDM', $idInv)->delete();
                DB::table('purchaseinvoicecharge')->where('IDM', $idInv)->delete();
            } else {
                // ── CREATE ──
                $GenerateSW = DB::selectOne("
                    SELECT
                        CASE WHEN MAX(SWOrdinal) IS NULL THEN 1 ELSE MAX(SWOrdinal) + 1 END AS SWOrdinal
                    FROM purchaseinvoice
                    WHERE MONTH(TransDate) = MONTH(CURDATE())
                      AND YEAR(TransDate)  = YEAR(CURDATE())
                ");
                $SWOrdinal = $GenerateSW->SWOrdinal;
                $SW = 'INV-' . date('Y') . '/' . str_pad(date('m'), 2, '0', STR_PAD_LEFT)
                    . '/' . str_pad($SWOrdinal, 3, '0', STR_PAD_LEFT);

                $idInv = DB::table('purchaseinvoice')->insertGetId([
                    'UserName'       => session('UserEntry'),
                    'EntryDate'      => now(),
                    'Remarks'        => $payload['remarks'],
                    'SW'             => $SW,
                    'TransDate'      => $payload['trans_date'],
                    'DueDate'        => $payload['due_date'],
                    'Currency'       => $payload['currency'],
                    'ExchangeRate'   => $payload['exchangerate'] ?: null,
                    'Supplier'       => $payload['supplier'],
                    'PaymentTerm'    => $payload['payment_terms'],
                    'SWOrdinal'      => $SWOrdinal,
                    'SubTotal'       => $subTotal,
                    'DiscountAmount' => $discountAmount,
                    'ChargesTotal'   => $chargesTotal,
                    'GrandTotal'     => $grandTotal,
                    'Active'         => 'A',
                    'Status'         => 'Draft',
                ]);
                $existing = null;
            }

            // ── Insert items ──
            foreach (array_values($payload['items']) as $i => $item) {
                $idUnit     = DB::table('unit')->where('SW', $item['uom'])->value('ID');
                $idCurrency = DB::table('unit')->where('SW', $item['currency'])->value('ID');
                $qty        = (float) $item['qty'];
                $price      = (float) $item['price'];
                $discount   = (float) ($item['discount'] ?? 0);
                $lineTotal  = max(($qty * $price) - $discount, 0);

                // Ambil QtyPO dari purchaseorderitem asli
                $linkId  = (int) $item['link_id'];
                $linkOrd = (int) $item['link_ord'];
                // $qtyPO   = 0;
                // if ($linkId) {
                //     $qtyPO = (float) DB::table('purchaseorderitem')
                //         ->where('IDM', $linkId)
                //         ->where('Ordinal', $linkOrd)
                //         ->value('Qty') ?? 0;
                // }
                $qtyPO   = $qtyPOMap["{$linkId}-{$linkOrd}"] ?? 0;                

                DB::table('purchaseinvoiceitem')->insert([
                    'IDM'            => $idInv,
                    'Ordinal'        => $i + 1,
                    'Product'        => $item['product'],
                    'ProductChinese' => $item['product_chinese'],
                    'Qty'            => $qty,
                    'QtyPO'          => $qtyPO,
                    'Unit'           => $idUnit,
                    'Price'          => $price,
                    'Currency'       => $idCurrency,
                    'Discount'       => $discount,
                    'Total'          => $lineTotal,
                    'Note'           => $item['note'] ?? null,
                    'LinkID'         => $linkId,
                    'LinkOrd'        => $linkOrd,
                    'QtyReceived'    => 0,
                    // 'QtyPending'     => $qty,
                    // 'ReceivedDate'   => null,
                ]);
            }

            // ── Insert charges ──
            foreach (array_values($payload['charges'] ?? []) as $i => $charge) {
                $amount = (float) ($charge['amount'] ?? 0);
                if (empty($charge['description']) && $amount == 0) continue;

                DB::table('purchaseinvoicecharge')->insert([
                    'IDM'         => $idInv,
                    'Ordinal'     => $i + 1,
                    'Description' => $charge['description'] ?? '',
                    'Amount'      => $amount,
                    'Note'        => $charge['note'] ?? null,
                ]);
            }

            StatusTracker::onSave('INV', $idInv);

            DB::commit();
            $msg = $existing ? 'Invoice updated successfully.' : 'Invoice draft saved successfully.';
            return response()->json($this->SetReturn(true, $msg, ['idInv' => $idInv], null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                $this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500
            );
        }
    }

    // ── Submit: ubah status + kirim email ─────────────────────────
    // public function submit(Request $request){
    //     $payload  = $request->json()->all();
    //     $idInv    = $payload['id_inv'];
    //     $emailRaw = $payload['emails'] ?? '';

    //     DB::beginTransaction();
    //     try {
    //         $inv = DB::table('purchaseinvoice')->where('ID', $idInv)->first();
    //         if (!$inv) {
    //             return response()->json(
    //                 $this->SetReturn(false, 'Invoice tidak ditemukan.', null, null), 404
    //             );
    //         }
    //         if ($inv->Status === 'Sent') {
    //             return response()->json(
    //                 $this->SetReturn(false, 'Invoice sudah pernah di-submit.', null, null), 422
    //             );
    //         }

    //         $Header = DB::selectOne("
    //             SELECT
    //                 PI.ID,
    //                 PI.TransDate,
    //                 PI.DueDate,
    //                 PI.SW,
    //                 PI.Supplier,
    //                 PT.DescriptionEN                            PaymentTerm,
    //                 PI.Remarks,
    //                 PI.Status,
    //                 PI.SubTotal,
    //                 PI.DiscountAmount,
    //                 PI.ChargesTotal,
    //                 PI.GrandTotal,
    //                 PI.UserName,
    //                 PI.EntryDate
    //             FROM purchaseinvoice PI
    //             LEFT JOIN paymenttermm PT ON PI.PaymentTerm = PT.ID
    //             WHERE PI.ID = ?
    //         ", [$idInv]);

    //         $items = DB::select("
    //             SELECT
    //                 PII.Ordinal,
    //                 PII.Product,
    //                 PII.ProductChinese,
    //                 PII.Qty,
    //                 PII.QtyPO,
    //                 PII.Price,
    //                 PII.Discount,
    //                 PII.Total,
    //                 PII.Note,
    //                 UC.SW       CurrencySW,
    //                 UU.SW       UnitSW
    //             FROM purchaseinvoiceitem PII
    //             JOIN unit UC ON PII.Currency = UC.ID
    //             JOIN unit UU ON PII.Unit     = UU.ID
    //             WHERE PII.IDM = ?
    //             ORDER BY PII.Ordinal
    //         ", [$idInv]);

    //         $charges = DB::select("
    //             SELECT Ordinal, Description, Amount, Note
    //             FROM purchaseinvoicecharge
    //             WHERE IDM = ?
    //             ORDER BY Ordinal
    //         ", [$idInv]);

    //         DB::table('purchaseinvoice')->where('ID', $idInv)
    //             ->update(['Status' => 'Sent', 'Active' => 'P']);

    //         DB::commit();

    //         $msg = 'Invoice berhasil diproses.';
    //         if (!empty(trim($emailRaw))) {
    //             $emailList = array_values(array_filter(
    //                 array_map('trim', explode(',', $emailRaw)),
    //                 fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
    //             ));

    //             if (!empty($emailList)) {
    //                 $data = [
    //                     'code_inv'       => $Header->SW,
    //                     'inv_date'       => $Header->TransDate,
    //                     'due_date'       => $Header->DueDate,
    //                     'supplier'       => $Header->Supplier,
    //                     'payment_terms'  => $Header->PaymentTerm,
    //                     'sub_total'      => $Header->SubTotal,
    //                     'discount'       => $Header->DiscountAmount,
    //                     'charges_total'  => $Header->ChargesTotal,
    //                     'grand_total'    => $Header->GrandTotal,
    //                     'status'         => 'Sent',
    //                     'entry_by'       => $Header->UserName,
    //                     'entry_date'     => \Carbon\Carbon::parse($Header->EntryDate ?? now())->format('d M Y'),
    //                     'remarks'        => $Header->Remarks ?? null,
    //                     '_attach_files'  => [],
    //                     'items'          => collect($items)->map(fn ($i) => [
    //                         'product'         => $i->Product,
    //                         'product_chinese' => $i->ProductChinese,
    //                         'qty'             => $i->Qty,
    //                         'qty_po'          => $i->QtyPO,
    //                         'uom'             => $i->UnitSW,
    //                         'currency'        => $i->CurrencySW,
    //                         'price'           => $i->Price,
    //                         'discount'        => $i->Discount,
    //                         'total_price'     => $i->Total,
    //                         'note'            => $i->Note,
    //                     ])->toArray(),
    //                     'charges'        => collect($charges)->map(fn ($c) => [
    //                         'description' => $c->Description,
    //                         'amount'      => $c->Amount,
    //                         'note'        => $c->Note,
    //                     ])->toArray(),
    //                 ];

    //                 $subject = 'Invoice - ' . $Header->SW . ' - '
    //                     . \Carbon\Carbon::parse($Header->TransDate)->format('d M Y');

    //                 try {
    //                     foreach ($emailList as $email) {
    //                         Mail::to($email)->send(
    //                             new GeneralMail($data, $subject, 'Buying.PurchaseInvoice.mail')
    //                         );
    //                     }
    //                     $msg .= ' Email terkirim ke: ' . implode(', ', $emailList) . '.';
    //                 } catch (\Exception $e) {
    //                     $msg .= ' Peringatan: email gagal — ' . $e->getMessage();
    //                 }
    //             } else {
    //                 $msg .= ' Email tidak valid, dilewati.';
    //             }
    //         }

    //         return response()->json($this->SetReturn(true, $msg, null, null));

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json(
    //             $this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500
    //         );
    //     }
    // }

        // ── Submit: ubah status + kirim email ─────────────────────────
    // public function submit(Request $request){
    //     $payload  = $request->json()->all();
    //     $idInv    = $payload['id_inv'] ?? null;
    //     $emailRaw = $payload['emails'] ?? '';

    //     if (!$idInv) {
    //         return response()->json(
    //             $this->SetReturn(false, 'ID Invoice tidak ditemukan.', null, null), 422
    //         );
    //     }

    //     DB::beginTransaction();
    //     try {
    //         $inv = DB::table('purchaseinvoice')->where('ID', $idInv)->first();
    //         if (!$inv) {
    //             DB::rollBack();
    //             return response()->json(
    //                 $this->SetReturn(false, 'Invoice tidak ditemukan.', null, null), 404
    //             );
    //         }
    //         if ($inv->Status === 'Sent') {
    //             DB::rollBack();
    //             return response()->json(
    //                 $this->SetReturn(false, 'Invoice sudah pernah di-submit.', null, null), 422
    //             );
    //         }

    //         // ── Ambil Header lengkap ──
    //         $Header = DB::selectOne("
    //             SELECT
    //                 PI.ID,
    //                 DATE_FORMAT(PI.TransDate, '%Y-%m-%d')       TransDate,
    //                 DATE_FORMAT(PI.DueDate,   '%Y-%m-%d')       DueDate,
    //                 PI.SW,
    //                 PI.Supplier,
    //                 PT.DescriptionEN                            PaymentTerm,
    //                 PI.Remarks,
    //                 PI.Status,
    //                 IFNULL(PI.SubTotal, 0)                      SubTotal,
    //                 IFNULL(PI.DiscountAmount, 0)                DiscountAmount,
    //                 IFNULL(PI.ChargesTotal, 0)                  ChargesTotal,
    //                 IFNULL(PI.GrandTotal, 0)                    GrandTotal,
    //                 PI.UserName,
    //                 PI.EntryDate,
    //                 UC.SW                                       Currency,
    //                 PI.ExchangeRate
    //             FROM purchaseinvoice PI
    //             LEFT JOIN paymenttermm PT ON PI.PaymentTerm = PT.ID
    //             LEFT JOIN unit UC        ON PI.Currency     = UC.ID
    //             WHERE PI.ID = ?
    //         ", [$idInv]);

    //         // ── Ambil Items ──
    //         $items = DB::select("
    //             SELECT
    //                 PII.Ordinal,
    //                 PII.Product,
    //                 PII.ProductChinese,
    //                 PII.Qty,
    //                 PII.QtyPO,
    //                 PII.Price,
    //                 PII.Discount,
    //                 PII.Total,
    //                 PII.Note,
    //                 PII.LinkID,
    //                 PII.LinkOrd,
    //                 UC.SW       CurrencySW,
    //                 UU.SW       UnitSW,
    //                 POI.LinkID IDQuot,
    //                 POI.LinkOrd OrdQuot
    //             FROM purchaseinvoiceitem PII
    //             LEFT JOIN purchaseorderitem POI ON PII.LinkID = POI.IDM AND PII.LinkOrd = POI.Ordinal
    //             JOIN unit UC ON PII.Currency = UC.ID
    //             JOIN unit UU ON PII.Unit     = UU.ID
    //             WHERE PII.IDM = ?
    //             ORDER BY PII.Ordinal
    //         ", [$idInv]);

    //         foreach ($items as $key => $value) {
    //             $idQUot = $value->IDQuot;
    //             $OrdQuot = $value->OrdQuot;

    //             if ($idQUot && $OrdQuot) {
    //                 $gambarSupp = DB::selectOne("
    //                 SELECT
    //                     SOD.Photo PhotoSupplier 
    //                 FROM
    //                     quotationitem QI
    //                     LEFT JOIN requestquotationitem RFQI ON QI.LinkID = RFQI.IDM 
    //                     AND QI.LinkOrd = RFQI.Ordinal
    //                     LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID 
    //                     AND RFQI.LinkOrd = SOD.LinkOrd 
    //                     AND RFQI.LinkDetail = SOD.Ordinal
    //                     LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM 
    //                     AND SOD.LinkOrd = SOI.Ordinal
    //                     LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM 
    //                     AND SOI.LinkOrd = PII.Ordinal 
    //                 WHERE
    //                     QI.IDM = ?
    //                     AND QI.Ordinal = ?
    //                 ",[$idQUot,$OrdQuot]);

    //                 if ($gambarSupp) {
    //                     $items[$key]->ImageSupplier = $gambarSupp->PhotoSupplier;
    //                 }else{
    //                     $items[$key]->ImageSupplier = null;
    //                 }
    //             }else{
    //                 $items[$key]->ImageSupplier = null;
    //             }
    //         }            

    //         // ── Ambil Charges ──
    //         $charges = DB::select("
    //             SELECT Ordinal, Description, Amount, Note
    //             FROM purchaseinvoicecharge
    //             WHERE IDM = ?
    //             ORDER BY Ordinal
    //         ", [$idInv]);

    //         // ── Update status ──
    //         DB::table('purchaseinvoice')->where('ID', $idInv)->update([
    //             'Status' => 'Sent',
    //             'Active' => 'P',
    //         ]);

    //         DB::commit();

    //         // ── Kirim email (di luar transaksi agar tidak rollback data) ──
    //         $msg = 'Invoice berhasil diproses.';

    //         if (!empty(trim($emailRaw))) {
    //             $emailList = array_values(array_filter(
    //                 array_map('trim', explode(',', $emailRaw)),
    //                 fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
    //             ));

    //             if (!empty($emailList)) {
    //                 // Susun data untuk template email
    //                 $data = [
    //                     'code_inv'       => $Header->SW,
    //                     'inv_date'       => $Header->TransDate,
    //                     'due_date'       => $Header->DueDate,
    //                     'supplier'       => $Header->Supplier,
    //                     'currency'       => $Header->Currency,
    //                     'exchange_rate'  => $Header->ExchangeRate,
    //                     'payment_terms'  => $Header->PaymentTerm,
    //                     'sub_total'      => $Header->SubTotal,
    //                     'discount'       => $Header->DiscountAmount,
    //                     'charges_total'  => $Header->ChargesTotal,
    //                     'grand_total'    => $Header->GrandTotal,
    //                     'status'         => 'Sent',
    //                     'entry_by'       => $Header->UserName,
    //                     'entry_date'     => \Carbon\Carbon::parse($Header->EntryDate ?? now())->format('d M Y'),
    //                     'remarks'        => $Header->Remarks ?? null,
    //                     '_attach_files'  => [],
    //                     'items'          => collect($items)->map(fn ($i) => [
    //                         'product'         => $i->Product,
    //                         'product_chinese' => $i->ProductChinese,
    //                         'qty'             => $i->Qty,
    //                         'qty_po'          => $i->QtyPO,
    //                         'uom'             => $i->UnitSW,
    //                         'currency'        => $i->CurrencySW,
    //                         'price'           => $i->Price,
    //                         'discount'        => $i->Discount,
    //                         'total_price'     => $i->Total,
    //                         'note'            => $i->Note,
    //                         'link_id'         => $i->LinkID,
    //                         'link_ord'        => $i->LinkOrd,
    //                         'ImageSupplier'   => $i->ImageSupplier,
    //                     ])->toArray(),
    //                     'charges'        => collect($charges)->map(fn ($c) => [
    //                         'description' => $c->Description,
    //                         'amount'      => $c->Amount,
    //                         'note'        => $c->Note,
    //                     ])->toArray(),
    //                 ];

    //                 $subject = 'Invoice ' . $Header->SW . ' — '
    //                     . $Header->Supplier . ' — '
    //                     . \Carbon\Carbon::parse($Header->TransDate)->format('d M Y');

    //                 try {
    //                     foreach ($emailList as $email) {
    //                         Mail::to($email)->send(
    //                             new GeneralMail($data, $subject, 'Buying.PurchaseInvoice.mail')
    //                         );
    //                     }
    //                     $msg .= ' Email terkirim ke: ' . implode(', ', $emailList) . '.';
    //                 } catch (\Exception $e) {
    //                     \Log::warning('Invoice email failed', [
    //                         'invoice' => $Header->SW,
    //                         'emails'  => $emailList,
    //                         'error'   => $e->getMessage(),
    //                     ]);
    //                     $msg .= ' Peringatan: email gagal dikirim — ' . $e->getMessage();
    //                 }
    //             } else {
    //                 $msg .= ' Format email tidak valid, dilewati.';
    //             }
    //         }

    //         return response()->json($this->SetReturn(true, $msg, null, null));

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         \Log::error('Invoice submit error', [
    //             'id_inv' => $idInv,
    //             'error'  => $e->getMessage(),
    //             'trace'  => $e->getTraceAsString(),
    //         ]);
    //         return response()->json(
    //             $this->SetReturn(false, 'Terjadi kesalahan: ' . $e->getMessage(), null, $e->getMessage()), 500
    //         );
    //     }
    // }
    
    // Submit Auto create Surat Jalan + Packing List
    public function submit(Request $request){
        $payload  = $request->json()->all();
        $idInv    = $payload['id_inv'] ?? null;
        $emailRaw = $payload['emails'] ?? '';

        $autoSJ = $payload['auto_sj'] ?? false;

        if (!$idInv) {
            return response()->json(
                $this->SetReturn(false, 'ID Invoice not found.', null, null), 422
            );
        }

        DB::beginTransaction();
        try {
            $inv = DB::table('purchaseinvoice')->where('ID', $idInv)->first();
            if (!$inv) {
                DB::rollBack();
                return response()->json(
                    $this->SetReturn(false, 'Invoice not found.', null, null), 404
                );
            }
            if ($inv->Status === 'Sent') {
                DB::rollBack();
                return response()->json(
                    $this->SetReturn(false, 'Invoice has already been submitted.', null, null), 422
                );
            }

            // ── Ambil Header lengkap ──
            $Header = DB::selectOne("
                SELECT
                    PI.ID,
                    DATE_FORMAT(PI.TransDate, '%Y-%m-%d')       TransDate,
                    DATE_FORMAT(PI.DueDate,   '%Y-%m-%d')       DueDate,
                    PI.SW,
                    PI.Supplier,
                    PT.DescriptionEN                            PaymentTerm,
                    PI.Remarks,
                    PI.Status,
                    IFNULL(PI.SubTotal, 0)                      SubTotal,
                    IFNULL(PI.DiscountAmount, 0)                DiscountAmount,
                    IFNULL(PI.ChargesTotal, 0)                  ChargesTotal,
                    IFNULL(PI.GrandTotal, 0)                    GrandTotal,
                    PI.UserName,
                    PI.EntryDate,
                    UC.SW                                       Currency,
                    PI.ExchangeRate
                FROM purchaseinvoice PI
                LEFT JOIN paymenttermm PT ON PI.PaymentTerm = PT.ID
                LEFT JOIN unit UC        ON PI.Currency     = UC.ID
                WHERE PI.ID = ?
            ", [$idInv]);

            // ── Ambil Items ──
            $items = DB::select("
                SELECT
                    PII.IDM,
                    PII.Ordinal,
                    PII.Product,
                    PII.ProductChinese,
                    PII.Qty,
                    PII.QtyPO,
                    PII.Price,
                    PII.Discount,
                    PII.Total,
                    PII.Note,
                    PII.LinkID,
                    PII.LinkOrd,
                    PII.Unit,
                    UC.SW       CurrencySW,
                    UU.SW       UnitSW,
                    POI.LinkID IDQuot,
                    POI.LinkOrd OrdQuot
                FROM purchaseinvoiceitem PII
                LEFT JOIN purchaseorderitem POI ON PII.LinkID = POI.IDM AND PII.LinkOrd = POI.Ordinal
                JOIN unit UC ON PII.Currency = UC.ID
                JOIN unit UU ON PII.Unit     = UU.ID
                WHERE PII.IDM = ?
                ORDER BY PII.Ordinal
            ", [$idInv]);

            foreach ($items as $key => $value) {
                $idQUot = $value->IDQuot;
                $OrdQuot = $value->OrdQuot;

                if ($idQUot && $OrdQuot) {
                    $gambarSupp = DB::selectOne("
                    SELECT
                        SOD.Photo PhotoSupplier 
                    FROM
                        quotationitem QI
                        LEFT JOIN requestquotationitem RFQI ON QI.LinkID = RFQI.IDM 
                        AND QI.LinkOrd = RFQI.Ordinal
                        LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID 
                        AND RFQI.LinkOrd = SOD.LinkOrd 
                        AND RFQI.LinkDetail = SOD.Ordinal
                        LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM 
                        AND SOD.LinkOrd = SOI.Ordinal
                        LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM 
                        AND SOI.LinkOrd = PII.Ordinal 
                    WHERE
                        QI.IDM = ?
                        AND QI.Ordinal = ?
                    ",[$idQUot,$OrdQuot]);

                    if ($gambarSupp) {
                        $items[$key]->ImageSupplier = $gambarSupp->PhotoSupplier;
                    }else{
                        $items[$key]->ImageSupplier = null;
                    }
                }else{
                    $items[$key]->ImageSupplier = null;
                }
            }            

            // ── Ambil Charges ──
            $charges = DB::select("
                SELECT Ordinal, Description, Amount, Note
                FROM purchaseinvoicecharge
                WHERE IDM = ?
                ORDER BY Ordinal
            ", [$idInv]);

            // ── Update status ──
            DB::table('purchaseinvoice')->where('ID', $idInv)->update([
                'Status' => 'Sent',
                'Active' => 'P',
            ]);

            $sjCreated = false;
            if ($autoSJ) {
                // CREATE SJ
                $headerDataSJ = [
                    'TransDate'       => date('Y-m-d'),
                    'Supplier'        => $Header->Supplier,
                    'DeliveryAddress' => "PT. Lestari Mulia Sentosa",
                    'Remarks'         => $Header->Remarks ?? null,
                    'Status'          => 'Draft',
                    'UserName'        => session('UserEntry'),
                    'Active'          => 'A'
                ];
    
                $GenerateSW_SJ = DB::selectOne("
                    SELECT
                        CASE WHEN MAX(SWOrdinal) IS NULL THEN 1 ELSE MAX(SWOrdinal) + 1 END AS SWOrdinal
                    FROM surat_jalan
                    WHERE MONTH(TransDate) = MONTH(CURDATE())
                        AND YEAR(TransDate)  = YEAR(CURDATE())
                ");
                $SWOrdinal_SJ = (int)$GenerateSW_SJ->SWOrdinal;
                $code_SJ = 'SJ-' . date('Ymd') . '-' . str_pad($SWOrdinal_SJ, 5, '0', STR_PAD_LEFT);         
                $headerDataSJ['SW'] = $code_SJ;
                $headerDataSJ['SWOrdinal'] = $SWOrdinal_SJ;
    
                $idSJ = DB::table('surat_jalan')->insertGetId($headerDataSJ);
    
                foreach ($items as $i => $item) {
    
                    DB::table('surat_jalan_item')->insert([
                        'IDM'            => $idSJ,
                        'Ordinal'        => $i+1,
                        'LinkID'         => (int)$item->IDM,
                        'LinkOrd'        => (int)$item->Ordinal,
                        'Product'        => $item->Product,
                        'ProductChinese' => $item->ProductChinese,
                        'Qty'            => $item->Qty,
                        'Unit'           => $item->Unit,
                        'Note'           => $item->Note,
                        'RefPO_ID'       => $item->LinkID,
                        'RefPO_Ord'      => $item->LinkOrd
                    ]);
                }

                $sjCreated = $idSJ ? true : false;
            }

            StatusTracker::onSubmit('INV', $idInv);

            DB::commit();

            // ── Kirim email (di luar transaksi agar tidak rollback data) ──
            $msg = 'Invoice processed successfully.';
            if ($sjCreated) {
                $msg .= ' Delivery Note and Packing List created successfully.';
            }

            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    // Susun data untuk template email
                    $data = [
                        'code_inv'       => $Header->SW,
                        'inv_date'       => $Header->TransDate,
                        'due_date'       => $Header->DueDate,
                        'supplier'       => $Header->Supplier,
                        'currency'       => $Header->Currency,
                        'exchange_rate'  => $Header->ExchangeRate,
                        'payment_terms'  => $Header->PaymentTerm,
                        'sub_total'      => $Header->SubTotal,
                        'discount'       => $Header->DiscountAmount,
                        'charges_total'  => $Header->ChargesTotal,
                        'grand_total'    => $Header->GrandTotal,
                        'status'         => 'Sent',
                        'entry_by'       => $Header->UserName,
                        'entry_date'     => \Carbon\Carbon::parse($Header->EntryDate ?? now())->format('d M Y'),
                        'remarks'        => $Header->Remarks ?? null,
                        '_attach_files'  => [],
                        'items'          => collect($items)->map(fn ($i) => [
                            'product'         => $i->Product,
                            'product_chinese' => $i->ProductChinese,
                            'qty'             => $i->Qty,
                            'qty_po'          => $i->QtyPO,
                            'uom'             => $i->UnitSW,
                            'currency'        => $i->CurrencySW,
                            'price'           => $i->Price,
                            'discount'        => $i->Discount,
                            'total_price'     => $i->Total,
                            'note'            => $i->Note,
                            'link_id'         => $i->LinkID,
                            'link_ord'        => $i->LinkOrd,
                            'ImageSupplier'   => $i->ImageSupplier,
                        ])->toArray(),
                        'charges'        => collect($charges)->map(fn ($c) => [
                            'description' => $c->Description,
                            'amount'      => $c->Amount,
                            'note'        => $c->Note,
                        ])->toArray(),
                    ];

                    $subject = 'Invoice ' . $Header->SW . ' — '
                        . $Header->Supplier . ' — '
                        . \Carbon\Carbon::parse($Header->TransDate)->format('d M Y');

                    try {
                        foreach ($emailList as $email) {
                            Mail::to($email)->send(
                                new GeneralMail($data, $subject, 'Buying.PurchaseInvoice.mail')
                            );
                        }
                        $msg .= ' Email sent to: ' . implode(', ', $emailList) . '.';
                    } catch (\Exception $e) {
                        \Log::warning('Invoice email failed', [
                            'invoice' => $Header->SW,
                            'emails'  => $emailList,
                            'error'   => $e->getMessage(),
                        ]);
                        $msg .= ' Warning: Failed to send email. — ' . $e->getMessage();
                    }
                } else {
                    $msg .= ' Invalid email address, skipped.';
                }
            }

            // return response()->json($this->SetReturn(true, $msg, null, null));
            return response()->json(
                $this->SetReturn(true, $msg, [
                    'sjCreated' => $sjCreated,
                    'sjId'      => $sjCreated ? ($idSJ ?? null) : null,
                ], null)
            );

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Invoice submit error', [
                'id_inv' => $idInv,
                'error'  => $e->getMessage(),
                'trace'  => $e->getTraceAsString(),
            ]);
            return response()->json(
                $this->SetReturn(false, 'An error occurred: ' . $e->getMessage(), null, $e->getMessage()), 500
            );
        }
    }

    // ── Print ─────────────────────────────────────────────────────
    public function print(Request $request){
        $id_inv = $request->id_inv;

        $Header = DB::selectOne("
            SELECT
                PI.ID,
                PI.TransDate,
                PI.DueDate,
                PI.SW                                       code_inv,
                UC.SW                                       Currency,
                PI.ExchangeRate,
                PI.Supplier,
                PT.DescriptionEN                            PaymentTerm,
                PI.Remarks,
                PI.Status,
                PI.UserName,
                PI.SubTotal,
                PI.DiscountAmount,
                PI.ChargesTotal,
                PI.GrandTotal
            FROM purchaseinvoice PI
            LEFT JOIN paymenttermm PT ON PI.PaymentTerm = PT.ID
            LEFT JOIN unit UC        ON PI.Currency     = UC.ID
            WHERE PI.ID = ?
        ", [$id_inv]);

        if (!$Header) {
            abort(404);
        }

        // $items = DB::select("
        //     SELECT
        //         PII.Ordinal,
        //         PII.Product,
        //         PII.ProductChinese,
        //         PII.Qty,
        //         PII.QtyPO,
        //         PII.Price,
        //         PII.Discount,
        //         PII.Total,
        //         PII.Note,
        //         UC.SW CurrencySW,
        //         UU.SW UnitSW,
        //         PII.LinkID,
        //         PII.LinkOrd
        //     FROM purchaseinvoiceitem PII
        //     JOIN unit UC ON PII.Currency = UC.ID
        //     JOIN unit UU ON PII.Unit     = UU.ID
        //     WHERE PII.IDM = ?
        //     ORDER BY PII.Ordinal
        // ", [$id_inv]);

        $items = DB::select("
            SELECT
                PII.Ordinal,
                PII.Product,
                PII.ProductChinese,
                PII.Qty,
                PII.QtyPO,
                PII.Price,
                PII.Discount,
                PII.Total,
                PII.Note,
                UC.SW CurrencySW,
                UU.SW UnitSW,
                PO.SW RefPO,
                POI.LinkID IDQuot,
                POI.LinkOrd OrdQuot
            FROM purchaseinvoiceitem PII
            LEFT JOIN purchaseorderitem POI ON PII.LinkID = POI.IDM AND PII.LinkOrd = POI.Ordinal
            LEFT JOIN purchaseorder PO ON POI.IDM = PO.ID
            JOIN unit UC ON PII.Currency = UC.ID
            JOIN unit UU ON PII.Unit     = UU.ID
            WHERE PII.IDM = ?
            ORDER BY PII.Ordinal
        ", [$id_inv]);

        foreach ($items as $key => $value) {
            $idQUot = $value->IDQuot;
            $OrdQuot = $value->OrdQuot;

            if ($idQUot && $OrdQuot) {
                $gambarSupp = DB::selectOne("
                SELECT
                    SOD.Photo PhotoSupplier 
                FROM
                    quotationitem QI
                    LEFT JOIN requestquotationitem RFQI ON QI.LinkID = RFQI.IDM 
                    AND QI.LinkOrd = RFQI.Ordinal
                    LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID 
                    AND RFQI.LinkOrd = SOD.LinkOrd 
                    AND RFQI.LinkDetail = SOD.Ordinal
                    LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM 
                    AND SOD.LinkOrd = SOI.Ordinal
                    LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM 
                    AND SOI.LinkOrd = PII.Ordinal 
                WHERE
                    QI.IDM = ?
                    AND QI.Ordinal = ?
                ",[$idQUot,$OrdQuot]);

                if ($gambarSupp) {
                    $items[$key]->ImageSupplier = $gambarSupp->PhotoSupplier;
                }else{
                    $items[$key]->ImageSupplier = null;
                }
            }else{
                $items[$key]->ImageSupplier = null;
            }
        }

        $charges = DB::select("
            SELECT Ordinal, Description, Amount, Note
            FROM purchaseinvoicecharge
            WHERE IDM = ?
            ORDER BY Ordinal
        ", [$id_inv]);

        return view('Buying.PurchaseInvoice.print', compact('Header', 'items', 'charges'));
    }


    // ── Surat Jalan / Delivery Note Print ────────────────────────
    public function suratjalanmatrix(Request $request){
        $id_inv = $request->id_inv;

        $Header = DB::selectOne("
            SELECT
                PI.ID,
                DATE_FORMAT(PI.TransDate, '%Y-%m-%d')       TransDate,
                DATE_FORMAT(PI.DueDate,   '%Y-%m-%d')       DueDate,
                PI.SW                                       code_inv,
                CONCAT('SJ','-',DATE_FORMAT( CURDATE(), '%Y' ),'/',LPad( MONTH ( CURDATE()), 2, '0' ),'/',LPad( SWOrdinal, 3, '0' )) code_cn,
                UC.SW                                       Currency,
                PI.ExchangeRate,
                PI.Supplier,
                PT.DescriptionEN                            PaymentTerm,
                PI.Remarks,
                PI.Status,
                PI.UserName,
                IFNULL(PI.SubTotal, 0)                      SubTotal,
                IFNULL(PI.DiscountAmount, 0)                DiscountAmount,
                IFNULL(PI.ChargesTotal, 0)                  ChargesTotal,
                IFNULL(PI.GrandTotal, 0)                    GrandTotal
            FROM purchaseinvoice PI
            LEFT JOIN paymenttermm PT ON PI.PaymentTerm = PT.ID
            LEFT JOIN unit UC        ON PI.Currency     = UC.ID
            WHERE PI.ID = ?
        ", [$id_inv]);

        if (!$Header) {
            abort(404);
        }

        $items = DB::select("
            SELECT
                PII.Ordinal,
                PII.Product,
                PII.ProductChinese,
                PII.Qty,
                IFNULL(PII.QtyPO, PII.Qty)                  QtyPO,
                PII.Price,
                PII.Discount,
                PII.Total,
                PII.Note,
                PII.LinkID,
                PII.LinkOrd,
                UC.SW                                       CurrencySW,
                UU.SW                                       UnitSW
            FROM purchaseinvoiceitem PII
            JOIN unit UC ON PII.Currency = UC.ID
            JOIN unit UU ON PII.Unit     = UU.ID
            WHERE PII.IDM = ?
            ORDER BY PII.Ordinal
        ", [$id_inv]);

        $charges = DB::select("
            SELECT Ordinal, Description, Amount, Note
            FROM purchaseinvoicecharge
            WHERE IDM = ?
            ORDER BY Ordinal
        ", [$id_inv]);

        return view('Buying.PurchaseInvoice.suratjalanmatrix', compact('Header', 'items', 'charges'));
    }

    public function suratjalan(Request $request){
        $id_inv = $request->id_inv;

        $Header = DB::selectOne("
            SELECT
                PI.ID,
                DATE_FORMAT(PI.TransDate, '%Y-%m-%d')       TransDate,
                DATE_FORMAT(PI.DueDate,   '%Y-%m-%d')       DueDate,
                PI.SW                                       InvoiceRef,
                CONCAT('SJ','-',DATE_FORMAT( CURDATE(), '%Y' ),'/',LPad( MONTH ( CURDATE()), 2, '0' ),'/',LPad( SWOrdinal, 3, '0' )) code_cn,
                UC.SW                                       Currency,
                PI.ExchangeRate,
                PI.Supplier,
                PT.DescriptionEN                            PaymentTerm,
                PI.Remarks,
                PI.Status,
                PI.UserName,
                IFNULL(PI.SubTotal, 0)                      SubTotal,
                IFNULL(PI.DiscountAmount, 0)                DiscountAmount,
                IFNULL(PI.ChargesTotal, 0)                  ChargesTotal,
                IFNULL(PI.GrandTotal, 0)                    GrandTotal
            FROM purchaseinvoice PI
            LEFT JOIN paymenttermm PT ON PI.PaymentTerm = PT.ID
            LEFT JOIN unit UC        ON PI.Currency     = UC.ID
            WHERE PI.ID = ?
        ", [$id_inv]);

        if (!$Header) {
            abort(404);
        }

        $items = DB::select("
            SELECT
                PII.Ordinal,
                PII.Product,
                PII.ProductChinese,
                PII.Qty,
                IFNULL(PII.QtyPO, PII.Qty)                  QtyPO,
                PII.Price,
                PII.Discount,
                PII.Total,
                PII.Note,
                PII.LinkID,
                PII.LinkOrd,
                UC.SW                                       CurrencySW,
                UU.SW                                       UnitSW
            FROM purchaseinvoiceitem PII
            JOIN unit UC ON PII.Currency = UC.ID
            JOIN unit UU ON PII.Unit     = UU.ID
            WHERE PII.IDM = ?
            ORDER BY PII.Ordinal
        ", [$id_inv]);

        $charges = DB::select("
            SELECT Ordinal, Description, Amount, Note
            FROM purchaseinvoicecharge
            WHERE IDM = ?
            ORDER BY Ordinal
        ", [$id_inv]);

        return view('Buying.PurchaseInvoice.suratjalan', compact('Header', 'items', 'charges'));
    }
}