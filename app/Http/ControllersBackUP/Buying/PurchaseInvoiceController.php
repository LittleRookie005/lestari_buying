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
        $level    = strtolower(session('LevelUser') ?? '');
        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly($level, 'INV');
        // View-only role tidak boleh melihat list; hanya buka 1 record dari dashboard
        if ($viewOnly && !request()->has('open')) {
            return redirect('/');
        }

        $dataINV = DB::select("
            SELECT
                PI.ID,
                PI.SW                                           CodePI,
                IFNULL(PI.Supplier, '-')                        Supplier,
                DATE_FORMAT(PI.TransDate, '%d %M %Y')           TransDate,
                DATE_FORMAT(PI.DueDate, '%d %M %Y')             DueDate,
                COUNT(PII.Ordinal)                              TotalItem,
                IFNULL(PI.GrandTotal, 0)                        GrandTotal,
                IFNULL(PI.Type, '')                             Type,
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

        return view('Buying.PurchaseInvoice.index', compact('dataINV', 'viewOnly'));
    }

    // ── Create: form Invoice kosong ───────────────────────────────
    public function create(){
        $listuom         = DB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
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
            'DiscountGlobal'=> 0,
            'ChargesTotal'  => 0,
            'GrandTotal'    => 0,
            'Type'          => '',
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
            $this->SetReturn(true, __('messages.success'), ['html' => $returnHTML], null)
        );
    }

    // ── Show: load Invoice yang sudah ada ─────────────────────────
    public function show(Request $request){
        $id_inv = $request->id_inv;

        $listuom         = DB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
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
                IFNULL(PI.DiscountGlobal, 0)                DiscountGlobal,
                IFNULL(PI.ChargesTotal, 0)                  ChargesTotal,
                IFNULL(PI.GrandTotal, 0)                    GrandTotal,
                IFNULL(PI.Type, '')                         Type,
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
            return response()->json($this->SetReturn(false, __('messages.invoice_not_found'), null, null), 404);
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

        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly(strtolower(session('LevelUser') ?? ''), 'INV');

        $returnHTML = view('Buying.PurchaseInvoice.show', compact(
            'Header', 'items', 'charges', 'listuom', 'listcurrency',
            'countItems', 'mode', 'listpaymentterm', 'viewOnly'
        ))->render();

        return response()->json(
            $this->SetReturn(true, __('messages.success'), ['html' => $returnHTML], null)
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
                PO.Type                                             Type,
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

        return response()->json($this->SetReturn(true, __('messages.success'), ['items' => $result], null));
    }

    // ── Save: simpan / update draft Invoice ───────────────────────
    public function store(Request $request){
        $payload = $request->json()->all();
        $idInv   = $payload['id_inv'] ?? null;

        if (empty($payload['items'])) {
            return response()->json(
                $this->SetReturn(false, __('messages.please_select_item'), null, null), 422
            );
        }

        $required = [
            'trans_date'    => __('labels.invoice_date'),
            'currency'      => __('labels.currency'),
            // 'exchangerate'  => __('labels.exchange_rate'),
            'supplier'      => __('labels.supplier'),
            'payment_terms' => __('labels.payment_terms'),
        ];

        $errors = [];
        foreach ($required as $field => $label) {
            if (empty($payload[$field])) {
                $errors[] = $label;
            }
        }
        if (!empty($errors)) {
            $message = __('messages.fields_required') . ' ' . implode(', ', $errors);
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
            $typeSet  = [];   // Type PO (Y/N) dari item-item — untuk cegah campur & turunkan Type INV

            foreach ($payload['items'] as $item) {
                $linkId  = (int) $item['link_id'];
                $linkOrd = (int) $item['link_ord'];
                if (!$linkId) continue;

                // Type INV diturunkan dari PO sumber (link_id = purchaseorder.ID)
                $poType = DB::table('purchaseorder')->where('ID', $linkId)->value('Type');
                if ($poType !== null && $poType !== '') {
                    $typeSet[$poType] = true;
                }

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

            // ── Cegah campur Internal & Eksternal dalam 1 INV ──
            if (count($typeSet) > 1) {
                DB::rollBack();
                return response()->json(
                    $this->SetReturn(false, __('messages.inv_cannot_mix_type'), null, null), 422
                );
            }
            // Type INV diturunkan dari PO (Y=Internal / N=Eksternal); null jika PO lama tanpa Type.
            $invType = count($typeSet) === 1 ? array_key_first($typeSet) : null;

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

            // $grandTotal = max($subTotal - $discountAmount + $chargesTotal, 0);
            $discountGlobal = (float) ($payload['discount_global'] ?? 0);
            $netTotal   = $subTotal - $discountAmount;
            $grandTotal = max($netTotal - $discountGlobal + $chargesTotal, 0);

            if ($idInv) {
                // ── UPDATE ──
                $existing = DB::table('purchaseinvoice')->where('ID', $idInv)->first();
                if (!$existing) {
                    DB::rollBack();
                    return response()->json(
                        $this->SetReturn(false, __('messages.invoice_not_found'), null, null), 404
                    );
                }
                if ($existing->Status === 'Sent') {
                    DB::rollBack();
                    return response()->json(
                        $this->SetReturn(false, __('messages.invoice_cannot_modify'), null, null), 422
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
                    'Type'           => $invType,
                    'SubTotal'       => $subTotal,
                    'DiscountAmount' => $discountAmount,
                    'DiscountGlobal' => $discountGlobal,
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
                    'Type'           => $invType,
                    'SWOrdinal'      => $SWOrdinal,
                    'SubTotal'       => $subTotal,
                    'DiscountAmount' => $discountAmount,
                    'DiscountGlobal' => $discountGlobal,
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
            $msg = $existing ? __('messages.invoice_updated') : __('messages.invoice_draft_saved');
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
                $this->SetReturn(false, __('messages.id_invoice_not_found'), null, null), 422
            );
        }

        DB::beginTransaction();
        try {
            $inv = DB::table('purchaseinvoice')->where('ID', $idInv)->first();
            if (!$inv) {
                DB::rollBack();
                return response()->json(
                    $this->SetReturn(false, __('messages.invoice_not_found'), null, null), 404
                );
            }
            if ($inv->Status === 'Sent') {
                DB::rollBack();
                return response()->json(
                    $this->SetReturn(false, __('messages.invoice_already_submitted'), null, null), 422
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
                    IFNULL(PI.DiscountGlobal, 0)                DiscountGlobal,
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

            // Cegah Surat Jalan ganda: jika invoice ini sudah punya SJ, jangan generate lagi
            $alreadyHasSJ = DB::table('surat_jalan_item')->where('LinkID', $idInv)->exists();

            $sjCreated = false;
            if ($autoSJ && !$alreadyHasSJ) {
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

            // ── Kirim email + catat log + assignment (logika SAMA dengan assignmentAdd) ──
            $username = session('UserEntry');
            $now      = date('Y-m-d H:i:s');

            $msg = __('messages.invoice_processed');
            if ($sjCreated) {
                $msg .= __('messages.dn_pl_created');
            }

            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    $hdr = $this->getInvHeader($idInv);
                    [$sentOk, $failed] = $this->sendInvEmailsAndLog($hdr, $emailList, $username, $now);
                    if (!empty($sentOk)) $msg .= ' ' . __('messages.email_sent_to') . ': ' . implode(', ', $sentOk) . '.';
                    if (!empty($failed)) $msg .= ' ' . __('messages.failed_send_email_msg') . implode(', ', $failed) . '.';

                    foreach ($emailList as $email) {
                        DB::table('document_assignments')->updateOrInsert(
                            ['Module' => 'INV', 'DocID' => $idInv, 'AssignedEmail' => $email],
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
                $this->SetReturn(false, __('messages.an_error_occurred') . ' ' . $e->getMessage(), null, $e->getMessage()), 500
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
                IFNULL(PI.DiscountGlobal, 0)                DiscountGlobal,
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

    // ══════════════════════════════════════════════════════════
    //  ASSIGN TO / EMAIL ACTIVITY  (konsep sama dengan Purchase Order)
    // ══════════════════════════════════════════════════════════

    public function activity(Request $request){
        $key = $request->id_inv ?? $request->id;
        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $docId = $this->resolveDocId($key);
        if (!$docId) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $emails = DB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='INV' AND DocID=? ORDER BY ID DESC", [$docId]);
        $assignments = DB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='INV' AND DocID=? ORDER BY ID DESC", [$docId]);

        return response()->json($this->SetReturn(true, 'OK', ['emails' => $emails, 'assignments' => $assignments], null), 200);
    }

    // Tambah assignee (email) + selalu kirim email. Anti-dobel: email yang sudah Open dilewati.
    public function assignmentAdd(Request $request){
        $key      = $request->id_inv ?? $request->id;
        $emailRaw = $request->emails ?? $request->email_tujuan ?? '';

        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $getHeader = $this->getInvHeader($key);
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
        $existingOpen = DB::select("SELECT LOWER(AssignedEmail) AS e FROM document_assignments WHERE Module='INV' AND DocID=? AND Status='Open'", [$getHeader->ID]);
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
            $assignments = DB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='INV' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = DB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='INV' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            return response()->json($this->SetReturn(false, __('messages.email_already_assigned') . ' (' . implode(', ', $skipped) . ')', [
                'assignments' => $assignments, 'emails' => $emails, 'skipped' => $skipped,
            ], null), 409);
        }

        $username = session('UserEntry');
        $now      = date('Y-m-d H:i:s');

        DB::beginTransaction();
        try {
            foreach ($newEmails as $email) {
                DB::table('document_assignments')->updateOrInsert(
                    ['Module' => 'INV', 'DocID' => $getHeader->ID, 'AssignedEmail' => $email],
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

            [$sentOk, $failed, $errors] = $this->sendInvEmailsAndLog($getHeader, $newEmails, $username, $now);

            DB::commit();

            $assignments = DB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='INV' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = DB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='INV' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);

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
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, [["error" => $e->getMessage()]]), 500);
        }
    }

    // Resolusi ID/SW -> ID numerik purchaseinvoice
    private function resolveDocId($key){
        if (is_numeric($key)) {
            $h2 = DB::selectOne("SELECT ID FROM purchaseinvoice WHERE ID = ? LIMIT 1", [$key]);
            if ($h2) return $h2->ID;
        }
        $hdr = DB::selectOne("SELECT ID FROM purchaseinvoice WHERE SW = ? LIMIT 1", [$key]);
        if ($hdr) return $hdr->ID;
        return null;
    }

    // Header Invoice (untuk email) berdasarkan ID atau SW
    private function getInvHeader($key){
        $h = DB::select("
            SELECT
                PI.ID,
                DATE_FORMAT(PI.TransDate, '%Y-%m-%d')       TransDate,
                DATE_FORMAT(PI.DueDate,   '%Y-%m-%d')       DueDate,
                PI.SW,
                PI.Supplier,
                PT.DescriptionEN                            PaymentTerm,
                PI.Remarks,
                PI.Status,
                PI.Active,
                IFNULL(PI.SubTotal, 0)                      SubTotal,
                IFNULL(PI.DiscountAmount, 0)                DiscountAmount,
                IFNULL(PI.DiscountGlobal, 0)                DiscountGlobal,
                IFNULL(PI.ChargesTotal, 0)                  ChargesTotal,
                IFNULL(PI.GrandTotal, 0)                    GrandTotal,
                PI.UserName,
                PI.EntryDate,
                UC.SW                                       Currency,
                PI.ExchangeRate,
                PI.SW AS Code
            FROM purchaseinvoice PI
            LEFT JOIN paymenttermm PT ON PI.PaymentTerm = PT.ID
            LEFT JOIN unit UC        ON PI.Currency     = UC.ID
            WHERE PI.ID = ? OR PI.SW = ?
            LIMIT 1
        ", [is_numeric($key) ? (int)$key : 0, $key]);
        return $h ? $h[0] : null;
    }

    // Kirim email Invoice + catat ke email_logs (dipakai submit & assignmentAdd)
    private function sendInvEmailsAndLog($getHeader, array $emailList, $username, $now){
        [$mailData, $subject] = $this->buildInvMailData($getHeader);
        $sent = []; $failed = []; $errors = [];
        foreach ($emailList as $email) {
            $status = 'Sent'; $error = null;
            try {
                Mail::to($email)->send(new GeneralMail($mailData, $subject, 'Buying.PurchaseInvoice.mail'));
                $sent[] = $email;
            } catch (\Exception $e) {
                $status = 'Failed'; $error = $e->getMessage();
                $failed[] = $email;
                $errors[] = $email . ': ' . $e->getMessage();
            }
            DB::table('email_logs')->insert([
                'Module'     => 'INV',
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

    // Bangun payload email Invoice (dipakai bersama submit & assignmentAdd)
    private function buildInvMailData($getHeader){
        $items = DB::select("
            SELECT
                PII.Ordinal, PII.Product, PII.ProductChinese, PII.Qty, PII.QtyPO,
                PII.Price, PII.Discount, PII.Total, PII.Note, PII.LinkID, PII.LinkOrd,
                UC.SW CurrencySW, UU.SW UnitSW,
                POI.LinkID IDQuot, POI.LinkOrd OrdQuot
            FROM purchaseinvoiceitem PII
            LEFT JOIN purchaseorderitem POI ON PII.LinkID = POI.IDM AND PII.LinkOrd = POI.Ordinal
            JOIN unit UC ON PII.Currency = UC.ID
            JOIN unit UU ON PII.Unit     = UU.ID
            WHERE PII.IDM = ?
            ORDER BY PII.Ordinal
        ", [$getHeader->ID]);

        foreach ($items as $key => $value) {
            $items[$key]->ImageSupplier = null;
            if ($value->IDQuot && $value->OrdQuot) {
                $gambarSupp = DB::selectOne("
                    SELECT SOD.Photo PhotoSupplier
                    FROM quotationitem QI
                        LEFT JOIN requestquotationitem RFQI ON QI.LinkID = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                        LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                        LEFT JOIN supplierofferitem SOI ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                        LEFT JOIN purchaseinquiryitem PII ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
                    WHERE QI.IDM = ? AND QI.Ordinal = ?
                ", [$value->IDQuot, $value->OrdQuot]);
                if ($gambarSupp) $items[$key]->ImageSupplier = $gambarSupp->PhotoSupplier;
            }
        }

        $charges = DB::select("
            SELECT Ordinal, Description, Amount, Note
            FROM purchaseinvoicecharge
            WHERE IDM = ?
            ORDER BY Ordinal
        ", [$getHeader->ID]);

        $data = [
            'code_inv'        => $getHeader->SW,
            'inv_date'        => $getHeader->TransDate,
            'due_date'        => $getHeader->DueDate,
            'supplier'        => $getHeader->Supplier,
            'currency'        => $getHeader->Currency,
            'exchange_rate'   => $getHeader->ExchangeRate,
            'payment_terms'   => $getHeader->PaymentTerm,
            'sub_total'       => $getHeader->SubTotal,
            'discount'        => $getHeader->DiscountAmount,
            'discount_global' => $getHeader->DiscountGlobal ?? 0,
            'charges_total'   => $getHeader->ChargesTotal,
            'grand_total'     => $getHeader->GrandTotal,
            'status'          => 'Sent',
            'entry_by'        => $getHeader->UserName,
            'entry_date'      => \Carbon\Carbon::parse($getHeader->EntryDate ?? now())->format('d M Y'),
            'remarks'         => $getHeader->Remarks ?? null,
            '_attach_files'   => [],
            'items'           => collect($items)->map(fn ($i) => [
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
            'charges'         => collect($charges)->map(fn ($c) => [
                'description' => $c->Description,
                'amount'      => $c->Amount,
                'note'        => $c->Note,
            ])->toArray(),
        ];

        $subject = 'Invoice ' . $getHeader->SW . ' — '
            . $getHeader->Supplier . ' — '
            . \Carbon\Carbon::parse($getHeader->TransDate)->format('d M Y');
        return [$data, $subject];
    }
}