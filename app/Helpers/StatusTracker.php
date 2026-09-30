<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

/**
 * StatusTracker — Update status & last_step di semua tabel procurement
 *
 * FK chain:
 *   SO.RefNo = PIF.RefNo = RFQ.RefNo = QTN.RefNo = PI.SW   (RefNo = PI, TIDAK unik lagi)
 *   PIF.LinkSO        = SO.ID     (1 PI bisa punya banyak SO — partial offer)
 *   RFQ.LinkPIF       = PIF.ID
 *   QTN.LinkID        = RFQ.ID
 *   POItem.LinkID     = QTN.ID
 *   INVItem.LinkID    = PO.ID
 *   SJItem.RefPO_ID   = PO.ID
 *
 * INV dan SJ paralel setelah PO (bisa PO→INV→SJ atau PO→SJ→INV)
 * DONE hanya jika PO Completed (fully invoiced + fully confirmed)
 */
class StatusTracker
{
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

    // INV dan SJ level sama (paralel)
    private static $stepOrder = [
        'PI' => 0, 'SO' => 1, 'PIF' => 2, 'RFQ' => 3, 'QTN' => 4,
        'PO' => 5, 'INV' => 6, 'SJ' => 6, 'DONE' => 7,
    ];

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

    // ── Saat SAVE (draft) — modul sebelumnya hanya "sedang diproses",
    //    JANGAN ditutup. "Closed" baru terjadi saat SUBMIT (lihat parentOnSubmit).
    private static $parentOnSave = [
        'SO'  => ['PI'  => 'On Process'],
        'PIF' => ['SO'  => 'On Process'],
        'RFQ' => ['PIF' => 'On Process'],
        'QTN' => ['RFQ' => 'On Process'],
    ];

    // ── Saat SUBMIT — barulah modul sebelumnya ditutup/difinalkan.
    //    Status PI TIDAK di sini: dihitung ulang lewat recalcPIStatus()
    //    karena 1 PI bisa punya banyak SO (partial offer).
    private static $parentOnSubmit = [
        'SO'  => [],
        'PIF' => ['SO' => 'Closed'],
        'RFQ' => ['PIF' => 'On RFQ'],
        'QTN' => ['RFQ' => 'Replied', 'PIF' => 'Closed'],
    ];

    // ═══════════════════════════════════════════════════════════
    //  PUBLIC
    // ═══════════════════════════════════════════════════════════

    public static function onSave($module, $id)
    {
        $module = strtoupper($module);
        self::setStatus($module, $id, 'save');
        self::updateParentStatus($module, $id, 'save');
        self::cascadeLastStep($module, $id);

        // Partial offer: draft SO/PIF baru tidak boleh memundurkan status PI
        // yang sudah Partial Offered/Offered (recalc hanya bekerja bila sudah ada SO submit)
        if (in_array($module, ['SO', 'PIF'])) {
            $piId = self::resolveToPI($module, $id);
            if ($piId) self::recalcPIStatus($piId);
        }
    }

    public static function onSubmit($module, $id)
    {
        $module = strtoupper($module);
        self::setStatus($module, $id, 'submit');
        self::updateParentStatus($module, $id, 'submit');
        self::cascadeLastStep($module, $id);

        // Partial offer: status PI bergantung pada SEMUA SO/PIF miliknya
        if (in_array($module, ['SO', 'PIF'])) {
            $piId = self::resolveToPI($module, $id);
            if ($piId) self::recalcPIStatus($piId);
        }

        if ($module === 'PO')  self::recalcQTNstatus($id);

        if ($module === 'INV') {
            self::recalcPOinvoice($id);
            self::checkCompletionFromINV($id);
        }

        if ($module === 'SJ') {
            self::recalcDelivery($id);
        }

        // ── Notifikasi realtime handoff Buyer <-> Supplier ──
        \App\Helpers\Notifier::onSubmit($module, $id);
    }

    public static function onConfirmSJ($sjId, $result = 'Received')
    {
        // 1. SJ sendiri selesai
        DB::table('surat_jalan')->where('ID', $sjId)
            ->update(['Status' => $result, 'last_step' => 'DONE']);

        // 2. Recalculate PO delivery + completion
        self::recalcDelivery($sjId);
        self::recalcCompletion($sjId);

        // 3. Cek per PO: sudah Completed? → cascade DONE. Belum? → cascade SJ
        $poIds = self::resolveToPO('SJ', $sjId);
        foreach ($poIds as $poId) {
            $poStatus = DB::table('purchaseorder')->where('ID', $poId)->value('Status');

            if ($poStatus === 'Completed') {
                self::cascadeDoneFromPO($poId);
            } else {
                // SJ confirmed tapi INV belum → cascade SJ (bukan DONE)
                self::setLastStepIfForward('PO', $poId, 'SJ');
                self::cascadeAncestorsFromPO($poId, 'SJ');
            }
        }

        // ── Notifikasi: barang diterima Buyer → beri tahu Supplier ──
        \App\Helpers\Notifier::onConfirmSJ($sjId);
    }

    /**
     * Backfill: hitung ulang penyelesaian semua PO (termasuk per-PI pada PO gabungan).
     * Idempotent & hanya maju (tidak pernah mundur). Jalankan sekali untuk memperbaiki
     * data lama yang SJ-nya sudah dikonfirmasi sebelum perbaikan ini, mis. via tinker:
     *   \App\Helpers\StatusTracker::recalcAllCompletions();
     */
    public static function recalcAllCompletions()
    {
        foreach (DB::table('purchaseorder')->pluck('ID') as $poId) {
            self::checkPOcompletion($poId);
        }
    }

    // ═══════════════════════════════════════════════════════════
    //  PARTIAL OFFER — item PI yang belum masuk SO manapun
    // ═══════════════════════════════════════════════════════════

    /**
     * Jumlah item PI yang belum ada di Supplier Offer manapun.
     *   $submittedOnly = true  -> Draft SO tidak dihitung (untuk status PI)
     *   $submittedOnly = false -> Draft SO ikut "memesan" item (untuk form SO baru)
     */
    public static function countRemainingPIItems($piId, bool $submittedOnly = false): int
    {
        $soFilter = $submittedOnly ? "AND S.Active = 'P'" : "";
        $row = DB::selectOne("
            SELECT COUNT(*) AS cnt
            FROM purchaseinquiryitem A
            WHERE A.IDM = ?
              AND NOT EXISTS (
                    SELECT 1
                    FROM supplierofferitem C
                    JOIN supplieroffer S ON S.ID = C.IDM
                    WHERE C.LinkID = A.IDM AND C.LinkOrd = A.Ordinal {$soFilter}
              )
        ", [$piId]);
        return (int) ($row->cnt ?? 0);
    }

    /**
     * Status PI berdasarkan gabungan semua SO/PIF miliknya:
     *   - ada SO submit tapi masih ada item belum di-offer -> Partial Offered
     *   - semua item sudah di-offer, PIF belum semua submit -> Offered
     *   - semua item di-offer & semua SO sudah punya PIF submit -> Closed
     */
    public static function recalcPIStatus($piId): void
    {
        $pi = DB::table('purchaseinquiry')->where('ID', $piId)->first();
        if (!$pi) return;

        $submittedSO = DB::table('supplieroffer')->where('RefNo', $pi->SW)->where('Active', 'P')->count();
        if ($submittedSO === 0) return;   // belum ada SO submit — biarkan status PI apa adanya

        $remaining = self::countRemainingPIItems($piId, true);
        if ($remaining > 0) {
            self::setField('PI', $piId, 'Status', 'Partial Offered');
            return;
        }

        $soWithoutPIF = DB::table('supplieroffer AS S')
            ->leftJoin('rpifinal AS F', function ($j) {
                $j->on('F.LinkSO', '=', 'S.ID')->where('F.Active', '=', 'P');
            })
            ->where('S.RefNo', $pi->SW)->where('S.Active', 'P')
            ->whereNull('F.ID')
            ->count();

        self::setField('PI', $piId, 'Status', $soWithoutPIF === 0 ? 'Closed' : 'Offered');
    }

    // ═══════════════════════════════════════════════════════════
    //  TIMELINE
    // ═══════════════════════════════════════════════════════════

    public static function getTimeline($module, $id)
    {
        $module = strtoupper($module);
        $piId   = self::resolveToPI($module, $id);
        if (!$piId) return [];

        $pi = DB::table('purchaseinquiry')->where('ID', $piId)->first();
        if (!$pi) return [];

        $tl   = [];
        $piSW = $pi->SW;

        $tl[] = self::tlItem('PI',  __('labels.purchase_information'),     $pi);

        // Partial offer: 1 PI bisa punya banyak SO — tiap SO punya cabang PIF→RFQ→QTN→PO sendiri
        $sos = DB::table('supplieroffer')->where('RefNo', $piSW)->orderBy('Seq')->orderBy('ID')->get();
        if ($sos->isEmpty()) {
            $tl[] = self::tlItem('SO',  __('labels.purchase_info_supplier'), null);
            $tl[] = self::tlItem('PIF', __('labels.rpi_final'),              null);
            $tl[] = self::tlItem('RFQ', __('labels.request_for_quotation'),  null);
            $tl[] = self::tlItem('QTN', __('labels.quotation'),              null);
            $tl[] = self::tlItem('PO',  __('labels.purchase_order'),         null);
            $tl[] = self::tlItem('INV', __('labels.purchase_invoice'),       null);
            $tl[] = self::tlItem('SJ',  __('labels.delivery_note'),          null);
            return $tl;
        }

        foreach ($sos as $so) {
            $tl = array_merge($tl, self::timelineBranchFromSO($so));
        }

        return $tl;
    }

    /** Cabang timeline satu SO: SO → PIF → RFQ → QTN → PO → INV/SJ */
    private static function timelineBranchFromSO($so)
    {
        $tl = [];
        $tl[] = self::tlItem('SO',  __('labels.purchase_info_supplier'), $so);

        $pif = DB::table('rpifinal')->where('LinkSO', $so->ID)->first();
        $tl[] = self::tlItem('PIF', __('labels.rpi_final'), $pif);

        $rfq = $pif ? DB::table('requestquotation')->where('LinkPIF', $pif->ID)->first() : null;
        $tl[] = self::tlItem('RFQ', __('labels.request_for_quotation'), $rfq);

        $qtn = $rfq ? DB::table('quotation')->where('LinkID', $rfq->ID)->first() : null;
        $tl[] = self::tlItem('QTN', __('labels.quotation'), $qtn);

        if ($qtn) {
            $poIds = DB::table('purchaseorderitem')->where('LinkID', $qtn->ID)->pluck('IDM')->unique();
            $pos   = DB::table('purchaseorder')->whereIn('ID', $poIds)->get();

            if ($pos->count() > 0) {
                foreach ($pos as $po) {
                    $tl[] = self::tlItem('PO', __('labels.purchase_order'), $po);

                    $invIds = DB::table('purchaseinvoiceitem')->where('LinkID', $po->ID)->pluck('IDM')->unique();
                    $invs   = DB::table('purchaseinvoice')->whereIn('ID', $invIds)->get();
                    foreach ($invs as $inv) $tl[] = self::tlItem('INV', __('labels.purchase_invoice'), $inv);
                    if ($invs->isEmpty()) $tl[] = self::tlItem('INV', __('labels.purchase_invoice'), null);

                    $sjIds = DB::table('surat_jalan_item')->where('RefPO_ID', $po->ID)->pluck('IDM')->unique();
                    $sjs   = DB::table('surat_jalan')->whereIn('ID', $sjIds)->get();
                    foreach ($sjs as $sj) $tl[] = self::tlItem('SJ', __('labels.delivery_note'), $sj);
                    if ($sjs->isEmpty()) $tl[] = self::tlItem('SJ', __('labels.delivery_note'), null);
                }
            } else {
                $tl[] = self::tlItem('PO',  __('labels.purchase_order'),   null);
                $tl[] = self::tlItem('INV', __('labels.purchase_invoice'), null);
                $tl[] = self::tlItem('SJ',  __('labels.delivery_note'),    null);
            }
        } else {
            $tl[] = self::tlItem('PO',  __('labels.purchase_order'),   null);
            $tl[] = self::tlItem('INV', __('labels.purchase_invoice'), null);
            $tl[] = self::tlItem('SJ',  __('labels.delivery_note'),    null);
        }

        return $tl;
    }

    // ═══════════════════════════════════════════════════════════
    //  RESOLVE
    // ═══════════════════════════════════════════════════════════

    private static function resolveToPI($module, $id)
    {
        if ($module === 'PI') return $id;

        $map = [
            'SO'  => 'supplieroffer',    'PIF' => 'rpifinal',
            'RFQ' => 'requestquotation', 'QTN' => 'quotation',
        ];
        if (isset($map[$module])) {
            $sw = DB::table($map[$module])->where('ID', $id)->value('RefNo');
            return $sw ? DB::table('purchaseinquiry')->where('SW', $sw)->value('ID') : null;
        }

        $qtnIds = self::resolveToQTN($module, $id);
        return count($qtnIds) > 0 ? self::resolveToPI('QTN', $qtnIds[0]) : null;
    }

    private static function resolveToQTN($module, $id)
    {
        if ($module === 'PO') {
            return DB::table('purchaseorderitem')
                ->where('IDM', $id)->whereNotNull('LinkID')
                ->pluck('LinkID')->unique()->toArray();
        }
        if ($module === 'INV') {
            $poIds = self::resolveToPO('INV', $id);
            return DB::table('purchaseorderitem')
                ->whereIn('IDM', $poIds)->whereNotNull('LinkID')
                ->pluck('LinkID')->unique()->toArray();
        }
        if ($module === 'SJ') {
            $poIds = self::resolveToPO('SJ', $id);
            return DB::table('purchaseorderitem')
                ->whereIn('IDM', $poIds)->whereNotNull('LinkID')
                ->pluck('LinkID')->unique()->toArray();
        }
        return [];
    }

    private static function resolveToPO($module, $id)
    {
        if ($module === 'INV') {
            return DB::table('purchaseinvoiceitem')
                ->where('IDM', $id)->whereNotNull('LinkID')
                ->pluck('LinkID')->unique()->toArray();
        }
        if ($module === 'SJ') {
            return DB::table('surat_jalan_item')
                ->where('IDM', $id)->whereNotNull('RefPO_ID')
                ->pluck('RefPO_ID')->unique()->toArray();
        }
        return [];
    }

    /**
     * ID semua dokumen hulu dari sebuah dokumen, mengikuti rantai ID
     * (QTN.LinkID → RFQ, RFQ.LinkPIF → PIF, PIF.LinkSO → SO, SO.RefNo → PI).
     * Data lama yang Link-nya masih NULL jatuh ke pencarian RefNo (dokumen pertama).
     *
     * @return array  mis. ['RFQ' => 3, 'PIF' => 7, 'SO' => 5, 'PI' => 12]
     */
    private static function ancestorIds($module, $id)
    {
        $ids = [];
        $cur = $module; $curId = $id;

        while ($curId) {
            switch ($cur) {
                case 'QTN':
                    $next   = 'RFQ';
                    $nextId = DB::table('quotation')->where('ID', $curId)->value('LinkID');
                    break;
                case 'RFQ':
                    $next   = 'PIF';
                    $row    = DB::table('requestquotation')->where('ID', $curId)->first(['LinkPIF', 'RefNo']);
                    $nextId = $row ? ($row->LinkPIF ?: DB::table('rpifinal')->where('RefNo', $row->RefNo)->orderBy('ID')->value('ID')) : null;
                    break;
                case 'PIF':
                    $next   = 'SO';
                    $row    = DB::table('rpifinal')->where('ID', $curId)->first(['LinkSO', 'RefNo']);
                    $nextId = $row ? ($row->LinkSO ?: DB::table('supplieroffer')->where('RefNo', $row->RefNo)->orderBy('ID')->value('ID')) : null;
                    break;
                case 'SO':
                    $next   = 'PI';
                    $sw     = DB::table('supplieroffer')->where('ID', $curId)->value('RefNo');
                    $nextId = $sw ? DB::table('purchaseinquiry')->where('SW', $sw)->value('ID') : null;
                    break;
                default:
                    return $ids;
            }
            if (!$nextId) return $ids;
            $ids[$next] = $nextId;
            $cur = $next; $curId = $nextId;
        }
        return $ids;
    }

    // ═══════════════════════════════════════════════════════════
    //  CASCADE last_step — dengan proteksi tidak mundur
    // ═══════════════════════════════════════════════════════════

    private static function cascadeLastStep($module, $id)
    {
        $step = $module;

        // SO/PIF/RFQ/QTN → cascade ke dokumen hulu lewat rantai ID
        if (in_array($module, ['SO', 'PIF', 'RFQ', 'QTN'])) {
            self::cascadeUp($module, $id, $step);
        }

        // PO → cascade ke QTN dan atasnya
        if ($module === 'PO') {
            $qtnIds = self::resolveToQTN('PO', $id);
            foreach ($qtnIds as $qtnId) {
                self::setLastStepIfForward('QTN', $qtnId, $step);
                self::cascadeUp('QTN', $qtnId, $step);
            }
        }

        // INV → update PO dulu → lalu QTN ke atas
        if ($module === 'INV') {
            $poIds = self::resolveToPO('INV', $id);
            foreach ($poIds as $poId) {
                self::setLastStepIfForward('PO', $poId, $step);
                self::cascadeAncestorsFromPO($poId, $step);
            }
        }

        // SJ → update PO dulu → lalu QTN ke atas
        if ($module === 'SJ') {
            $poIds = self::resolveToPO('SJ', $id);
            foreach ($poIds as $poId) {
                self::setLastStepIfForward('PO', $poId, $step);
                self::cascadeAncestorsFromPO($poId, $step);
            }
        }
    }

    /**
     * Dari PO, cascade ke QTN → RFQ → PIF → SO → PI
     */
    private static function cascadeAncestorsFromPO($poId, $step)
    {
        $qtnIds = self::resolveToQTN('PO', $poId);
        foreach ($qtnIds as $qtnId) {
            self::setLastStepIfForward('QTN', $qtnId, $step);
            self::cascadeUp('QTN', $qtnId, $step);
        }
    }

    /**
     * Cascade DONE dari PO yang sudah Completed
     */
    // private static function cascadeDoneFromPO($poId)
    // {
    //     self::setLastStepIfForward('PO', $poId, 'DONE');
    //     self::cascadeAncestorsFromPO($poId, 'DONE');
    // }

    private static function cascadeDoneFromPO($poId)
    {
        self::setLastStepIfForward('PO', $poId, 'DONE');

        // ★ Update semua INV yang terkait PO ini
        $invIds = DB::table('purchaseinvoiceitem')
            ->where('LinkID', $poId)->pluck('IDM')->unique();
        foreach ($invIds as $invId) {
            self::setLastStepIfForward('INV', $invId, 'DONE');
        }

        // ★ Update semua SJ yang terkait PO ini
        $sjIds = DB::table('surat_jalan_item')
            ->where('RefPO_ID', $poId)->pluck('IDM')->unique();
        foreach ($sjIds as $sjId) {
            self::setLastStepIfForward('SJ', $sjId, 'DONE');
        }

        // Cascade ke atas (QTN → RFQ → PIF → SO → PI)
        self::cascadeAncestorsFromPO($poId, 'DONE');
    }

    /** Naikkan last_step semua dokumen hulu dari ($callerModule, $callerId). */
    private static function cascadeUp($callerModule, $callerId, $step)
    {
        foreach (self::ancestorIds($callerModule, $callerId) as $mod => $modId) {
            self::setLastStepIfForward($mod, $modId, $step);
        }
    }

    // ═══════════════════════════════════════════════════════════
    //  PARENT STATUS UPDATE
    // ═══════════════════════════════════════════════════════════

    private static function updateParentStatus($module, $id, $action)
    {
        $map = $action === 'save' ? self::$parentOnSave : self::$parentOnSubmit;
        if (empty($map[$module])) return;

        $ancestors = self::ancestorIds($module, $id);
        foreach ($map[$module] as $parentMod => $newStatus) {
            $parentId = $ancestors[$parentMod] ?? null;
            if ($parentId) self::setField($parentMod, $parentId, 'Status', $newStatus);
        }
    }

    // ═══════════════════════════════════════════════════════════
    //  RECALCULATE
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
        $poIds = self::resolveToPO('INV', $invId);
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
        $poIds = self::resolveToPO('SJ', $sjId);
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
        $poIds = self::resolveToPO('SJ', $sjId);
        foreach ($poIds as $poId) {
            self::checkPOcompletion($poId);
        }
    }

    /**
     * Cek apakah PO sudah Completed (fully invoiced + fully confirmed)
     */
    private static function checkPOcompletion($poId)
    {
        $totalQty = DB::table('purchaseorderitem')->where('IDM', $poId)->sum('Qty');
        $invQty   = DB::table('purchaseinvoiceitem')->where('LinkID', $poId)->sum('Qty');
        $confQty  = DB::table('surat_jalan_item')
            ->join('surat_jalan', 'surat_jalan.ID', '=', 'surat_jalan_item.IDM')
            ->where('surat_jalan_item.RefPO_ID', $poId)
            ->where('surat_jalan.Status', 'Received')
            ->sum('surat_jalan_item.Qty');

        if ($totalQty > 0 && $invQty >= $totalQty && $confQty >= $totalQty) {
            self::setField('PO', $poId, 'Status', 'Completed');
            self::cascadeDoneFromPO($poId);
            return;
        }

        // PO belum Completed secara keseluruhan (mis. PO gabungan dari beberapa PI).
        // Tetap cek per-PI: PI yang item-nya sudah tuntas (fully invoiced + confirmed)
        // harus ditandai DONE walau PI lain di PO yang sama belum selesai.
        self::checkPartialCompletion($poId);
    }

    /**
     * Cek penyelesaian per-PI pada PO gabungan.
     * Setiap PO item membawa LinkID = QTN.ID, dan tiap QTN memetakan ke satu PI.
     */
    private static function checkPartialCompletion($poId)
    {
        $qtnIds = DB::table('purchaseorderitem')
            ->where('IDM', $poId)->whereNotNull('LinkID')
            ->pluck('LinkID')->unique();

        foreach ($qtnIds as $qtnId) {
            self::checkQTNcompletion($qtnId);
        }
    }

    /**
     * Sebuah QTN (→ PI) dianggap DONE jika SEMUA item PO miliknya
     * (di PO manapun — QTN bisa terpecah ke beberapa PO) sudah
     * fully invoiced DAN fully confirmed (SJ Received), terlepas
     * dari status PO secara keseluruhan.
     */
    private static function checkQTNcompletion($qtnId)
    {
        $poItems = DB::table('purchaseorderitem')
            ->where('LinkID', $qtnId)
            ->get(['IDM', 'Ordinal', 'Qty']);
        if ($poItems->isEmpty()) return;

        foreach ($poItems as $it) {
            $need = (float) $it->Qty;
            if ($need <= 0) continue;
            $poId = $it->IDM;

            $invQty = (float) DB::table('purchaseinvoiceitem')
                ->where('LinkID', $poId)->where('LinkOrd', $it->Ordinal)->sum('Qty');

            $confQty = (float) DB::table('surat_jalan_item')
                ->join('surat_jalan', 'surat_jalan.ID', '=', 'surat_jalan_item.IDM')
                ->where('surat_jalan_item.RefPO_ID', $poId)
                ->where('surat_jalan_item.RefPO_Ord', $it->Ordinal)
                ->where('surat_jalan.Status', 'Received')
                ->sum('surat_jalan_item.Qty');

            // Salah satu item PI ini belum tuntas → belum DONE
            if ($invQty < $need || $confQty < $need) return;
        }

        // Semua item PO milik PI ini tuntas → tandai DONE untuk rantai PI ini saja
        self::setLastStepIfForward('QTN', $qtnId, 'DONE');
        self::cascadeUp('QTN', $qtnId, 'DONE');
    }

    /**
     * Dipanggil setelah INV submit — cek apakah PO jadi Completed
     * (mungkin SJ sudah confirmed sebelumnya)
     */
    private static function checkCompletionFromINV($invId)
    {
        $poIds = self::resolveToPO('INV', $invId);
        foreach ($poIds as $poId) {
            self::checkPOcompletion($poId);
        }
    }

    // ═══════════════════════════════════════════════════════════
    //  LOW-LEVEL HELPERS
    // ═══════════════════════════════════════════════════════════

    /**
     * Update Status modul + last_step (via forward check)
     */
    private static function setStatus($module, $id, $action)
    {
        $table  = self::$tables[$module] ?? null;
        $status = self::$statusMap[$module][$action] ?? 'Draft';
        if ($table) {
            DB::table($table)->where('ID', $id)->update(['Status' => $status]);
            self::setLastStepIfForward($module, $id, $module);
        }
    }

    /**
     * Update last_step HANYA jika step baru >= step sekarang
     * INV dan SJ level sama (6), jadi saling boleh update
     * Tidak pernah mundur ke level lebih rendah
     */
    private static function setLastStepIfForward($module, $id, $newStep)
    {
        $table = self::$tables[$module] ?? null;
        if (!$table || !$id) return;

        $current    = DB::table($table)->where('ID', $id)->value('last_step');
        $currentIdx = self::$stepOrder[$current] ?? -1;
        $newIdx     = self::$stepOrder[$newStep] ?? -1;

        if ($newIdx >= $currentIdx) {
            DB::table($table)->where('ID', $id)->update(['last_step' => $newStep]);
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
            'date' => null, 'status' => null, 'status_label' => null, 'id' => null,
            'amount' => null, 'exists' => false,
        ];
        $status = $row->Status ?? 'Draft';
        $code   = $row->SW ?? $row->RefNo ?? $row->ID;
        if ($module === 'SO' && !empty($row->Seq)) $code .= ' - ' . $row->Seq;   // partial offer: bedakan SO #1, #2, ...
        return [
            'module' => $module, 'label' => $label,
            'code'   => $code,
            'date'   => $row->TransDate ?? null,
            'status' => $status,
            'status_label' => self::statusLabel($status),
            'id'     => $row->ID ?? null,
            'amount' => $row->GrandTotal ?? null,
            'exists' => true,
        ];
    }

    /**
     * Terjemahkan nilai status DB ke bahasa aktif TANPA mengubah nilai di database.
     * Status yang tidak dikenal dikembalikan apa adanya.
     */
    public static function statusLabel($status)
    {
        if ($status === null || $status === '') return '-';

        $map = [
            'draft'            => 'badge_draft',
            'sent'             => 'badge_sent',
            'submitted'        => 'badge_submitted',
            'new'              => 'badge_new',
            'standby'          => 'badge_standby',
            'rejected'         => 'badge_rejected',
            'closed'           => 'badge_closed',
            'not created'      => 'badge_not_created',
            'received'         => 'received',
            'confirmed'        => 'confirmed',
            'replied'          => 'replied',
            'pending'          => 'pending',
            'waiting approval' => 'waiting_approval',
            'approved'         => 'approved',
            'completed'        => 'completed',
            'on process'       => 'on_process',
            'offered'          => 'badge_offered',
            'partial offered'  => 'partial_offered',
            'on rfq'           => 'on_rfq',
            'fully ordered'    => 'fully_ordered',
            'partial order'    => 'partial_order',
            'fully invoiced'   => 'fully_invoiced',
            'partial invoice'  => 'partial_invoice',
            'fully delivered'  => 'fully_delivered',
            'partial delivery' => 'partial_delivery',
            'active'           => 'active',
            'transit'          => 'transit',
            'in transit'       => 'in_transit',
            'paid'             => 'paid',
            'unpaid'           => 'unpaid',
            'partial'          => 'partial',
        ];

        $key = $map[strtolower(trim($status))] ?? null;
        return $key ? __('labels.' . $key) : $status;
    }
}