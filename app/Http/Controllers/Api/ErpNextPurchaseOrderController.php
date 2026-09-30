<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * ErpNextPurchaseOrderController — API read-only untuk ERPNext (lokal)
 * menarik data Purchase Order dari web ini.
 *
 * Routes (routes/api.php, middleware api.key):
 *   GET /api/erpnext/purchase-orders           list PO (filter: status, q, date_from, date_to, page, per_page)
 *   GET /api/erpnext/purchase-orders/{id}      header + items PO
 *
 * Auth: header `X-API-Key: <ERPNEXT_API_KEY>`.
 */
class ErpNextPurchaseOrderController extends Controller
{
    // ── List PO ────────────────────────────────────────────────
    public function index(Request $request)
    {
        $status   = trim((string) $request->get('status', ''));
        $q        = trim((string) $request->get('q', ''));
        $dateFrom = trim((string) $request->get('date_from', ''));
        $dateTo   = trim((string) $request->get('date_to', ''));
        $perPage  = max(1, min(200, (int) $request->get('per_page', 50)));
        $page     = max(1, (int) $request->get('page', 1));

        $where  = ["PO.Active <> 'C'"];
        $params = [];

        if ($status !== '') {
            $where[]  = 'PO.Status = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $where[]  = '(PO.SW LIKE ? OR PO.Supplier LIKE ?)';
            $params[] = "%{$q}%";
            $params[] = "%{$q}%";
        }
        if ($dateFrom !== '') {
            $where[]  = 'PO.TransDate >= ?';
            $params[] = $dateFrom;
        }
        if ($dateTo !== '') {
            $where[]  = 'PO.TransDate <= ?';
            $params[] = $dateTo;
        }

        $whereSql = implode(' AND ', $where);

        $total = (int) DB::selectOne("
            SELECT COUNT(*) total FROM purchaseorder PO WHERE {$whereSql}
        ", $params)->total;

        $offset = ($page - 1) * $perPage;

        $rows = DB::select("
            SELECT
                PO.ID                                       id,
                PO.SW                                       code,
                DATE_FORMAT(PO.TransDate, '%Y-%m-%d')       trans_date,
                DATE_FORMAT(PO.DeliveryDate, '%Y-%m-%d')    delivery_date,
                IFNULL(PO.Supplier, '')                     supplier,
                IFNULL(UC.SW, '')                           currency,
                PO.ExchangeRate                             exchange_rate,
                IFNULL(PT.DescriptionEN, '')                payment_term,
                PO.Status                                   status,
                IFNULL(PO.Type, '')                         type,
                IFNULL(PO.UserName, '')                     created_by,
                DATE_FORMAT(PO.EntryDate, '%Y-%m-%d %H:%i:%s') entry_date,
                COUNT(POI.Ordinal)                          total_item,
                IFNULL(SUM(POI.Qty), 0)                     total_qty,
                IFNULL(SUM(POI.Total), 0)                   grand_total
            FROM
                purchaseorder PO
                LEFT JOIN purchaseorderitem POI ON PO.ID = POI.IDM
                LEFT JOIN unit UC               ON PO.Currency = UC.ID
                LEFT JOIN paymenttermm PT       ON PO.PaymentTerm = PT.ID
            WHERE {$whereSql}
            GROUP BY PO.ID
            ORDER BY PO.ID DESC
            LIMIT {$perPage} OFFSET {$offset}
        ", $params);

        $data = array_map(function ($r) {
            $r->exchange_rate = $r->exchange_rate !== null ? (float) $r->exchange_rate : null;
            $r->total_item    = (int) $r->total_item;
            $r->total_qty     = (float) $r->total_qty;
            $r->grand_total   = (float) $r->grand_total;
            return $r;
        }, $rows);

        return response()->json([
            'success' => true,
            'data'    => $data,
            'meta'    => [
                'page'      => $page,
                'per_page'  => $perPage,
                'total'     => $total,
                'last_page' => (int) ceil($total / $perPage),
            ],
        ]);
    }

    // ── Detail PO: header + items ──────────────────────────────
    public function show($id)
    {
        $header = DB::selectOne("
            SELECT
                PO.ID                                       id,
                PO.SW                                       code,
                DATE_FORMAT(PO.TransDate, '%Y-%m-%d')       trans_date,
                DATE_FORMAT(PO.DeliveryDate, '%Y-%m-%d')    delivery_date,
                IFNULL(PO.Supplier, '')                     supplier,
                IFNULL(UC.SW, '')                           currency,
                PO.ExchangeRate                             exchange_rate,
                IFNULL(PT.DescriptionEN, '')                payment_term,
                IFNULL(PO.Remarks, '')                      remarks,
                PO.Status                                   status,
                IFNULL(PO.Type, '')                         type,
                IFNULL(PO.ReqTechnician, '')                req_technician,
                IFNULL(PO.ApprovedBy, '')                   approved_by,
                IFNULL(PO.UserName, '')                     created_by,
                DATE_FORMAT(PO.EntryDate, '%Y-%m-%d %H:%i:%s') entry_date
            FROM
                purchaseorder PO
                LEFT JOIN unit UC         ON PO.Currency = UC.ID
                LEFT JOIN paymenttermm PT ON PO.PaymentTerm = PT.ID
            WHERE
                PO.ID = ? AND PO.Active <> 'C'
        ", [$id]);

        if (!$header) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase Order not found',
            ], 404);
        }

        $header->exchange_rate = $header->exchange_rate !== null ? (float) $header->exchange_rate : null;

        $items = DB::select("
            SELECT
                POI.Ordinal                 ordinal,
                POI.Product                 product,
                IFNULL(POI.ProductChinese, '') product_chinese,
                POI.Qty                     qty,
                IFNULL(UU.SW, '')           uom,
                POI.Price                   price,
                IFNULL(UC.SW, '')           currency,
                POI.Total                   total,
                IFNULL(POI.Supplier, '')    supplier,
                IFNULL(POI.Note, '')        note,
                PII.Photo                   photo
            FROM
                purchaseorderitem POI
                LEFT JOIN unit UC                     ON POI.Currency = UC.ID
                LEFT JOIN unit UU                     ON POI.Unit = UU.ID
                LEFT JOIN quotationitem QI            ON POI.LinkID = QI.IDM AND POI.LinkOrd = QI.Ordinal
                LEFT JOIN requestquotationitem RFQI   ON QI.LinkID  = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                LEFT JOIN supplierofferitem SOI       ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                LEFT JOIN purchaseinquiryitem PII     ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
            WHERE
                POI.IDM = ?
            ORDER BY
                POI.Ordinal
        ", [$id]);

        $photoBase  = rtrim(asset('upload/PurchaseInquiry/Photo'), '/') . '/';
        $grandTotal = 0;

        $items = array_map(function ($it) use ($photoBase, &$grandTotal) {
            $it->ordinal   = (int) $it->ordinal;
            $it->qty       = (float) $it->qty;
            $it->price     = (float) $it->price;
            $it->total     = (float) $it->total;
            $it->photo_url = $it->photo ? $photoBase . $it->photo : null;
            unset($it->photo);
            $grandTotal += $it->total;
            return $it;
        }, $items);

        $header->total_item  = count($items);
        $header->grand_total = $grandTotal;
        $header->items       = $items;

        return response()->json([
            'success' => true,
            'data'    => $header,
        ]);
    }
}
