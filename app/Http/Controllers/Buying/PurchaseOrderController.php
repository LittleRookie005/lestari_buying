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

class PurchaseOrderController extends Controller{
    private function SetReturn($success,$message,$data,$error){
        $data_return = [
            "success"=>$success,
            "message"=>$message,
            "data"=>$data,
            "error"=>$error
        ];
        return $data_return;
    }

    // ── LIST ──────────────────────────────────────────────────────
    public function index(Request $request){
        $dataRFI = DB::select("
            SELECT
                A.SW,
                A.TransDate,
                D.Remarks,
                D.`Status`,
                CONCAT('RFQ/',SWYear,'/',LPAD(SWMonth,2,'0'),'/',LPAD(SWOrdinal,3,'0')) Code
            FROM
                purchaseinquiry A
                JOIN supplieroffer B ON A.SW = B.RefNo
                JOIN requestquotation C ON B.RefNo = C.RefNo
                LEFT JOIN quotation D ON C.RefNo = D.RefNo
            WHERE
                A.Active = 'P'
                AND B.Active = 'P'
                AND C.Active = 'P'
            ORDER BY
                C.TransDate DESC
        ");

        return view('Buying.Quotation.index',compact('dataRFI'));
    }


}