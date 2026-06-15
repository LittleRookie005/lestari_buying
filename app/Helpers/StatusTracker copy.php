<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

/**
 * StatusTracker — Update status & last_step di semua tabel procurement
 * 
 * Tabel & relasi berdasarkan database erp:
 *   purchaseinquiry (PI) → supplieroffer (SO) → rpifinal (PIF) → requestquotation (RFQ) → quotation (QTN)
 *   quotation → purchaseorder (PO) → purchaseinvoice (INV) → surat_jalan (SJ) → Confirm
 * 
 * FK chain:
 *   SO.RefNo         = PI.SW
 *   PIF→SO           = rpifinalitem.LinkID = supplieroffer.ID
 *   RFQ.RefNo        = rpifinal.ID
 *   QTN.LinkID       = requestquotation.ID
 *   PO items.LinkID  = quotation.ID
 *   INV items.LinkID = purchaseorder.ID
 *   SJ items.RefPO_ID = purchaseorder.ID
 * 
 * Cara pakai:
 *   StatusTracker::onSave('SO', $soId);
 *   StatusTracker::onSubmit('PO', $poId);
 *   StatusTracker::onConfirmSJ($sjId, 'Received');
 */
class StatusTracker
{
    // ─── Tabel mapping ───
    private static $tables = [
        'PI'  => 'purchaseinquiry',
        'SO'  => 'supplieroffer',
        'PIF' => 'rpifinal',
        'RFQ' => 'requestquotation',
        'QTN' => 'quotation',
        'PO'  => 'purchaseorder',
        'INV' => 'purchaseinvoice',
        'SJ'  => 'surat_jalan',
    ];

    // ─── Status saat save & submit ───
    private static $statusMap = [
        'PI'  => ['save' => 'Draft',  'submit' => 'Submitted'],
        'SO'  => ['save' => 'Draft',  'submit' => 'Submitted'],
        'PIF' => ['save' => 'Draft',  'submit' => 'Submitted'],
        'RFQ' => ['save' => 'Draft',  'submit' => 'Submitted'],
        'QTN' => ['save' => 'Draft',  'submit' => 'Submitted'],
        'PO'  => ['save' => 'Draft',  'submit' => 'Sent'],
        'INV' => ['save' => 'Draft',  'submit' => 'Sent'],
        'SJ'  => ['save' => 'Draft',  'submit' => 'Submitted'],
    ];

    // ─── Status parent saat child di-save ───
    private static $parentOnSave = [
        'SO'  => ['PI' => 'On Process'],
        'PIF' => ['SO' => 'Closed'],
        'RFQ' => ['PIF' => 'Closed'],
        'QTN' => ['RFQ' => 'Replied'],
    ];

    // ─── Status parent saat child di-submit ───
    private static $parentOnSubmit = [
        'SO'  => ['PI' => 'Offered'],
        'PIF' => ['PI' => 'Closed'],
        'QTN' => ['RFQ' => 'Replied', 'PIF' => 'Closed'],
    ];

    // ═══════════════════════════════════════════════════════════
    //  PUBLIC — dipanggil dari controller
    // ═══════════════════════════════════════════════════════════

    public static function onSave($module, $id)
    {
        $module = strtoupper($module);
        self::setStatus($module, $id, 'save');
        self::updateParentStatus($module, $id, 'save');
        self::cascadeLastStep($module, $id);
    }

    public static function onSubmit($module, $id)
    {
        $module = strtoupper($module);
        self::setStatus($module, $id, 'submit');
        self::updateParentStatus($module, $id, 'submit');
        self::cascadeLastStep($module, $id);

        if ($module === 'PO')  self::recalcQTNstatus($id);
        if ($module === 'INV') self::recalcPOinvoice($id);
        if ($module === 'SJ')  self::recalcDelivery($id);
    }

    public static function onConfirmSJ($sjId, $result = 'Received')
    {
        DB::table('surat_jalan')->where('ID', $sjId)
            ->update(['Status' => $result, 'last_step' => 'DONE']);

        self::recalcDelivery($sjId);
        self::recalcCompletion($sjId);
        self::cascadeLastStepFromSJ($sjId, 'DONE');
    }

    // ═══════════════════════════════════════════════════════════
    //  TIMELINE — untuk modal detail
    // ═══════════════════════════════════════════════════════════

    public static function getTimeline($module, $id)
    {
        $module = strtoupper($module);
        $piId = self::resolveToPI($module, $id);
        if (!$piId) return [];

        $tl = [];

        // 1. PI
        $pi = DB::table('purchaseinquiry')->where('ID', $piId)->first();
        if ($pi) $tl[] = self::tlItem('PI', 'Purchase Information', $pi);

        // 2. SO
        $so = DB::table('supplieroffer')->where('RefNo', $pi->SW ?? 0)->first();
        $tl[] = self::tlItem('SO', 'Purchase Information (Supplier)', $so);

        // 3. PIF
        $pif = null;
        if ($so) {
            $pifId = DB::table('rpifinalitem')->where('LinkID', $so->ID)->value('IDM');
            if ($pifId) $pif = DB::table('rpifinal')->where('ID', $pifId)->first();
        }
        $tl[] = self::tlItem('PIF', 'RPI Final', $pif);

        // 4. RFQ
        $rfq = $pif ? DB::table('requestquotation')->where('RefNo', $pif->ID)->first() : null;
        $tl[] = self::tlItem('RFQ', 'Request for Quotation', $rfq);

        // 5. QTN
        $qtn = $rfq ? DB::table('quotation')->where('LinkID', $rfq->ID)->first() : null;
        $tl[] = self::tlItem('QTN', 'Quotation', $qtn);

        // 6. PO, INV, SJ (many-to-many dari QTN)
        if ($qtn) {
            $poIds = DB::table('purchaseorderitem')
                ->where('LinkID', $qtn->ID)->pluck('IDM')->unique();
            $pos = DB::table('purchaseorder')->whereIn('ID', $poIds)->get();

            if ($pos->count() > 0) {
                foreach ($pos as $po) {
                    $tl[] = self::tlItem('PO', 'Purchase Order', $po);

                    $invIds = DB::table('purchaseinvoiceitem')
                        ->where('LinkID', $po->ID)->pluck('IDM')->unique();
                    $invs = DB::table('purchaseinvoice')->whereIn('ID', $invIds)->get();
                    foreach ($invs as $inv) $tl[] = self::tlItem('INV', 'Purchase Invoice', $inv);
                    if ($invs->isEmpty()) $tl[] = self::tlItem('INV', 'Purchase Invoice', null);

                    $sjIds = DB::table('surat_jalan_item')
                        ->where('RefPO_ID', $po->ID)->pluck('IDM')->unique();
                    $sjs = DB::table('surat_jalan')->whereIn('ID', $sjIds)->get();
                    foreach ($sjs as $sj) $tl[] = self::tlItem('SJ', 'Surat Jalan', $sj);
                    if ($sjs->isEmpty()) $tl[] = self::tlItem('SJ', 'Surat Jalan', null);
                }
            } else {
                $tl[] = self::tlItem('PO', 'Purchase Order', null);
                $tl[] = self::tlItem('INV', 'Purchase Invoice', null);
                $tl[] = self::tlItem('SJ', 'Surat Jalan', null);
            }
        } else {
            $tl[] = self::tlItem('PO', 'Purchase Order', null);
            $tl[] = self::tlItem('INV', 'Purchase Invoice', null);
            $tl[] = self::tlItem('SJ', 'Surat Jalan', null);
        }

        return $tl;
    }

    // ═══════════════════════════════════════════════════════════
    //  RESOLVE — naik dari modul manapun ke parent
    // ═══════════════════════════════════════════════════════════

    // private static function resolveToPI($module, $id){
    //     if ($module === 'PI') return $id;

    //     if ($module === 'SO') {
    //         $refNo = DB::table('supplieroffer')->where('ID', $id)->value('RefNo');
    //         return $refNo ? DB::table('purchaseinquiry')->where('SW', $refNo)->value('ID') : null;
    //     }

    //     if ($module === 'PIF') {
    //         $soId = self::pifToSO($id);
    //         return $soId ? self::resolveToPI('SO', $soId) : null;
    //     }

    //     if ($module === 'RFQ') {
    //         $pifId = DB::table('requestquotation')->where('ID', $id)->value('RefNo');
    //         return $pifId ? self::resolveToPI('PIF', $pifId) : null;
    //     }

    //     if ($module === 'QTN') {
    //         $rfqId = DB::table('quotation')->where('ID', $id)->value('LinkID');
    //         return $rfqId ? self::resolveToPI('RFQ', $rfqId) : null;
    //     }

    //     $qtnIds = self::resolveToQTN($module, $id);
    //     return count($qtnIds) > 0 ? self::resolveToPI('QTN', $qtnIds[0]) : null;
    // }

    private static function resolveToPI($module, $id)
    {
        if ($module === 'PI') return $id;

        // SO, PIF, RFQ, QTN — semuanya punya RefNo = PI.SW
        $swColumns = [
            'SO'  => ['table' => 'supplieroffer',    'col' => 'RefNo'],
            'PIF' => ['table' => 'rpifinal',         'col' => 'RefNo'],
            'RFQ' => ['table' => 'requestquotation', 'col' => 'RefNo'],
            'QTN' => ['table' => 'quotation',        'col' => 'RefNo'],
        ];

        if (isset($swColumns[$module])) {
            $sw = DB::table($swColumns[$module]['table'])
                ->where('ID', $id)
                ->value($swColumns[$module]['col']);
            return $sw ? DB::table('purchaseinquiry')->where('SW', $sw)->value('ID') : null;
        }

        // PO/INV/SJ — naik dulu ke QTN
        $qtnIds = self::resolveToQTN($module, $id);
        return count($qtnIds) > 0 ? self::resolveToPI('QTN', $qtnIds[0]) : null;
    }    

    private static function pifToSO($pifId)
    {
        // return DB::table('rpifinalitem')
        //     ->where('IDM', $pifId)
        //     ->whereNotNull('LinkID')
        //     ->value('LinkID');
        $refNo = DB::table('rpifinal')->where('ID', $pifId)->value('RefNo'); // = PI.SW = SO.RefNo
        return $refNo ? DB::table('supplieroffer')->where('RefNo', $refNo)->value('ID') : null;        
    }

    private static function resolveToQTN($module, $id)
    {
        if ($module === 'PO') {
            return DB::table('purchaseorderitem')
                ->where('IDM', $id)->whereNotNull('LinkID')
                ->pluck('LinkID')->unique()->toArray();
        }

        if ($module === 'INV') {
            $poIds = DB::table('purchaseinvoiceitem')
                ->where('IDM', $id)->whereNotNull('LinkID')
                ->pluck('LinkID')->unique();
            return DB::table('purchaseorderitem')
                ->whereIn('IDM', $poIds)->whereNotNull('LinkID')
                ->pluck('LinkID')->unique()->toArray();
        }

        if ($module === 'SJ') {
            $poIds = DB::table('surat_jalan_item')
                ->where('IDM', $id)->whereNotNull('RefPO_ID')
                ->pluck('RefPO_ID')->unique();
            return DB::table('purchaseorderitem')
                ->whereIn('IDM', $poIds)->whereNotNull('LinkID')
                ->pluck('LinkID')->unique()->toArray();
        }

        return [];
    }

    // ═══════════════════════════════════════════════════════════
    //  CASCADE — update last_step ke semua ancestor
    // ═══════════════════════════════════════════════════════════

    private static function cascadeLastStep($module, $id)
    {
        $step = $module;

        if ($module === 'SO') {
            $piId = self::resolveToPI('SO', $id);
            if ($piId) self::setField('PI', $piId, 'last_step', $step);
        }

        if ($module === 'PIF') {
            $soId = self::pifToSO($id);
            if ($soId) { self::setField('SO', $soId, 'last_step', $step); self::cascadeUp('SO', $soId, $step); }
        }

        // if ($module === 'RFQ') {
        //     $pifId = DB::table('requestquotation')->where('ID', $id)->value('RefNo');
        //     if ($pifId) { self::setField('PIF', $pifId, 'last_step', $step); self::cascadeUp('PIF', $pifId, $step); }
        // }

        if ($module === 'RFQ') {
            $sw    = DB::table('requestquotation')->where('ID', $id)->value('RefNo'); // PI.SW
            $pifId = DB::table('rpifinal')->where('RefNo', $sw)->value('ID');         // cari PIF via SW
            if ($pifId) { 
                self::setField('PIF', $pifId, 'last_step', $step); 
                self::cascadeUp('PIF', $pifId, $step); 
            }
        }        

        if ($module === 'QTN') {
            $rfqId = DB::table('quotation')->where('ID', $id)->value('LinkID');
            if ($rfqId) { self::setField('RFQ', $rfqId, 'last_step', $step); self::cascadeUp('RFQ', $rfqId, $step); }
        }

        if (in_array($module, ['PO', 'INV', 'SJ'])) {
            $qtnIds = self::resolveToQTN($module, $id);
            foreach ($qtnIds as $qtnId) {
                self::setField('QTN', $qtnId, 'last_step', $step);
                self::cascadeUp('QTN', $qtnId, $step);
            }
        }
    }

    private static function cascadeUp($module, $id, $step)
    {
        if ($module === 'QTN') {
            $rfqId = DB::table('quotation')->where('ID', $id)->value('LinkID');
            if ($rfqId) { self::setField('RFQ', $rfqId, 'last_step', $step); self::cascadeUp('RFQ', $rfqId, $step); }
        }

        if ($module === 'RFQ') {
            $pifId = DB::table('requestquotation')->where('ID', $id)->value('RefNo');
            if ($pifId) { self::setField('PIF', $pifId, 'last_step', $step); self::cascadeUp('PIF', $pifId, $step); }
        }

        if ($module === 'PIF') {
            $soId = self::pifToSO($id);
            if ($soId) { self::setField('SO', $soId, 'last_step', $step); self::cascadeUp('SO', $soId, $step); }
        }

        if ($module === 'SO') {
            $piId = self::resolveToPI('SO', $id);
            if ($piId) self::setField('PI', $piId, 'last_step', $step);
        }
    }

    private static function cascadeLastStepFromSJ($sjId, $step)
    {
        $poIds = DB::table('surat_jalan_item')
            ->where('IDM', $sjId)->whereNotNull('RefPO_ID')
            ->pluck('RefPO_ID')->unique();

        foreach ($poIds as $poId) {
            self::setField('PO', $poId, 'last_step', $step);

            $qtnIds = self::resolveToQTN('PO', $poId);
            foreach ($qtnIds as $qtnId) {
                self::setField('QTN', $qtnId, 'last_step', $step);
                self::cascadeUp('QTN', $qtnId, $step);
            }
        }
    }

    // ═══════════════════════════════════════════════════════════
    //  PARENT STATUS UPDATE
    // ═══════════════════════════════════════════════════════════

    private static function updateParentStatus($module, $id, $action)
    {
        $map = $action === 'save' ? self::$parentOnSave : self::$parentOnSubmit;
        if (!isset($map[$module])) return;

        foreach ($map[$module] as $parentMod => $newStatus) {
            $parentId = self::getParentId($module, $parentMod, $id);
            if ($parentId) self::setField($parentMod, $parentId, 'Status', $newStatus);
        }
    }

    private static function getParentId($childMod, $parentMod, $childId)
    {
        if ($childMod === 'SO'  && $parentMod === 'PI')  return self::resolveToPI('SO', $childId);
        if ($childMod === 'PIF' && $parentMod === 'SO')  return self::pifToSO($childId);
        if ($childMod === 'PIF' && $parentMod === 'PI')  return self::resolveToPI('PIF', $childId);
        // if ($childMod === 'RFQ' && $parentMod === 'PIF') return DB::table('requestquotation')->where('ID', $childId)->value('RefNo');
        if ($childMod === 'RFQ' && $parentMod === 'PIF') {
            $sw = DB::table('requestquotation')->where('ID', $childId)->value('RefNo');
            return $sw ? DB::table('rpifinal')->where('RefNo', $sw)->value('ID') : null;
        }
        if ($childMod === 'QTN' && $parentMod === 'RFQ') return DB::table('quotation')->where('ID', $childId)->value('LinkID');

        if ($childMod === 'QTN' && $parentMod === 'PIF') {
            $rfqId = DB::table('quotation')->where('ID', $childId)->value('LinkID');
            return $rfqId ? DB::table('requestquotation')->where('ID', $rfqId)->value('RefNo') : null;
            // ⚠️ return PI.SW, bukan PIF.ID!
        }

        // if ($childMod === 'QTN' && $parentMod === 'PIF') {
        //     $rfqId = DB::table('quotation')->where('ID', $childId)->value('LinkID');
        //     return $rfqId ? DB::table('requestquotation')->where('ID', $rfqId)->value('RefNo') : null;
        // }

        return null;
    }

    // ═══════════════════════════════════════════════════════════
    //  RECALCULATE — zona many-to-many
    // ═══════════════════════════════════════════════════════════

    private static function recalcQTNstatus($poId)
    {
        $qtnIds = self::resolveToQTN('PO', $poId);

        foreach ($qtnIds as $qtnId) {
            $totalQty   = DB::table('quotationitem')->where('IDM', $qtnId)->sum('Qty');
            $orderedQty = DB::table('purchaseorderitem')->where('LinkID', $qtnId)->sum('Qty');

            if ($totalQty > 0) {
                $pct    = round(($orderedQty / $totalQty) * 100);
                $status = $pct >= 100 ? 'Fully Ordered' : ($pct > 0 ? 'Partial Order' : 'Approved');
                self::setField('QTN', $qtnId, 'Status', $status);

                if ($pct >= 100) {
                    $rfqId = DB::table('quotation')->where('ID', $qtnId)->value('LinkID');
                    if ($rfqId) self::setField('RFQ', $rfqId, 'Status', 'Closed');
                }
            }
        }
    }

    private static function recalcPOinvoice($invId)
    {
        $poIds = DB::table('purchaseinvoiceitem')
            ->where('IDM', $invId)->pluck('LinkID')->unique();

        foreach ($poIds as $poId) {
            $totalQty = DB::table('purchaseorderitem')->where('IDM', $poId)->sum('Qty');
            $invQty   = DB::table('purchaseinvoiceitem')->where('LinkID', $poId)->sum('Qty');

            if ($totalQty > 0) {
                $pct    = round(($invQty / $totalQty) * 100);
                $status = $pct >= 100 ? 'Fully Invoiced' : ($pct > 0 ? 'Partial Invoice' : 'Sent');
                self::setField('PO', $poId, 'Status', $status);
            }
        }
    }

    private static function recalcDelivery($sjId)
    {
        $poIds = DB::table('surat_jalan_item')
            ->where('IDM', $sjId)->whereNotNull('RefPO_ID')
            ->pluck('RefPO_ID')->unique();

        foreach ($poIds as $poId) {
            $totalQty     = DB::table('purchaseorderitem')->where('IDM', $poId)->sum('Qty');
            $deliveredQty = DB::table('surat_jalan_item')->where('RefPO_ID', $poId)->sum('Qty');

            if ($totalQty > 0) {
                $pct     = round(($deliveredQty / $totalQty) * 100);
                $current = DB::table('purchaseorder')->where('ID', $poId)->value('Status');

                if ($pct >= 100 && !in_array($current, ['Fully Invoiced', 'Completed'])) {
                    self::setField('PO', $poId, 'Status', 'Fully Delivered');
                } elseif ($pct > 0 && !in_array($current, ['Fully Invoiced', 'Fully Delivered', 'Completed'])) {
                    self::setField('PO', $poId, 'Status', 'Partial Delivery');
                }
            }
        }
    }

    private static function recalcCompletion($sjId)
    {
        $poIds = DB::table('surat_jalan_item')
            ->where('IDM', $sjId)->whereNotNull('RefPO_ID')
            ->pluck('RefPO_ID')->unique();

        foreach ($poIds as $poId) {
            $totalQty = DB::table('purchaseorderitem')->where('IDM', $poId)->sum('Qty');
            $invQty   = DB::table('purchaseinvoiceitem')->where('LinkID', $poId)->sum('Qty');

            $confQty = DB::table('surat_jalan_item')
                ->join('surat_jalan', 'surat_jalan.ID', '=', 'surat_jalan_item.IDM')
                ->where('surat_jalan_item.RefPO_ID', $poId)
                ->where('surat_jalan.Status', 'Received')
                ->sum('surat_jalan_item.Qty');

            if ($totalQty > 0 && $invQty >= $totalQty && $confQty >= $totalQty) {
                self::setField('PO', $poId, 'Status', 'Completed');
            }
        }
    }

    // ═══════════════════════════════════════════════════════════
    //  LOW-LEVEL HELPERS
    // ═══════════════════════════════════════════════════════════

    private static function setStatus($module, $id, $action)
    {
        $table  = self::$tables[$module] ?? null;
        $status = self::$statusMap[$module][$action] ?? 'Draft';

        if ($table) {
            DB::table($table)->where('ID', $id)
                ->update(['Status' => $status, 'last_step' => $module]);
        }
    }

    private static function setField($module, $id, $field, $value)
    {
        $table = self::$tables[$module] ?? null;
        if ($table && $id) {
            DB::table($table)->where('ID', $id)->update([$field => $value]);
        }
    }

    private static function tlItem($module, $label, $row)
    {
        if (!$row) return [
            'module' => $module, 'label' => $label, 'code' => null,
            'date'   => null,    'status' => null,   'id'   => null,
            'amount' => null,    'exists' => false,
        ];

        return [
            'module' => $module,
            'label'  => $label,
            'code'   => $row->SW ?? $row->RefNo ?? $row->ID,
            'date'   => $row->TransDate ?? null,
            'status' => $row->Status ?? 'Draft',
            'id'     => $row->ID ?? null,
            'amount' => $row->GrandTotal ?? null,
            'exists' => true,
        ];
    }
}