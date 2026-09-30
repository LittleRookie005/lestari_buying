<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Helpers\ModuleAccess;

use stdClass;

class DashboardController extends Controller{
    /**
     * DashboardController constructor.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(){

        return view('index', ['title' => 'Home']);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect(route('login'));
    }    

    public function infopurchaseinformation(){

        // ── Determine user level ─────────────────────────────────
        $user = auth()->user();
        $level = strtolower(session('LevelUser') ?? 'Admin Pembelian');
        $supplierName = $user->Supplier ?? null;

        // ── Supplier filter fragments for raw queries ────────────
        $supWhere      = ($level === 'supplier' && $supplierName) ? "AND A.Supplier = '" . addslashes($supplierName) . "'" : "";
        $supWhereB     = ($level === 'supplier' && $supplierName) ? "AND B.Supplier = '" . addslashes($supplierName) . "'" : "";
        $supWherePlain = ($level === 'supplier' && $supplierName) ? "AND Supplier = '" . addslashes($supplierName) . "'" : "";
        $supWhereSJ    = ($level === 'supplier' && $supplierName) ? "AND sj.Supplier = '" . addslashes($supplierName) . "'" : "";

        // ── Filter Active='P' hanya untuk modul yang VIEW-ONLY bagi role ini ──
        //    (owner lihat semua status termasuk Draft; view-only hanya yang sudah submitted/'P')
        $actPI   = ModuleAccess::isViewOnly($level, 'PI')   ? "AND A.Active='P'"  : "";
        $actSO   = ModuleAccess::isViewOnly($level, 'SO')   ? "AND A.Active='P'"  : "";
        $actRPIF = ModuleAccess::isViewOnly($level, 'RPIF') ? "AND A.Active='P'"  : "";
        $actRFQ  = ModuleAccess::isViewOnly($level, 'RFQ')  ? "AND Active='P'"    : "";
        $actQTN  = ModuleAccess::isViewOnly($level, 'QTN')  ? "AND Active='P'"    : "";
        $actPO   = ModuleAccess::isViewOnly($level, 'PO')   ? "AND A.Active='P'"  : "";
        $actINV  = ModuleAccess::isViewOnly($level, 'INV')  ? "AND Active='P'"    : "";
        $actSJ   = ModuleAccess::isViewOnly($level, 'SJ')   ? "AND sj.Active='P'" : "";

        // ══════════════════════════════════════════════════════════
        //  PIPELINE COUNTS
        // ══════════════════════════════════════════════════════════

        // Purchase Information + Supplier Offer (joined)
        $piCounts = DB::selectOne("
            SELECT
                COUNT(DISTINCT A.ID) as pi_total,
                COUNT(DISTINCT CASE WHEN B.Status = 'Active' THEN A.ID END) as pi_active,
                COUNT(DISTINCT CASE WHEN B.ID IS NOT NULL THEN A.ID END) as pi_has_offer
            FROM purchaseinquiry A
            LEFT JOIN supplieroffer B ON B.ID = (SELECT MAX(ID) FROM supplieroffer WHERE RefNo = A.SW)
            WHERE 1=1
        ");

        // Supplier Offer (standalone counts)
        $soCounts = DB::selectOne("
            SELECT
                COUNT(*) as so_total,
                SUM(CASE WHEN Status = 'Draft' THEN 1 ELSE 0 END) as so_draft,
                SUM(CASE WHEN Status IN ('Active','Submitted') THEN 1 ELSE 0 END) as so_submitted
            FROM supplieroffer
            WHERE 1=1 {$supWherePlain}
        ");

        // RPI Final (supplier & superuser only)
        // ⚠️  Sesuaikan nama tabel jika berbeda (misal: rpi_final, rpifinals, dll)
        $rpifCounts = (object) ['rpif_total' => 0, 'rpif_draft' => 0, 'rpif_submitted' => 0];
        if (in_array($level, ['supplier', 'superuser'])) {
            $rpifCounts = DB::selectOne("
                SELECT
                    COUNT(*) as rpif_total,
                    SUM(CASE WHEN Status = 'Draft' THEN 1 ELSE 0 END) as rpif_draft,
                    SUM(CASE WHEN Status = 'Submitted' THEN 1 ELSE 0 END) as rpif_submitted
                FROM rpifinal
                WHERE 1=1 {$supWherePlain}
            ");
        }

        // RFQ
        $rfqCounts = DB::selectOne("
            SELECT
                COUNT(*) as rfq_total,
                SUM(CASE WHEN Status = 'Pending' THEN 1 ELSE 0 END) as rfq_pending,
                SUM(CASE WHEN Status = 'Replied' THEN 1 ELSE 0 END) as rfq_replied
            FROM requestquotation
            WHERE 1=1 {$supWherePlain}
        ");

        // Quotation
        $quoCounts = DB::selectOne("
            SELECT
                COUNT(*) as quo_total,
                SUM(CASE WHEN Status = 'Draft' THEN 1 ELSE 0 END) as quo_draft,
                SUM(CASE WHEN Status = 'Approved' THEN 1 ELSE 0 END) as quo_approved
            FROM quotation
            WHERE 1=1 {$supWherePlain}
        ");

        // Purchase Order
        $poCounts = DB::selectOne("
            SELECT
                COUNT(*) as po_total,
                SUM(CASE WHEN Status = 'Draft' THEN 1 ELSE 0 END) as po_draft,
                SUM(CASE WHEN Status = 'Sent' THEN 1 ELSE 0 END) as po_sent
            FROM purchaseorder
            WHERE 1=1 {$supWherePlain}
        ");

        // Invoice
        $invCounts = DB::selectOne("
            SELECT
                COUNT(*) as inv_total,
                SUM(CASE WHEN Status = 'Draft' THEN 1 ELSE 0 END) as inv_draft,
                SUM(CASE WHEN Status = 'Sent' THEN 1 ELSE 0 END) as inv_sent
            FROM purchaseinvoice
            WHERE 1=1 {$supWherePlain}
        ");

        // Surat Jalan
        $sjCounts = DB::selectOne("
            SELECT
                COUNT(*) as sj_total,
                SUM(CASE WHEN Status = 'Draft' THEN 1 ELSE 0 END) as sj_draft,
                SUM(CASE WHEN Status = 'Submitted' THEN 1 ELSE 0 END) as sj_submitted,
                SUM(CASE WHEN Status = 'Received' THEN 1 ELSE 0 END) as sj_received
            FROM surat_jalan
            WHERE 1=1 {$supWherePlain}
        ");

        // Request Teknisi (Technician Request)
        $trqCounts = DB::selectOne("
            SELECT
                COUNT(*) as trq_total,
                SUM(CASE WHEN Status = 'Draft'     THEN 1 ELSE 0 END) as trq_draft,
                SUM(CASE WHEN Status = 'Submitted' THEN 1 ELSE 0 END) as trq_submitted
            FROM technicianrequest
            WHERE Active <> 'C' {$supWherePlain}
        ");

        $pipeline = (object) [
            'pi_total'       => $piCounts->pi_total ?? 0,
            'pi_active'      => $piCounts->pi_active ?? 0,
            'pi_has_offer'   => $piCounts->pi_has_offer ?? 0,

            'so_total'       => $soCounts->so_total ?? 0,
            'so_draft'       => $soCounts->so_draft ?? 0,
            'so_submitted'   => $soCounts->so_submitted ?? 0,

            'rpif_total'     => $rpifCounts->rpif_total ?? 0,
            'rpif_draft'     => $rpifCounts->rpif_draft ?? 0,
            'rpif_submitted' => $rpifCounts->rpif_submitted ?? 0,

            'rfq_total'      => $rfqCounts->rfq_total ?? 0,
            'rfq_pending'    => $rfqCounts->rfq_pending ?? 0,
            'rfq_replied'    => $rfqCounts->rfq_replied ?? 0,

            'quo_total'      => $quoCounts->quo_total ?? 0,
            'quo_draft'      => $quoCounts->quo_draft ?? 0,
            'quo_approved'   => $quoCounts->quo_approved ?? 0,

            'po_total'       => $poCounts->po_total ?? 0,
            'po_draft'       => $poCounts->po_draft ?? 0,
            'po_sent'        => $poCounts->po_sent ?? 0,

            'inv_total'      => $invCounts->inv_total ?? 0,
            'inv_draft'      => $invCounts->inv_draft ?? 0,
            'inv_sent'       => $invCounts->inv_sent ?? 0,

            'sj_total'       => $sjCounts->sj_total ?? 0,
            'sj_draft'       => $sjCounts->sj_draft ?? 0,
            'sj_submitted'   => $sjCounts->sj_submitted ?? 0,
            'sj_received'    => $sjCounts->sj_received ?? 0,

            'trq_total'      => $trqCounts->trq_total ?? 0,
            'trq_draft'      => $trqCounts->trq_draft ?? 0,
            'trq_submitted'  => $trqCounts->trq_submitted ?? 0,
        ];

        // ══════════════════════════════════════════════════════════
        //  FINANCIAL SUMMARY
        // ══════════════════════════════════════════════════════════

        $finance = DB::selectOne("
            SELECT
                COALESCE(SUM(CASE WHEN Active = 'P' THEN GrandTotal ELSE 0 END), 0) as po_sent_total,
                COALESCE(SUM(GrandTotal), 0) as po_all_total
            FROM (
                SELECT A.ID, A.Status, SUM(B.Total) as GrandTotal, A.Active
                FROM purchaseorder A
                JOIN purchaseorderitem B ON A.ID = B.IDM
                WHERE 1=1 
                -- {$supWhere}
                GROUP BY A.ID, A.Status
            ) sub
        ");

        $invoiceFinance = DB::selectOne("
            SELECT
                COALESCE(SUM(CASE WHEN Active = 'P' THEN GrandTotal ELSE 0 END), 0) as inv_sent_total,
                COALESCE(SUM(GrandTotal), 0) as inv_all_total
            FROM purchaseinvoice
            WHERE 1=1 
            -- {$supWherePlain}
        ");

        // ══════════════════════════════════════════════════════════
        //  RECENT DATA (last 10 each)
        // ══════════════════════════════════════════════════════════

        // Recent Purchase Info + Supplier Offer (joined)
        // Partial offer: 1 PI bisa punya banyak SO → ambil SO terakhir saja supaya PI tidak dobel
        $recentPI = collect(DB::select("
            SELECT
                A.ID, A.SW, A.TransDate, A.Remarks, A.Status,
                CONCAT('RPI ', LPAD(DAY(A.TransDate), 2, '0'),'/' , LPAD(A.SWMonth, 2, '0'), '/', A.SWYear, '/', LPAD(A.SWOrdinal, 3, '0')) Code,
                B.ID as OfferID, B.Status as OfferStatus, B.TransDate as OfferDate, A.last_step
            FROM purchaseinquiry A
            LEFT JOIN supplieroffer B ON B.ID = (SELECT MAX(ID) FROM supplieroffer WHERE RefNo = A.SW)
            WHERE 1=1 {$actPI}
            ORDER BY A.ID DESC
            LIMIT 10
        "));

        // Recent Supplier Offers (superuser gets all, supplier gets own)
        $recentSO = collect(DB::select("
            SELECT A.ID, A.RefNo, A.Seq, A.TransDate, A.Status, A.Remarks, A.last_step,
            CONCAT('RPI ', LPAD(DAY(B.TransDate), 2, '0'),'/' , LPAD(B.SWMonth, 2, '0'), '/', B.SWYear, '/', LPAD(B.SWOrdinal, 3, '0'), ' - ', A.Seq) Code
            FROM supplieroffer A
            JOIN purchaseinquiry B ON A.RefNo = B.SW
            WHERE 1=1 {$supWherePlain} {$actSO}
            ORDER BY A.ID DESC
            LIMIT 10
        "));

        // Recent RPI Final (supplier & superuser only)
        $recentRPIF = collect(DB::select("
            SELECT A.ID, A.RefNo, A.LinkSO, A.TransDate, A.Status, A.Remarks, CONCAT(
                    'RPI ',
                    DAY ( A.TransDate ),
                    '/',
                    LPAD( MONTH ( A.TransDate ), 2, '0' ),
                    '/',
                LPAD( C.SWOrdinal, 3, '0' ), ' - F', IFNULL(B.Seq, 1)) AS Code, A.last_step
            FROM rpifinal A
                            JOIN purchaseinquiry C ON A.RefNo = C.SW
                            LEFT JOIN supplieroffer B ON B.ID = A.LinkSO
            WHERE 1=1 {$supWherePlain} {$actRPIF}
            ORDER BY A.ID DESC
            LIMIT 10
        "));

        // Recent RFQ
        $recentRFQ = collect(DB::select("
            SELECT ID, RefNo, LinkPIF, TransDate, Status, Remarks, CONCAT('RFQ ',LPAD(DAY(TransDate),2,'0'),'/' ,LPAD(SWMonth,2,'0'),'/',SWYear,'/',LPAD(SWOrdinal,3,'0')) Code, last_step
            FROM requestquotation
            WHERE 1=1 {$supWherePlain} {$actRFQ}
            ORDER BY ID DESC
            LIMIT 10
        "));

        // Recent Quotation
        $recentQuo = collect(DB::select("
            SELECT ID, RefNo, LinkID, TransDate, Status, Remarks, CONCAT('QUO ',LPAD(DAY(TransDate),2,'0'),'/',LPAD(SWMonth,2,'0'), '/',SWYear,'/',LPAD(SWOrdinal,3,'0')) Code, last_step
            FROM quotation
            WHERE 1=1 {$supWherePlain} {$actQTN}
            ORDER BY ID DESC
            LIMIT 10
        "));

        // Recent POs
        $recentPO = collect(DB::select("
            SELECT
                A.ID, A.SW, A.TransDate, A.Supplier, A.Status,
                SUM(B.Total) as GrandTotal, A.last_step
            FROM purchaseorder A
            JOIN purchaseorderitem B ON A.ID = B.IDM
            WHERE 1=1 {$supWhere} {$actPO}
            GROUP BY A.ID, A.SW, A.TransDate, A.Supplier, A.Status
            ORDER BY A.ID DESC
            LIMIT 10
        "));

        // Recent Invoices
        $recentInv = collect(DB::select("
            SELECT ID, SW, TransDate, Supplier, Status, GrandTotal, last_step
            FROM purchaseinvoice
            WHERE 1=1 {$supWherePlain} {$actINV}
            ORDER BY ID DESC
            LIMIT 10
        "));

        // Recent Surat Jalan
        $recentSJ = collect(DB::select("
            SELECT
                sj.ID, sj.SW, sj.TransDate, sj.Supplier, sj.Status,
                COALESCE(d.TotalItem, 0) as TotalItem,
                COALESCE(d.TotalQty, 0) as TotalQty, sj.last_step
            FROM surat_jalan sj
            LEFT JOIN (
                SELECT IDM, COUNT(*) as TotalItem, SUM(Qty) as TotalQty
                FROM surat_jalan_item
                GROUP BY IDM
            ) d ON d.IDM = sj.ID
            WHERE 1=1 {$supWhereSJ} {$actSJ}
            ORDER BY sj.ID DESC
            LIMIT 10
        "));

        // ══════════════════════════════════════════════════════════
        //  REQUEST TEKNISI (Technician Request)
        // ══════════════════════════════════════════════════════════

        // Dokumen Request Teknisi terbaru
        $recentTRQ = collect(DB::select("
            SELECT
                T.ID, T.SW, T.CodePO, T.LinkPO, T.TransDate, T.Supplier, T.Status,
                (SELECT COUNT(*) FROM technicianrequestitem I WHERE I.IDM = T.ID) TotalTech
            FROM technicianrequest T
            WHERE T.Active <> 'C' {$supWherePlain}
            ORDER BY T.ID DESC
            LIMIT 10
        "));

        // PO yang minta teknisi & sudah dikirim, tapi belum dibuatkan dokumennya.
        $pendingTechnicianPO = collect(DB::select("
            SELECT
                A.ID, A.SW, A.Supplier, A.TransDate, A.DeliveryDate,
                (SELECT COUNT(*) FROM purchaseorderitem X WHERE X.IDM = A.ID) TotalItem
            FROM purchaseorder A
            WHERE A.ReqTechnician = 'Y'
              AND A.Status <> 'Draft'
              AND A.Active <> 'C'
              AND NOT EXISTS (SELECT 1 FROM technicianrequest T
                              WHERE T.LinkPO = A.ID AND T.Active <> 'C')
              {$supWhere}
            ORDER BY A.ID DESC
            LIMIT 10
        "));

        // ══════════════════════════════════════════════════════════
        //  PENDING SJ CONFIRMATION (Buyer & Superuser only)
        // ══════════════════════════════════════════════════════════
        $pendingConfirmSJ = collect();
        if (in_array($level, ['admin pembelian', 'superuser'])) {
            $pendingConfirmSJ = collect(DB::select("
                SELECT
                    sj.ID, sj.SW, sj.TransDate, sj.Supplier, sj.Status,
                    COALESCE(d.TotalItem, 0) as TotalItem,
                    COALESCE(d.TotalQty, 0) as TotalQty
                FROM surat_jalan sj
                LEFT JOIN (
                    SELECT IDM, COUNT(*) as TotalItem, SUM(Qty) as TotalQty
                    FROM surat_jalan_item
                    GROUP BY IDM
                ) d ON d.IDM = sj.ID
                WHERE sj.Status = 'Submitted'
                ORDER BY sj.ID DESC
                LIMIT 10
            "));
        }

        // ══════════════════════════════════════════════════════════
        //  MONTHLY PO TREND (last 6 months)
        // ══════════════════════════════════════════════════════════
        $monthlyPO = collect(DB::select("
            SELECT
                sub.month, COUNT(*) as total,
                COALESCE(SUM(sub.GrandTotal), 0) as amount
            FROM (
                SELECT A.ID, DATE_FORMAT(A.TransDate, '%Y-%m') as month, SUM(B.Total) as GrandTotal
                FROM purchaseorder A
                JOIN purchaseorderitem B ON A.ID = B.IDM
                WHERE A.TransDate >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                {$supWhere}
                GROUP BY A.ID, DATE_FORMAT(A.TransDate, '%Y-%m')
            ) sub
            GROUP BY sub.month
            ORDER BY sub.month ASC
        "));

        // ══════════════════════════════════════════════════════════
        //  PO RECEIVED (Supplier only)
        // ══════════════════════════════════════════════════════════
        $pendingPOtoInvoice = 0;
        $recentPOReceived = collect();

        if ($level === 'supplier') {
            $pendingPOtoInvoice = DB::selectOne("
                SELECT COUNT(DISTINCT A.ID) as total
                FROM purchaseorder A
                JOIN purchaseorderitem B ON A.ID = B.IDM
                LEFT JOIN purchaseinvoiceitem C ON C.LinkID = A.ID AND C.LinkOrd = B.IDM
                WHERE A.Status = 'Sent'
                  AND C.IDM IS NULL
            ")->total ?? 0;

            $recentPOReceived = collect(DB::select("
                SELECT
                    A.ID, A.SW, A.TransDate, A.Supplier, A.Status,
                    SUM(B.Total) as GrandTotal,
                    COUNT(B.IDM) as total_items,
                    COUNT(C.IDM) as invoiced_items
                FROM purchaseorder A
                JOIN purchaseorderitem B ON A.ID = B.IDM
                LEFT JOIN purchaseinvoiceitem C ON C.LinkID = A.ID AND C.LinkOrd = B.IDM
                -- WHERE A.Status = 'Sent'
                GROUP BY A.ID, A.SW, A.TransDate, A.Supplier, A.Status
                ORDER BY A.ID DESC
                LIMIT 10
            "));
        }    

        // ══════════════════════════════════════════════════════════
        //  DELIVERY ALERTS
        // ══════════════════════════════════════════════════════════
        $deliveryAlerts = collect(DB::select("
            SELECT A.ID, A.SW, A.Supplier, A.Status, A.DeliveryDate,
                DATEDIFF(A.DeliveryDate, CURDATE()) as days_left,
                SUM(B.Total) as GrandTotal
            FROM purchaseorder A
            JOIN purchaseorderitem B ON A.ID = B.IDM
            WHERE A.DeliveryDate IS NOT NULL
            AND A.Status NOT IN ('Draft','Cancelled','Completed')
            AND A.Active = 'A'
            AND DATEDIFF(A.DeliveryDate, CURDATE()) <= 3
            {$supWhere}
            GROUP BY A.ID, A.SW, A.Supplier, A.Status, A.DeliveryDate
            ORDER BY A.DeliveryDate ASC
        "));

        $deliveryLate    = $deliveryAlerts->filter(fn($d) => $d->days_left < 0);
        $deliverySoon    = $deliveryAlerts->filter(fn($d) => $d->days_left >= 0 && $d->days_left <= 3);
        $deliveryTransit = collect(DB::select("
            SELECT A.ID, A.SW, A.Supplier, A.DeliveryDate,
                sj.SW as sj_code, sj.TransDate as sj_date,
                SUM(B.Total) as GrandTotal
            FROM purchaseorder A
            JOIN purchaseorderitem B ON A.ID = B.IDM
            JOIN surat_jalan_item si ON si.RefPO_ID = A.ID
            JOIN surat_jalan sj ON sj.ID = si.IDM AND sj.Status = 'Submitted'
            WHERE A.Status NOT IN ('Draft','Cancelled','Completed')
            {$supWhere}
            GROUP BY A.ID, A.SW, A.Supplier, A.DeliveryDate, sj.SW, sj.TransDate
        "));

        $deliveryReceivedCount = DB::selectOne("
            SELECT COUNT(DISTINCT sj.ID) as total
            FROM surat_jalan sj
            WHERE sj.Status = 'Received' AND sj.Active = 'A'
            AND sj.TransDate >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            {$supWhereSJ}
        ")->total ?? 0;

        $deliveryData = (object)[
            'late' => $deliveryLate, 'soon' => $deliverySoon, 'transit' => $deliveryTransit,
            'late_count' => $deliveryLate->count(), 'soon_count' => $deliverySoon->count(),
            'transit_count' => $deliveryTransit->count(), 'received_count' => $deliveryReceivedCount,
        ];        

        // ══════════════════════════════════════════════════════════
        //  RENDER
        // ══════════════════════════════════════════════════════════
        $returnHTML = view('layouts.InformasiPurchaseInformation.infopurchase', compact(
            'pipeline', 'finance', 'invoiceFinance',
            'recentPO', 'recentInv', 'recentSJ',
            'recentPI', 'recentSO', 'recentRPIF',
            'recentRFQ', 'recentQuo',
            'monthlyPO', 'level',
            'pendingConfirmSJ',
            'recentTRQ', 'pendingTechnicianPO',
            'pendingPOtoInvoice','recentPOReceived','deliveryData'
        ))->render();

        return response()->json(array('success' => true, 'html' => $returnHTML));

    }  
    
    public function infodetailPO(Request $request){
        $user  = auth()->user();
        $level = strtolower(session('LevelUser') ?? '');
        $poId  = $request->input('id');
 
        if (!$poId) {
            return response()->json(['success' => false, 'message' => 'ID required'], 400);
        }
 
        // ── Ambil PO header ──
        $po = DB::selectOne("
            SELECT ID, SW, TransDate, Supplier, Status, Remarks
            FROM purchaseorder
            WHERE ID = ?
        ", [$poId]);
 
        if (!$po) {
            return response()->json(['success' => false, 'message' => 'PO not found'], 404);
        }
 
        // ── Supplier hanya boleh lihat PO miliknya ──
        // if ($level === 'supplier' && $po->Supplier !== ($user->Supplier ?? '')) {
        //     return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        // }
 
        // ── Format tanggal ──
        $po->TransDate = $po->TransDate
            ? \Carbon\Carbon::parse($po->TransDate)->format('d M Y')
            : '-';
 
        // ── Cek apakah sudah ada invoice ──
        // ⚠️ Sesuaikan nama kolom (LinkPO_ID) jika berbeda di tabelmu
        // $po->has_invoice = DB::selectOne("
        //     SELECT COUNT(*) as total
        //     FROM purchaseinvoiceitem
        //     WHERE LinkID = ?
        // ", [$poId])->total > 0;
 
        // ── Ambil PO items ──
        // ⚠️ Sesuaikan nama kolom sesuai tabel purchaseorderitem kamu
        $items = DB::select("
            SELECT
                B.IDM,
                B.Product as ItemName,
                B.ProductChinese as Description,
                B.Qty,
                U.SW Unit,
                B.Price as UnitPrice,
                B.Total,
                CASE WHEN C.IDM IS NOT NULL THEN 1 ELSE 0 END as is_invoiced
            FROM purchaseorderitem B
            LEFT JOIN purchaseinvoiceitem C ON C.LinkID = B.IDM AND C.LinkOrd = B.Ordinal
            JOIN unit U ON B.Unit = U.ID
            WHERE B.IDM = ?
            ORDER BY B.IDM ASC
        ", [$poId]);

        // Hitung summary invoice status
        $totalItems    = count($items);
        $invoicedItems = collect($items)->where('is_invoiced', 1)->count();

        $po->total_items    = $totalItems;
        $po->invoiced_items = $invoicedItems;
        // none = 0 invoiced, partial = some, full = all
        $po->invoice_status = ($invoicedItems === 0) ? 'none'
            : (($invoicedItems >= $totalItems) ? 'full' : 'partial');        
 
        return response()->json([
            'success' => true,
            'data' => [
                'po'    => $po,
                'items' => $items,
            ]
        ]);
    }    

    // public function infopurchaseinformation(){
    //     $getData = DB::select("
    //     SELECT
    //         ID, TransDate, UserName, SW, Remarks, `Status`, CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code
    //     FROM
    //         purchaseinquiry 
    //     WHERE
    //         `Status` <> 'Rejected'
    //     ORDER BY
    //         TransDate
    //     ");

    //     $returnHTML = view('layouts.InformasiPurchaseInformation.infopurchaseinformation',compact('getData'))->render();
    //     return response()->json(array('success' => true, 'html' => $returnHTML, 'data' => $getData));
    // }
}