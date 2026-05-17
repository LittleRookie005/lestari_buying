<?php

namespace App\Http\Controllers\Buying;

use App\Mail\GeneralMail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
// use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\DB as FacadesDB;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

use App\Models\erp\purchaseinquiry;
use App\Models\erp\purchaseinquiryitem;

use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;

class RequestQuotationController extends Controller{
    private function SetReturn($success,$message,$data,$error){
        $data_return = [
            "success"=>$success,
            "message"=>$message,
            "data"=>$data,
            "error"=>$error
        ];
        return $data_return;
    }

    public function index(){
        $tanggal = date('Y-m-d');

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $dataRFI = FacadesDB::select("
        SELECT
            A.SW,
            A.TransDate,
            C.Remarks,
            C.`Status`,
            CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code
        FROM
            purchaseinquiry A
            JOIN supplieroffer B ON A.SW = B.RefNo
            LEFT JOIN requestquotation C ON A.Sw = C.RefNo
        WHERE
            A.Status IN ('Offer Submitted')
        ");

        return view('Buying.RequestQuotation.index',compact('tanggal','listuom','dataRFI'));
    }

    public function show(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("
        SELECT
            A.SW,
            DATE_FORMAT(IFNULL(C.TransDate, CURDATE()), '%d %M %Y') TransDate,
            IFNULL(C.Remarks, '-') Remarks,
            IFNULL(A.`Status`, C.`Status`) Status,
            CONCAT('PI/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code,
            A.ID idPI,
            B.Status StatusOffer,
            B.ID idSO,
            C.ID idRFQ
        FROM
            purchaseinquiry A
            JOIN supplieroffer B ON A.SW = B.RefNo
            LEFT JOIN requestquotation C ON A.SW = C.RefNo
        WHERE
            A.SW = ?
        ",[$id_purchaseinquiry]);

        if (!$getHeader) {
            $data = $this->SetReturn(false, "Data Not Found", null, null);
            return response()->json($data, 404);
        }
        $Header = $getHeader[0];

        $items = FacadesDB::select("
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
            JOIN supplierofferitem C ON A.IDM = C.LinkID AND A.Ordinal = C.LinkOrd
            JOIN unit B ON A.Unit = B.ID
        WHERE
            A.IDM = ?
        ",[$Header->idPI]);
        
        $countDetails = 0;
        foreach ($items as $key => $value) {
            $getDetail = FacadesDB::select("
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
                    LinkID = ?
                    AND LinkOrd = ?
            ", [$value->idSupplierOffer, $value->OrdSupOffer]);

            if ($getDetail) {
                $items[$key]->Detail = $getDetail;
                $countDetails += count($getDetail);
                $items[$key]->CountOffers = count($getDetail);

                // ── Tandai harga termurah ──
                $minPrice = min(array_map(fn($d) => (float)$d->Price, $getDetail));
                foreach ($items[$key]->Detail as $dk => $detail) {
                    $items[$key]->Detail[$dk]->IsCheapest = ((float)$detail->Price === $minPrice);
                }                
            }else{
                $items[$key]->Detail = [];
                $items[$key]->CountOffers = 0;
            }
        }
        // dd($items);
        $countItems = count($items);

        $jsData = collect($items)->flatMap(function($item) {
            return collect($item->Detail)->mapWithKeys(function($detail) use ($item) {
                return [
                    $item->Ordinal . '-' . $detail->Ordinal => [
                        'item'      => (int) $item->Ordinal,
                        'produk'    => $item->Product,
                        'chinese'   => $item->ProdChinese,
                        'qty'       => (float) $item->Qty,
                        'qty_original'   => (float) $item->Qty,
                        'uom'       => $item->UOM,
                        'supplier'  => $detail->Supplier,
                        'cur'       => $detail->Kurs,
                        'harga'     => number_format($detail->Price, 2),
                        'harga_raw' => (float) $detail->Price,
                        'price_original' => (float) $detail->Price,
                        'linkID'    => (int) ($detail->LinkID ?? 0),
                        'linkOrd'   => (int) ($detail->LinkOrd ?? 0),
                        'detailOrd' => (int) $detail->Ordinal,
                    ]
                ];
            });
        })->all();        

        $returnHTML = view('Buying.RequestQuotation.show',compact('Header','items','listuom','listcurrency','countItems','countDetails','jsData'))->render();

        $data_return = [
            'html' => $returnHTML,
        ];

        $data = $this->SetReturn(true, "Success", $data_return, null);
        return response()->json($data, 200);
    }

}