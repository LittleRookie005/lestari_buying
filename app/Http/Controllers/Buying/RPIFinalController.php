<?php

namespace App\Http\Controllers\Buying;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB as FacadesDB;

use App\Mail\GeneralMail;
use Illuminate\Support\Facades\Mail;

use App\Helpers\StatusTracker;

class RPIFinalController extends Controller{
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
        $today = date('Y-m-d');

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $dataRFI = FacadesDB::select("
            SELECT
                A.SW,
                A.TransDate,
                C.Remarks,
                C.`Status`,
                C.TransDate TransDateFinal,
                CONCAT(
                    'RPI ', 
                    LPAD( DAY ( CASE WHEN C.ID IS NOT NULL THEN C.TransDate ELSE A.TransDate END ), 2, '0' ), 
                    '/', 
                    LPAD( CASE WHEN C.ID IS NOT NULL THEN MONTH ( C.TransDate ) ELSE A.SWMonth END, 2, '0' ), 
                    '/', 
                    A.SWYear, '/', 
                    LPAD( A.SWOrdinal, 3, '0' ),
                    CASE WHEN C.ID IS NOT NULL THEN ' - F' ELSE '' END 
                    ) Code
            FROM
                purchaseinquiry A
                JOIN supplieroffer B ON A.SW = B.RefNo
                LEFT JOIN rpifinal C ON A.Sw = C.RefNo 
            WHERE
                A.Active = 'P' 
                AND B.Active = 'P' 
            ORDER BY
            A.ID DESC,
            C.ID DESC,
            C.TransDate DESC,
            B.TransDate DESC
        ");   

        return view('Buying.RPIFinal.index',compact('today','listuom','dataRFI'));
    }

    public function show(Request $request){
        $id_purchaseinquiry = $request->id_purchaseinquiry;

        $listuom = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'U'");
        $listcurrency = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");

        $getHeader = FacadesDB::select("
        SELECT
            A.SW,
            DATE_FORMAT(IFNULL(C.TransDate, CURDATE()), '%d %M %Y') TransDate,
            C.Remarks Remarks,
            C.`Status` Status,
            CONCAT(
                'RPI ', 
                LPAD( DAY ( CASE WHEN C.ID IS NOT NULL THEN C.TransDate ELSE A.TransDate END ), 2, '0' ), 
                '/', 
                LPAD( CASE WHEN C.ID IS NOT NULL THEN MONTH ( C.TransDate ) ELSE A.SWMonth END, 2, '0' ), 
                '/', 
                A.SWYear, '/', 
                LPAD( A.SWOrdinal, 3, '0' ),
                CASE WHEN C.ID IS NOT NULL THEN ' - F' ELSE '' END 
            ) Code,
            A.ID idPI,
            B.Status StatusOffer,
            B.ID idSO,
            C.ID idRPIF
        FROM
            purchaseinquiry A
            JOIN supplieroffer B ON A.SW = B.RefNo
            LEFT JOIN rpifinal C ON A.SW = C.RefNo
        WHERE
            A.SW = ?
            AND A.Active = 'P'
            AND B.Active = 'P'
        ",[$id_purchaseinquiry]);
        // dd($getHeader);

        if (!$getHeader) {
            // $data = $this->SetReturn(false, "Data Not Found", null, null);
            $data = $this->SetReturn(false, __('messages.data_not_found'), null, null);
            return response()->json($data, 404);
        }
        $Header = $getHeader[0];

        // $mode = match($Header->Status) {
        //     'Draft' => 'view',
        //     'Submitted' => 'submitted',
        //     default => 'create',
        // };        

        $mode = match (true) {
            empty($Header->Status) => 'create',
            $Header->Status === 'Draft' => 'view',
            default => 'submitted',
        };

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

                $minPrice = min(array_map(fn($d) => (float)$d->Price, $getDetail));
                foreach ($items[$key]->Detail as $dk => $detail) {
                    $items[$key]->Detail[$dk]->IsCheapest = ((float)$detail->Price === $minPrice);
                }                
            }else{
                $items[$key]->Detail = [];
                $items[$key]->CountOffers = 0;
            }
        }

        $countItems = count($items);

        // Retrieve saved RPI Final selections
        // $savedSelections = [];
        // if ($Header->idRPIF) {
        //     $rows = FacadesDB::select("
        //         SELECT 
        //             R.LinkOrd,
        //             R.LinkDetail,
        //             R.Qty,
        //             R.Price,
        //             R.Supplier,
        //             R.Product,
        //             R.ProductChinese,
        //             UC.SW  AS CurrencySW,
        //             UU.SW  AS UnitSW
        //         FROM rpifinalitem R
        //         JOIN unit UC ON R.Currency = UC.ID
        //         JOIN unit UU ON R.Unit     = UU.ID
        //         WHERE R.IDM = ?
        //         ORDER BY R.Ordinal
        //     ", [$Header->idRPIF]);

        //     foreach ($rows as $r) {
        //         $savedSelections["{$r->LinkOrd}-{$r->LinkDetail}"] = [
        //             'Qty'           => $r->Qty,
        //             'Price'         => $r->Price,
        //             'Supplier'      => $r->Supplier,
        //             'Product'       => $r->Product,
        //             'ProductChinese'=> $r->ProductChinese,
        //             'Currency'      => $r->CurrencySW,
        //             'UOM'           => $r->UnitSW,
        //         ];
        //     }
        // }       

        // $jsData = collect($items)->flatMap(function($item) {
        //     return collect($item->Detail)->mapWithKeys(function($detail) use ($item) {
        //         return [
        //             $item->Ordinal . '-' . $detail->Ordinal => [
        //                 'item'      => (int) $item->Ordinal,
        //                 'product_name' => $item->Product,
        //                 'chinese_name' => $item->ProdChinese,
        //                 'qty'       => (float) $item->Qty,
        //                 'qty_original'   => (float) $item->Qty,
        //                 'uom'       => $item->UOM,
        //                 'supplier'  => $detail->Supplier,
        //                 'cur'       => $detail->Kurs,
        //                 'price_fmt'    => number_format($detail->Price, 2),
        //                 'price_raw'    => (float) $detail->Price,
        //                 'price_original' => (float) $detail->Price,
        //                 'linkID'    => (int) ($detail->LinkID ?? 0),
        //                 'linkOrd'   => (int) ($detail->LinkOrd ?? 0),
        //                 'detailOrd' => (int) $detail->Ordinal,
        //             ]
        //         ];
        //     });
        // })->all();        

        // ── Build savedSelections ──
        $savedSelections = [];
        if ($Header->idRPIF) {
            $rows = FacadesDB::select("
                SELECT 
                    R.LinkOrd,
                    R.LinkDetail,
                    R.Qty,
                    R.Price,
                    R.Supplier,
                    R.Product,
                    R.ProductChinese,
                    UC.SW AS CurrencySW,
                    UU.SW AS UnitSW
                FROM rpifinalitem R
                JOIN unit UC ON R.Currency = UC.ID
                JOIN unit UU ON R.Unit = UU.ID
                WHERE R.IDM = ?
                ORDER BY R.Ordinal
            ", [$Header->idRPIF]);

            foreach ($rows as $r) {
                // Key: "LinkOrd-LinkDetail" → cocok dengan OrdSupOffer + detail Ordinal asli
                $savedSelections["{$r->LinkOrd}-{$r->LinkDetail}"] = [
                    'Qty'            => $r->Qty,
                    'Price'          => $r->Price,
                    'Supplier'       => $r->Supplier,
                    'Product'        => $r->Product,
                    'ProductChinese' => $r->ProductChinese,
                    'Currency'       => $r->CurrencySW,
                    'UOM'            => $r->UnitSW,
                ];
            }
        }

        // ── Filter & renumber untuk Draft/Submitted (sudah pernah save) ──
        if ($Header->idRPIF && in_array($Header->Status, ['Submitted'])) {

            // 1. Filter detail per item: hanya yang ada di rpifinalitem
            foreach ($items as $key => $value) {
                $items[$key]->Detail = array_values(array_filter(
                    $items[$key]->Detail,
                    fn($d) => isset($savedSelections["{$value->OrdSupOffer}-{$d->Ordinal}"])
                ));
                $items[$key]->CountOffers = count($items[$key]->Detail);
            }

            // 2. Filter item yang semua detail-nya terhapus
            $items = array_values(array_filter(
                $items,
                fn($item) => count($item->Detail) > 0
            ));

            // 3. Simpan OriginalOrdinal sebelum renumber (untuk remap savedSelections)
            foreach ($items as $i => $item) {
                $items[$i]->OriginalOrdinal = $item->Ordinal;
                foreach ($item->Detail as $j => $detail) {
                    $items[$i]->Detail[$j]->OriginalOrdinal = $detail->Ordinal;
                }
            }

            // 4. Renumber
            foreach ($items as $i => $item) {
                $items[$i]->Ordinal = $i + 1;
                foreach ($item->Detail as $j => $detail) {
                    $items[$i]->Detail[$j]->Ordinal = $j + 1;
                }
            }

            $countItems = count($items);

            // 5. Remap savedSelections ke key ordinal baru
            $remappedSaved = [];
            foreach ($items as $item) {
                foreach ($item->Detail as $detail) {
                    $oldKey = "{$item->OrdSupOffer}-{$detail->OriginalOrdinal}";
                    if (isset($savedSelections[$oldKey])) {
                        $newKey = "{$item->Ordinal}-{$detail->Ordinal}";
                        $remappedSaved[$newKey] = $savedSelections[$oldKey];
                    }
                }
            }
            $savedSelections = $remappedSaved;
        }

        // ── Build jsData ──
        $jsData = collect($items)->flatMap(function($item) {
            return collect($item->Detail)->mapWithKeys(function($detail) use ($item) {
                return [
                    $item->Ordinal . '-' . $detail->Ordinal => [
                        'item'           => (int) $item->Ordinal,
                        'product_name'   => $item->Product,
                        'chinese_name'   => $item->ProdChinese,
                        'qty'            => (float) $item->Qty,
                        'qty_original'   => (float) $item->Qty,
                        'uom'            => $item->UOM,
                        'supplier'       => $detail->Supplier,
                        'cur'            => $detail->Kurs,
                        'price_fmt'      => number_format($detail->Price, 2),
                        'price_raw'      => (float) $detail->Price,
                        'price_original' => (float) $detail->Price,
                        'linkID'         => (int) ($detail->LinkID ?? 0),
                        'linkOrd'        => (int) ($detail->LinkOrd ?? 0),
                        'detailOrd'      => (int) $detail->Ordinal,
                    ]
                ];
            });
        })->all();        

        $returnHTML = view('Buying.RPIFinal.show', compact(
            'Header','items','listuom','listcurrency','countItems','countDetails','jsData', 'savedSelections','mode'
        ))->render();
 
        return response()->json($this->SetReturn(true, __('messages.success'), [
            'html'   => $returnHTML,
            'items'  => $items,
            'header' => $Header,
        ], null), 200);        
    }

    // ── Save Draft / Update Draft ────────────────────────────────
    public function store(Request $request){
        $payload = $request->json()->all();
        $idPI    = $payload['id_purchaseinquiry'];
        $remarks = $payload['remarks'] ?? null;

        DB::beginTransaction();
        try {
            $existing = DB::table('rpifinal')->where('RefNo', $idPI)->first();

            if ($existing) {
                if ($existing->Status !== 'Submitted') {
                    DB::table('rpifinal')
                        ->where('ID', $existing->ID)
                        ->update([
                            'TransDate' => now()->toDateString(),
                            'Remarks'   => $remarks
                        ]);
                }
                $idRPIF = $existing->ID;
                DB::table('rpifinalitem')->where('IDM', $idRPIF)->delete();
            } else {
                $idRPIF = DB::table('rpifinal')->insertGetId([
                    'RefNo'     => $idPI,
                    'UserName'  => session('UserEntry'),
                    'TransDate' => now()->toDateString(),
                    'Status'    => 'Draft',
                    'Active'    => 'A',
                    'Remarks'   => $remarks
                ]);
            }

            foreach ($payload['selections'] as $i => $sel) {
                $idUOM = DB::table('unit')->where('SW', $sel['uom'])->first()->ID;
                $idCurrency = DB::table('unit')->where('SW', $sel['currency'])->first()->ID;

                DB::table('rpifinalitem')->insert([
                    'IDM'           => $idRPIF,
                    'Ordinal'       => $i + 1,
                    'Product'       => $sel['product'],
                    'ProductChinese'=> $sel['product_chinese'],
                    'Qty'           => $sel['qty'],
                    'Unit'          => $idUOM,
                    'Currency'      => $idCurrency,
                    'Price'         => $sel['price'],
                    'Supplier'      => $sel['supplier'],
                    'LinkID'        => $sel['link_id'],
                    'LinkOrd'       => $sel['link_ord'],
                    'LinkDetail'    => $sel['detail_ordinal'],
                ]);
            }

            StatusTracker::onSave('PIF', $idRPIF);

            // DB::table('supplieroffer')
            //     ->where('RefNo', $idPI)
            //     ->update(['Status' => 'Closed']);

            DB::commit();
            // $msg = $existing ? 'RPI Final updated successfully.' : 'RPI Final draft saved successfully.';
            $msg = $existing ? __('messages.updated_successfully') : __('messages.save_success');
            return response()->json($this->SetReturn(true, $msg, ['idRPIF' => $idRPIF], null));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }    

    // ── Finalize RPI: update status + send email ───────────────────
    public function submit(Request $request){
        $payload  = $request->json()->all();
        $idRPIF   = $payload['id_rpif'];
        $emailRaw = $payload['emails'] ?? '';

        DB::beginTransaction();
        try {
            $rpif = DB::table('rpifinal')->where('ID', $idRPIF)->first();
            if (!$rpif) {
                // return response()->json($this->SetReturn(false, 'RPI Final not found.', null, null), 404);
                return response()->json($this->SetReturn(false, __('messages.rpi_final_not_found'), null, null), 404);
            }
            if ($rpif->Status === 'Submitted') {
                // return response()->json($this->SetReturn(false, 'RPI Final has already been finalized.', null, null), 422);
                return response()->json($this->SetReturn(false, __('messages.rpi_final_already_finalized'), null, null), 422);
            }

            // Get all items with unit join
            $items = FacadesDB::select("
                SELECT
                    R.Ordinal, R.Product, R.ProductChinese,
                    R.Qty, R.Price, R.Supplier, R.Note,
                    UC.SW AS CurrencySW,
                    UU.SW AS UnitSW
                FROM rpifinalitem R
                JOIN unit UC ON R.Currency = UC.ID
                JOIN unit UU ON R.Unit     = UU.ID
                WHERE R.IDM = ?
                ORDER BY R.Ordinal
            ", [$idRPIF]);

            // Get PI info for email header
            $piInfo = FacadesDB::select("
                SELECT
                    CONCAT(
                        'RPI ',
                        DAY ( A.TransDate ),
                        '/',
                        LPAD( MONTH ( A.TransDate ), 2, '0' ),
                        '/',
                    LPAD( B.SWOrdinal, 3, '0' ), ' - F') AS Code,
                    A.TransDate,
                    A.Remarks 
                FROM
                    rpifinal A
                    JOIN purchaseinquiry B ON A.RefNo = B.SW
                WHERE
                    RefNo = ?
            ", [$rpif->RefNo]);
            $pi = $piInfo[0] ?? null;

            // Update status
            DB::table('rpifinal')
                ->where('ID', $idRPIF)
                ->update([
                    'Status' => 'Submitted',
                    'Active' => 'P'
                ]);

            // DB::table('supplieroffer')
            //     ->where('RefNo', $rpif->RefNo)
            //     ->update(['Status' => 'RPI Final']);

            // DB::table('purchaseinquiry')
            //     ->where('SW', $rpif->RefNo)
            //     ->update(['Status' => 'Closed']);

            StatusTracker::onSubmit('PIF', $idRPIF);

            DB::commit();

            // ── Send email via GeneralMail ──
            // $msg = 'RPI Final has been finalized successfully.';
            $msg = __('messages.rpi_final_finalized');
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    $data = [
                        'refno'   => $pi?->Code ?? '-',
                        'date' => $pi?->TransDate ?? now()->toDateString(),
                        'remarks' => $pi?->Remarks ?? null,
                        'items'   => collect($items)->map(fn($i) => [
                            'product_name'  => $i->Product,
                            'prod_chinese'  => $i->ProductChinese,
                            'qty'           => $i->Qty,
                            'unit_label'    => $i->UnitSW,
                            'supplier'      => $i->Supplier,
                            'currency_label'=> $i->CurrencySW,
                            'price'         => $i->Price,
                            'note'          => $i->Note,
                        ])->toArray(),
                        '_attach_files' => [],
                    ];

                    $subject = 'RPI Final - ' . ($pi?->Code ?? '') . ' - ' . ($pi?->TransDate ?? '');

                    try {
                        foreach ($emailList as $email) {
                            Mail::to($email)->send(
                                new GeneralMail($data, $subject, 'Buying.RPIFinal.mail')
                            );
                        }
                        $msg .= ' '. __('messages.email_sent_to') .' ' . implode(', ', $emailList) . '.';
                    } catch (\Exception $e) {
                        $msg .= __('messages.failed_send_email_msg') . $e->getMessage();
                    }
                } else {
                    $msg .= __('messages.skip_email_msg');
                }
            }

            return response()->json($this->SetReturn(true, $msg, null, null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }

    public function print(Request $request){
        $id_rpif = $request->id_rpif;

        $Header = DB::selectOne("
            SELECT
                A.ID idRPIF,
                A.RefNo,
                A.TransDate,
                A.STATUS,
                A.Remarks,
                CONCAT(
                    'RPI ',
                    DAY ( A.TransDate ),
                    '/',
                    LPAD( MONTH ( A.TransDate ), 2, '0' ),
                    '/',
                LPAD( B.SWOrdinal, 3, '0' ), ' - F') AS CODE
            FROM
                rpifinal A
                JOIN purchaseinquiry B ON A.RefNo = B.SW 
            WHERE
                A.ID = ?
        ", [$id_rpif]);

        if (!$Header) abort(404);

        $items = DB::select("
            SELECT
                A.IDM,
                A.Ordinal,
                A.Product,
                A.ProductChinese,
                A.Qty,
                UU.SW Unit,
                A.Price,
                UC.SW Currency,
                A.Supplier,
                A.Note,
                C.Photo PhotoChinese,
                D.Photo PhotoPI
            FROM
                rpifinalitem A
                JOIN supplierofferitemdetail C ON A.LinkID = C.LinkID AND A.LinkOrd = C.LinkOrd AND A.LinkDetail = C.Ordinal
                JOIN supplierofferitem B ON C.LinkID = B.IDM AND C.LinkOrd = B.Ordinal
                JOIN purchaseinquiryitem D ON B.LinkID = D.IDM AND B.LinkOrd = D.Ordinal
                JOIN unit UU ON A.Unit = UU.ID
                JOIN unit UC ON A.Currency = UC.ID
            WHERE
                A.IDM = ?
            ORDER BY
                A.Ordinal
        ", [$id_rpif]);

        return view('Buying.RPIFinal.print', compact('Header', 'items'));
    }    
}