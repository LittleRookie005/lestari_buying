<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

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

        // ══════════════════════════════════════════════════════════
        //  BUYER (Admin Pembelian)
        //    sees: Purchase Info, RFQ(own), Supplier Offer(view),
        //          Quotation(view), PO(own), Invoice(view), Confirm SJ
        // ══════════════════════════════════════════════════════════
        //  SUPPLIER
        //    sees: Purchase Info/Offer(own), RFQ(view), Quotation(own),
        //          PO(view), Invoice(own), SJ(own)
        // ══════════════════════════════════════════════════════════
        //  SUPERUSER
        //    sees everything
        // ══════════════════════════════════════════════════════════

        // ── Supplier filter fragments for raw queries ────────────
        $supWhere      = ($level === 'supplier' && $supplierName) ? "AND A.Supplier = '" . addslashes($supplierName) . "'" : "";
        $supWhereB     = ($level === 'supplier' && $supplierName) ? "AND B.Supplier = '" . addslashes($supplierName) . "'" : "";  // alias B
        $supWherePlain = ($level === 'supplier' && $supplierName) ? "AND Supplier = '" . addslashes($supplierName) . "'" : "";    // no alias
        $supWhereSJ    = ($level === 'supplier' && $supplierName) ? "AND sj.Supplier = '" . addslashes($supplierName) . "'" : "";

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
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
            WHERE 1=1
        ");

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

        $pipeline = (object) [
            'pi_total'      => $piCounts->pi_total ?? 0,
            'pi_active'     => $piCounts->pi_active ?? 0,
            'pi_has_offer'  => $piCounts->pi_has_offer ?? 0,

            'rfq_total'     => $rfqCounts->rfq_total ?? 0,
            'rfq_pending'   => $rfqCounts->rfq_pending ?? 0,
            'rfq_replied'   => $rfqCounts->rfq_replied ?? 0,

            'quo_total'     => $quoCounts->quo_total ?? 0,
            'quo_draft'     => $quoCounts->quo_draft ?? 0,
            'quo_approved'  => $quoCounts->quo_approved ?? 0,

            'po_total'      => $poCounts->po_total ?? 0,
            'po_draft'      => $poCounts->po_draft ?? 0,
            'po_sent'       => $poCounts->po_sent ?? 0,

            'inv_total'     => $invCounts->inv_total ?? 0,
            'inv_draft'     => $invCounts->inv_draft ?? 0,
            'inv_sent'      => $invCounts->inv_sent ?? 0,

            'sj_total'      => $sjCounts->sj_total ?? 0,
            'sj_draft'      => $sjCounts->sj_draft ?? 0,
            'sj_submitted'  => $sjCounts->sj_submitted ?? 0,
            'sj_received'   => $sjCounts->sj_received ?? 0,
        ];

        // ══════════════════════════════════════════════════════════
        //  FINANCIAL SUMMARY
        // ══════════════════════════════════════════════════════════

        // PO Financial
        $finance = DB::selectOne("
            SELECT
                COALESCE(SUM(CASE WHEN Status = 'Sent' THEN GrandTotal ELSE 0 END), 0) as po_sent_total,
                COALESCE(SUM(GrandTotal), 0) as po_all_total
            FROM (
                SELECT A.ID, A.Status, SUM(B.Total) as GrandTotal
                FROM purchaseorder A
                JOIN purchaseorderitem B ON A.ID = B.IDM
                WHERE 1=1 {$supWhere}
                GROUP BY A.ID, A.Status
            ) sub
        ");

        // Invoice Financial
        $invoiceFinance = DB::selectOne("
            SELECT
                COALESCE(SUM(CASE WHEN Status = 'Sent' THEN GrandTotal ELSE 0 END), 0) as inv_sent_total,
                COALESCE(SUM(GrandTotal), 0) as inv_all_total
            FROM purchaseinvoice
            WHERE 1=1 {$supWherePlain}
        ");

        // ══════════════════════════════════════════════════════════
        //  RECENT DATA (last 10 each)
        // ══════════════════════════════════════════════════════════

        // Recent Purchase Info + Supplier Offer (joined)
        $recentPI = collect(DB::select("
            SELECT
                A.ID,
                A.SW,
                A.TransDate,
                A.Remarks,
                A.Status,
                CONCAT('PI/', A.SWYear, '/', LPAD(A.SWMonth, 2, '0'), '/', LPAD(A.SWOrdinal, 3, '0')) as Code,
                B.ID as OfferID,
                B.Status as OfferStatus,
                B.TransDate as OfferDate
            FROM purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
            ORDER BY A.ID DESC
            LIMIT 10
        "));

        // Recent POs
        $recentPO = collect(DB::select("
            SELECT
                A.ID, A.SW, A.TransDate, A.Supplier, A.Status,
                SUM(B.Total) as GrandTotal
            FROM purchaseorder A
            JOIN purchaseorderitem B ON A.ID = B.IDM
            WHERE 1=1 {$supWhere}
            GROUP BY A.ID, A.SW, A.TransDate, A.Supplier, A.Status
            ORDER BY A.ID DESC
            LIMIT 10
        "));

        // Recent Invoices
        $recentInv = collect(DB::select("
            SELECT ID, SW, TransDate, Supplier, Status, GrandTotal
            FROM purchaseinvoice
            WHERE 1=1 {$supWherePlain}
            ORDER BY ID DESC
            LIMIT 10
        "));

        // Recent Surat Jalan
        $recentSJ = collect(DB::select("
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
            WHERE 1=1 {$supWhereSJ}
            ORDER BY sj.ID DESC
            LIMIT 10
        "));

        // Recent RFQ
        $recentRFQ = collect(DB::select("
            SELECT ID, RefNo, TransDate, Status, Remarks
            FROM requestquotation
            WHERE 1=1 {$supWherePlain}
            ORDER BY ID DESC
            LIMIT 10
        "));

        // Recent Quotation
        $recentQuo = collect(DB::select("
            SELECT ID, RefNo, TransDate, Status, Remarks
            FROM quotation
            WHERE 1=1 {$supWherePlain}
            ORDER BY ID DESC
            LIMIT 10
        "));

        // ══════════════════════════════════════════════════════════
        //  TOP SUPPLIERS (Buyer & Superuser only)
        // ══════════════════════════════════════════════════════════
        $topSuppliers = collect();
        if (in_array($level, ['admin pembelian', 'superuser'])) {
            $topSuppliers = collect(DB::select("
                SELECT
                    sub.Supplier,
                    COUNT(*) as po_count,
                    COALESCE(SUM(sub.GrandTotal), 0) as total_amount
                FROM (
                    SELECT A.ID, A.Supplier, SUM(B.Total) as GrandTotal
                    FROM purchaseorder A
                    JOIN purchaseorderitem B ON A.ID = B.IDM
                    WHERE A.Supplier IS NOT NULL AND A.Supplier != ''
                    GROUP BY A.ID, A.Supplier
                ) sub
                GROUP BY sub.Supplier
                ORDER BY po_count DESC
                LIMIT 5
            "));
        }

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
                sub.month,
                COUNT(*) as total,
                COALESCE(SUM(sub.GrandTotal), 0) as amount
            FROM (
                SELECT
                    A.ID,
                    DATE_FORMAT(A.TransDate, '%Y-%m') as month,
                    SUM(B.Total) as GrandTotal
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
        //  RENDER
        // ══════════════════════════════════════════════════════════
        $returnHTML = view('layouts.InformasiPurchaseInformation.infopurchase', compact(
            'pipeline', 'finance', 'invoiceFinance',
            'recentPO', 'recentInv', 'recentSJ',
            'recentPI', 'recentRFQ', 'recentQuo',
            'monthlyPO', 'topSuppliers', 'level',
            'pendingConfirmSJ'
        ))->render();

        return response()->json(array('success' => true, 'html' => $returnHTML));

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

    public function infodetailPI(Request $request){
        $SW = $request->SW;

        $listuom = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = DB::select("
        SELECT
            A.SW,
            B.TransDate,
            B.Remarks,
            A.`Status`,
            CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code,
            A.ID idPI,
            B.Status StatusOffer,
            B.ID
        FROM
            purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
        WHERE
            A.SW = ?
        ",[$SW]);

        if (!$getHeader) {
            $data = $this->SetReturn(false, "Data Not Found", null, null);
            return response()->json($data, 404);
        }
        $Header = $getHeader[0];

        $items = DB::select("
        SELECT
            A.Photo,
            A.Qty,
            A.Unit,
            B.SW UOM,
            A.Product,
            C.Product ProdChinese,
            A.IDM,
            A.Ordinal,
            C.IDM idSupplierOffer,
            A.Data,
            C.Ordinal OrdSupOffer
        FROM
            `purchaseinquiryitem` A
            LEFT JOIN supplierofferitem C ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
            JOIN unit B ON A.Unit = B.ID
        WHERE
            A.IDM = ?
        ",[$Header->idPI]);

        foreach ($items as $key => $value) {

            // ── Parse PIFiles dari kolom Data ──
            $piRaw = json_decode($value->Data ?? '[]', true) ?? [];
            $items[$key]->PIFiles = array_map(fn($f) => [
                'filename' => $f,
                'url'      => asset('upload/PurchaseInquiry/Data/' . $f),
            ], $piRaw);

            // ── Detail supplier ──
            $getDetail = DB::select("
                SELECT
                    A.Ordinal,
                    A.Supplier,
                    A.Photo     AS PhotoChinese,
                    A.Price,
                    A.Note,
                    A.Data      AS DataChinese,
                    A.LinkID,
                    A.LinkOrd,
                    B.SW        AS Kurs
                FROM
                    supplierofferitemdetail A
                    JOIN unit B ON A.Currency = B.ID
                WHERE
                    A.LinkID  = ?
                    AND A.LinkOrd = ?
            ", [$value->idSupplierOffer, $value->OrdSupOffer]);

            $items[$key]->Detail = $getDetail ?: [];

            // ── Parse SupFiles dari DataChinese tiap detail ──
            foreach ($items[$key]->Detail as $dk => $detail) {
                $supRaw = json_decode($detail->DataChinese ?? '[]', true) ?? [];
                $items[$key]->Detail[$dk]->SupFiles = array_map(fn($f) => [
                    'filename' => $f,
                    'url'      => asset('upload/SupplierOffer/Data/' . $f),
                ], $supRaw);
            }
        }        

        $returnHTML = view('layouts.InformasiPurchaseInformation.layoutinfopi',compact('Header','items'))->render();
        return response()->json(array('success' => true, 'html' => $returnHTML, 'data' => $getHeader));        
    }

    public function printPI(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = DB::select("
        SELECT
            A.SW,
            B.TransDate,
            B.Remarks,
            B.`Status`,
            CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code,
            A.ID idPI,
            B.Status StatusOffer,
            B.ID
        FROM
            purchaseinquiry A
            LEFT JOIN supplieroffer B ON A.SW = B.RefNo
        WHERE
            A.SW = ?
        ",[$id_purchaseinquiry]);

        if (!$getHeader) {
            $data = $this->SetReturn(false, "Data Not Found", null, null);
            return response()->json($data, 404);
        }
        $Header = $getHeader[0];

        $items = DB::select("
        SELECT
            A.Photo,
            A.Qty,
            A.Unit,
            B.SW UOM,
            A.Product,
            C.Product ProdChinese,
            A.IDM,
            A.Ordinal,
            C.IDM idSupplierOffer,
            A.Data,
            C.Ordinal OrdSupOffer
        FROM
            `purchaseinquiryitem` A
            LEFT JOIN supplierofferitem C ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
            JOIN unit B ON A.Unit = B.ID
        WHERE
            A.IDM = ?
        ",[$Header->idPI]);
        
        foreach ($items as $key => $value) {
            $getDetail = DB::select("
                SELECT
                    A.Ordinal,
                    A.Supplier,
                    A.Photo PhotoChinese,
                    A.Currency,
                    A.Price,
                    A.Note,
                    A.Data DataChinese,
                    A.LinkID,
                    A.LinkOrd,
                    B.SW Kurs
                FROM
                    `supplierofferitemdetail` A
                    JOIN unit B ON A.Currency = B.ID
                WHERE
                    LinkID = '$value->idSupplierOffer'
                    AND LinkOrd = '$value->OrdSupOffer'
            ");

            if ($getDetail) {
                $items[$key]->Detail = $getDetail;
            }else{
                $items[$key]->Detail = [];
            }
        }

        return view('layouts.InformasiPurchaseInformation.cetakPI',compact('items','listuom','Header','listcurrency'));
    }

}