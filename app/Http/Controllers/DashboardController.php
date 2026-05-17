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