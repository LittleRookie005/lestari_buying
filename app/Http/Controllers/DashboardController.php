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


    // public function infopurchaseinformation(){
 
    //     // ── Determine user level ─────────────────────────────────
    //     $user = auth()->user();

    //     $level = strtolower(session('LevelUser')); // 'buyer', 'supplier', 'superuser'
    //     $supplierName = $user->Supplier ?? null; // For supplier-level filtering
 
    //     // ── Pipeline Counts ──────────────────────────────────────
    //     // Supplier only sees their own data; Buyer & Superuser see all
    //     if ($level === 'supplier') {
    //         $pipeline = (object) [
    //             'offer_total'     => DB::table('supplieroffer')->count(),
    //             'offer_active'    => DB::table('supplieroffer')->where('Status', 'Active')->count(),
 
    //             'rfq_total'       => DB::table('requestquotation')->count(),
    //             'rfq_pending'     => DB::table('requestquotation')->where('Status', 'Pending')->count(),
    //             'rfq_replied'     => DB::table('requestquotation')->where('Status', 'Replied')->count(),
 
    //             'quo_total'       => DB::table('quotation')->count(),
    //             'quo_draft'       => DB::table('quotation')->where('Status', 'Draft')->count(),
    //             'quo_approved'    => DB::table('quotation')->where('Status', 'Approved')->count(),
 
    //             'po_total'        => DB::table('purchaseorder')->count(),
    //             'po_draft'        => DB::table('purchaseorder')->where('Status', 'Draft')->count(),
    //             'po_sent'         => DB::table('purchaseorder')->where('Status', 'Sent')->count(),
 
    //             'inv_total'       => DB::table('purchaseinvoice')->count(),
    //             'inv_draft'       => DB::table('purchaseinvoice')->where('Status', 'Draft')->count(),
    //             'inv_sent'        => DB::table('purchaseinvoice')->where('Status', 'Sent')->count(),
 
    //             'sj_total'        => DB::table('surat_jalan')->count(),
    //             'sj_draft'        => DB::table('surat_jalan')->where('Status', 'Draft')->count(),
    //             'sj_submitted'    => DB::table('surat_jalan')->where('Status', 'Submitted')->count(),
    //             'sj_received'     => DB::table('surat_jalan')->where('Status', 'Received')->count(),
    //         ];
    //     } else {
    //         // Buyer & Superuser see all
    //         $pipeline = (object) [
    //             'offer_total'     => DB::table('supplieroffer')->count(),
    //             'offer_active'    => DB::table('supplieroffer')->where('Status', 'Active')->count(),
 
    //             'rfq_total'       => DB::table('requestquotation')->count(),
    //             'rfq_pending'     => DB::table('requestquotation')->where('Status', 'Pending')->count(),
    //             'rfq_replied'     => DB::table('requestquotation')->where('Status', 'Replied')->count(),
 
    //             'quo_total'       => DB::table('quotation')->count(),
    //             'quo_draft'       => DB::table('quotation')->where('Status', 'Draft')->count(),
    //             'quo_approved'    => DB::table('quotation')->where('Status', 'Approved')->count(),
 
    //             'po_total'        => DB::table('purchaseorder')->count(),
    //             'po_draft'        => DB::table('purchaseorder')->where('Status', 'Draft')->count(),
    //             'po_sent'         => DB::table('purchaseorder')->where('Status', 'Sent')->count(),
 
    //             'inv_total'       => DB::table('purchaseinvoice')->count(),
    //             'inv_draft'       => DB::table('purchaseinvoice')->where('Status', 'Draft')->count(),
    //             'inv_sent'        => DB::table('purchaseinvoice')->where('Status', 'Sent')->count(),
 
    //             'sj_total'        => DB::table('surat_jalan')->count(),
    //             'sj_draft'        => DB::table('surat_jalan')->where('Status', 'Draft')->count(),
    //             'sj_submitted'    => DB::table('surat_jalan')->where('Status', 'Submitted')->count(),
    //             'sj_received'     => DB::table('surat_jalan')->where('Status', 'Received')->count(),
    //         ];
    //     }
 
    //     // ── Financial Summary (from PO) ──────────────────────────
    //     $supplierCondition = ($level === 'supplier') ? "AND A.Supplier = '" . addslashes($supplierName) . "'" : "";
 
    //     $finance = DB::selectOne("
    //         SELECT
    //             COALESCE(SUM(CASE WHEN Status = 'Sent' THEN GrandTotal ELSE 0 END), 0) as po_sent_total,
    //             COALESCE(SUM(GrandTotal), 0) as po_all_total
    //         FROM (
    //             SELECT A.ID, A.Status, SUM(B.Total) as GrandTotal
    //             FROM purchaseorder A
    //             JOIN purchaseorderitem B ON A.ID = B.IDM
    //             -- WHERE 1=1 {$supplierCondition}
    //             GROUP BY A.ID, A.Status
    //         ) sub
    //     ");
 
    //     $invoiceQuery = DB::table('purchaseinvoice')
    //         ->selectRaw("
    //             COALESCE(SUM(CASE WHEN Status = 'Sent' THEN GrandTotal ELSE 0 END), 0) as inv_sent_total,
    //             COALESCE(SUM(GrandTotal), 0) as inv_all_total
    //         ");
    //     if ($level === 'supplier') {
    //         $invoiceQuery->where('Supplier', $supplierName);
    //     }
    //     $invoiceFinance = $invoiceQuery->first();
 
    //     // ── Recent POs (last 10) ─────────────────────────────────
    //     $recentPO = collect(DB::select("
    //         SELECT
    //             A.ID, A.SW, A.TransDate, A.Supplier, A.Status, B.Currency,
    //             SUM(B.Total) as GrandTotal
    //         FROM purchaseorder A
    //         JOIN purchaseorderitem B ON A.ID = B.IDM
    //         -- WHERE 1=1 {$supplierCondition}
    //         GROUP BY A.ID, A.SW, A.TransDate, A.Supplier, A.Status, B.Currency
    //         ORDER BY A.ID DESC
    //         LIMIT 10
    //     "));
 
    //     // ── Recent Invoices (last 10) ────────────────────────────
    //     $recentInvQuery = DB::table('purchaseinvoice')->orderByDesc('ID')->limit(10);
    //     if ($level === 'supplier') {
    //         $recentInvQuery->where('Supplier', $supplierName);
    //     }
    //     $recentInv = $recentInvQuery->get(['ID', 'SW', 'TransDate', 'Supplier', 'Status', 'GrandTotal']);
 
    //     // ── Recent SJ (last 10) ──────────────────────────────────
    //     $recentSJQuery = DB::table('surat_jalan as sj')
    //         ->leftJoin(DB::raw('(
    //             SELECT IDM, COUNT(*) as TotalItem, SUM(Qty) as TotalQty
    //             FROM surat_jalan_item GROUP BY IDM
    //         ) as d'), 'd.IDM', '=', 'sj.ID')
    //         ->select('sj.*', 'd.TotalItem', 'd.TotalQty')
    //         ->orderByDesc('sj.ID')
    //         ->limit(10);
    //     if ($level === 'supplier') {
    //         $recentSJQuery->where('sj.Supplier', $supplierName);
    //     }
    //     $recentSJ = $recentSJQuery->get();
 
    //     // ── Monthly PO Trend (last 6 months) ─────────────────────
    //     $monthlyPO = collect(DB::select("
    //         SELECT
    //             sub.month,
    //             COUNT(*) as total,
    //             COALESCE(SUM(sub.GrandTotal), 0) as amount
    //         FROM (
    //             SELECT
    //                 A.ID,
    //                 DATE_FORMAT(A.TransDate, '%Y-%m') as month,
    //                 SUM(B.Total) as GrandTotal
    //             FROM purchaseorder A
    //             JOIN purchaseorderitem B ON A.ID = B.IDM
    //             WHERE A.TransDate >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    //             {$supplierCondition}
    //             GROUP BY A.ID, DATE_FORMAT(A.TransDate, '%Y-%m')
    //         ) sub
    //         GROUP BY sub.month
    //         ORDER BY sub.month ASC
    //     "));
 
    //     // ── Top Suppliers (by PO count, top 5) ───────────────────
    //     $topSuppliers = collect(DB::select("
    //         SELECT
    //             sub.Supplier,
    //             COUNT(*) as po_count,
    //             COALESCE(SUM(sub.GrandTotal), 0) as total_amount
    //         FROM (
    //             SELECT
    //                 A.ID,
    //                 A.Supplier,
    //                 SUM(B.Total) as GrandTotal
    //             FROM purchaseorder A
    //             JOIN purchaseorderitem B ON A.ID = B.IDM
    //             WHERE A.Supplier IS NOT NULL AND A.Supplier != ''
    //             {$supplierCondition}
    //             GROUP BY A.ID, A.Supplier
    //         ) sub
    //         GROUP BY sub.Supplier
    //         ORDER BY po_count DESC
    //         LIMIT 5
    //     "));
 
    //     // ── Pending SJ Confirmations (for Buyer & Superuser) ─────
    //     $pendingConfirmSJ = collect();
    //     if (in_array($level, ['buyer', 'superuser'])) {
    //         $pendingConfirmSJ = DB::table('surat_jalan as sj')
    //             ->leftJoin(DB::raw('(
    //                 SELECT IDM, COUNT(*) as TotalItem, SUM(Qty) as TotalQty
    //                 FROM surat_jalan_item GROUP BY IDM
    //             ) as d'), 'd.IDM', '=', 'sj.ID')
    //             ->select('sj.*', 'd.TotalItem', 'd.TotalQty')
    //             ->where('sj.Status', 'Submitted')
    //             ->orderByDesc('sj.ID')
    //             ->limit(10)
    //             ->get();
    //     }
 
    //     $returnHTML = view('layouts.InformasiPurchaseInformation.infopurchase', compact(
    //         'pipeline', 'finance', 'invoiceFinance',
    //         'recentPO', 'recentInv', 'recentSJ',
    //         'monthlyPO', 'topSuppliers', 'level',
    //         'pendingConfirmSJ'
    //     ))->render();
 
    //     return response()->json(array('success' => true, 'html' => $returnHTML));
 
    // }

    public function infopurchaseinformation(){
        $getData = DB::select("
        SELECT
            ID, TransDate, UserName, SW, Remarks, `Status`, CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code
        FROM
            purchaseinquiry 
        WHERE
            `Status` <> 'Rejected'
        ORDER BY
            TransDate
        ");

        $returnHTML = view('layouts.InformasiPurchaseInformation.infopurchaseinformation',compact('getData'))->render();
        return response()->json(array('success' => true, 'html' => $returnHTML, 'data' => $getData));
    }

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