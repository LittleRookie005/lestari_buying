<?php
namespace App\Http\Controllers\Buying;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Mail\GeneralMail;

use App\Helpers\StatusTracker;

class DeliveryNoteController extends Controller{

    private function SetReturn($success, $message, $data, $error){
        return compact('success', 'message', 'data', 'error');
    }

    // ── Index: daftar Invoice ──────────────────────────────────────
    public function index(){
        $level    = strtolower(session('LevelUser') ?? '');
        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly($level, 'SJ');
        if ($viewOnly && !request()->has('open')) {
            return redirect('/');
        }

        $dataSJ = DB::table('surat_jalan as sj')
            ->leftJoin(DB::raw('(SELECT IDM, COUNT(*) as TotalItem, SUM(Qty) as TotalQty FROM surat_jalan_item GROUP BY IDM) as d'), 'd.IDM', '=', 'sj.ID')
            ->select('sj.*', 'sj.SW as CodeSJ', 'sj.Status as StatusSJ', 'd.TotalItem', 'd.TotalQty')
            ->orderByDesc('sj.ID')
            ->get();

        return view('Buying.DeliveryNote.index', compact('dataSJ', 'viewOnly'));
    }

    // ── Create: form Invoice kosong ───────────────────────────────
    public function create(){
        $listuom         = DB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency    = DB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");
        $listpaymentterm = DB::select("SELECT ID, DescriptionEN FROM paymenttermm");

        $Header = (object) [
            'ID'                => null,
            'SW'                => '',
            'TransDate'         => date('Y-m-d'),
            'Supplier'          => 'PT. Cinyie Jewellry Equipment Indonesia',
            'DeliveryAddress'   => 'PT. Lestari Mulia Sentosa',
            'Active'            => 'A',
            'Remarks'           => '',
            'Status'            => 'New',
            'ReceivedDate'      => null,
            'ReceivedBy'        => null,
            'UserName'          => session('UserEntry'),
        ];

        $items      = [];
        $charges    = [];
        $countItems = 0;
        $mode       = 'create';

        $returnHTML = view('Buying.DeliveryNote.show', compact(
            'Header', 'items', 'charges', 'listuom', 'listcurrency',
            'countItems', 'mode', 'listpaymentterm'
        ))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // ── Show: load Invoice yang sudah ada ─────────────────────────
    public function show(Request $request){
        $id = $request->id_sj;
        $Header = DB::table('surat_jalan')->where('ID', $id)->first();

        if (!$Header) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
 
        $items = DB::table('surat_jalan_item as sji')
            ->join('unit as u', 'sji.Unit', '=', 'u.ID')
            ->where('sji.IDM', $id)
            ->orderBy('sji.Ordinal')
            ->select(
                'sji.*',
                'u.SW as UnitSW'
            )
            ->get();
 
        $countItems = $items->count();
 
        $mode = match ($Header->Status) {
            'Submitted' => 'submitted',
            'Received'  => 'received',
            default     => 'view',
        };

        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly(strtolower(session('LevelUser') ?? ''), 'SJ');

        $returnHTML = view('Buying.DeliveryNote.show', compact('Header', 'items', 'countItems', 'mode', 'viewOnly'))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // // ── Available Items dari Purchase Invoice ─────────────────────
    // public function availableItems(Request $request){
    //     $currentSJ = $request->get('current_sj', '');
 
    //     $items = DB::select("
    //     SELECT
    //         A.ID AS IDPI,
    //         B.Ordinal AS OrdPI,
    //         A.SW AS CodePI,
    //         B.Product,
    //         B.ProductChinese,
    //         B.Qty,
    //         UU.SW UnitSW,
    //         B.LinkID AS LinkPO_ID,
    //         B.LinkOrd AS LinkPO_Ord,
    //         A.Supplier
    //     FROM
    //         purchaseinvoice A
    //         JOIN purchaseinvoiceitem B ON A.ID = B.IDM
    //         LEFT JOIN surat_jalan_item C
    //             ON C.SourceType = 'PI'
    //             AND B.IDM = C.LinkID
    //             AND B.Ordinal = C.LinkOrd
    //         LEFT JOIN surat_jalan_item E
    //             ON E.SourceType = 'PO'
    //             AND B.LinkID = E.LinkID
    //             AND B.LinkOrd = E.LinkOrd
    //         JOIN unit UU ON B.Unit = UU.ID
    //     WHERE
    //         C.IDM IS NULL
    //         AND E.IDM IS NULL
    //         AND A.Active = 'P'
    //     ");
 
    //     return response()->json([
    //         'success' => true,
    //         'data'    => ['items' => $items],
    //     ]);
    // }

    // // ── Available Items dari Purchase Order ───────────────────────
    // public function availableItemsPO(Request $request){
    //     $items = DB::select("
    //     SELECT
    //         A.ID AS IDPO,
    //         B.Ordinal AS OrdPO,
    //         A.SW AS CodePO,
    //         B.Product,
    //         B.ProductChinese,
    //         B.Qty,
    //         UU.SW AS UnitSW,
    //         A.Supplier
    //     FROM
    //         purchaseorder A
    //         JOIN purchaseorderitem B ON A.ID = B.IDM
    //         LEFT JOIN surat_jalan_item C
    //             ON C.SourceType = 'PO'
    //             AND B.IDM = C.LinkID
    //             AND B.Ordinal = C.LinkOrd
    //         LEFT JOIN purchaseinvoiceitem D
    //             ON B.IDM = D.LinkID
    //             AND B.Ordinal = D.LinkOrd
    //         JOIN unit UU ON B.Unit = UU.ID
    //     WHERE
    //         C.IDM IS NULL
    //         AND D.IDM IS NULL
    //         AND A.Active = 'P'
    //     ");
 
    //     return response()->json([
    //         'success' => true,
    //         'data'    => ['items' => $items],
    //     ]);
    // }

    // ── Available Items dari Purchase Order ───────────────────────
    public function availableItemsPO(Request $request){
        $items = DB::select("
        SELECT
            A.ID AS IDPO,
            B.Ordinal AS OrdPO,
            A.SW AS CodePO,
            B.Product,
            B.ProductChinese,
            B.Qty,
            UU.SW AS UnitSW,
            A.Supplier
        FROM
            purchaseorder A
            JOIN purchaseorderitem B ON A.ID = B.IDM
            JOIN unit UU ON B.Unit = UU.ID

            -- Exclude: sudah ada SJ yang link langsung ke PO ini
            LEFT JOIN surat_jalan_item SJ_PO
                ON SJ_PO.SourceType = 'PO'
                AND SJ_PO.LinkID = B.IDM
                AND SJ_PO.LinkOrd = B.Ordinal

            -- Exclude: sudah ada SJ yang link ke PI yang berasal dari PO ini
            LEFT JOIN purchaseinvoiceitem PI_ITEM
                ON PI_ITEM.LinkID = B.IDM
                AND PI_ITEM.LinkOrd = B.Ordinal
            LEFT JOIN surat_jalan_item SJ_VIA_PI
                ON SJ_VIA_PI.SourceType = 'PI'
                AND SJ_VIA_PI.LinkID = PI_ITEM.IDM
                AND SJ_VIA_PI.LinkOrd = PI_ITEM.Ordinal

            -- Cek apakah ada PI dari PO ini yang sudah submitted (Active = 'P')
            LEFT JOIN purchaseinvoiceitem PI_CHECK
                ON PI_CHECK.LinkID = B.IDM
                AND PI_CHECK.LinkOrd = B.Ordinal
            LEFT JOIN purchaseinvoice PI_HDR
                ON PI_HDR.ID = PI_CHECK.IDM
                AND PI_HDR.Active = 'P'

        WHERE
            A.Active = 'P'

            -- Belum ada SJ (dari PO langsung maupun via PI)
            AND SJ_PO.IDM IS NULL
            AND SJ_VIA_PI.IDM IS NULL

            -- Tidak ada PI yang sudah disubmit untuk PO ini
            AND PI_HDR.ID IS NULL
        ");

        return response()->json([
            'success' => true,
            'data'    => ['items' => $items],
        ]);
    }

    // ── Available Items dari Purchase Invoice ─────────────────────
    public function availableItems(Request $request){
        $items = DB::select("
        SELECT
            A.ID AS IDPI,
            B.Ordinal AS OrdPI,
            A.SW AS CodePI,
            B.Product,
            B.ProductChinese,
            B.Qty,
            UU.SW AS UnitSW,
            B.LinkID AS LinkPO_ID,
            B.LinkOrd AS LinkPO_Ord,
            A.Supplier
        FROM
            purchaseinvoice A
            JOIN purchaseinvoiceitem B ON A.ID = B.IDM
            JOIN unit UU ON B.Unit = UU.ID

            -- Exclude: sudah ada SJ yang link ke PI ini
            LEFT JOIN surat_jalan_item SJ_PI
                ON SJ_PI.SourceType = 'PI'
                AND SJ_PI.LinkID = B.IDM
                AND SJ_PI.LinkOrd = B.Ordinal

            -- Exclude: sudah ada SJ yang link langsung ke PO asal PI ini
            LEFT JOIN surat_jalan_item SJ_PO
                ON SJ_PO.SourceType = 'PO'
                AND SJ_PO.LinkID = B.LinkID
                AND SJ_PO.LinkOrd = B.LinkOrd

        WHERE
            -- PI harus sudah disubmit
            A.Active = 'P'

            -- Belum ada SJ dari PI ini
            AND SJ_PI.IDM IS NULL

            -- Belum ada SJ dari PO asal PI ini
            AND SJ_PO.IDM IS NULL
        ");

        return response()->json([
            'success' => true,
            'data'    => ['items' => $items],
        ]);
    }    

    // ── Save: simpan / update draft Invoice ───────────────────────
    public function store(Request $request){
        $data  = $request->all();
        $idSJ  = $data['id_sj'] ?? null;
        $items = $data['items'] ?? [];
        $user  = session('UserEntry');
 
        DB::beginTransaction();
        try {
            $headerData = [
                'TransDate'       => $data['trans_date'] ?: null,
                'Supplier'        => $data['supplier'] ?? '',
                'DeliveryAddress' => $data['delivery_address'] ?? '',
                'Remarks'         => $data['remarks'] ?? null,
            ];
 
            if ($idSJ) {
                DB::table('surat_jalan')->where('ID', $idSJ)->update($headerData);
                DB::table('surat_jalan_item')->where('IDM', $idSJ)->delete();
            } else {
                $headerData['Status']    = 'Draft';
                $headerData['UserName']  = $user;
                $headerData['Active']    = 'A';

                $GenerateSW = DB::selectOne("
                    SELECT
                        CASE WHEN MAX(SWOrdinal) IS NULL THEN 1 ELSE MAX(SWOrdinal) + 1 END AS SWOrdinal
                    FROM surat_jalan
                    WHERE MONTH(TransDate) = MONTH(CURDATE())
                      AND YEAR(TransDate)  = YEAR(CURDATE())
                ");
                $SWOrdinal = (int)$GenerateSW->SWOrdinal;
                $code = 'SJ-' . date('Ymd') . '-' . str_pad($SWOrdinal, 5, '0', STR_PAD_LEFT);         
                $headerData['SW'] = $code;
                $headerData['SWOrdinal'] = $SWOrdinal;
 
                $idSJ = DB::table('surat_jalan')->insertGetId($headerData);
            }
    
            foreach ($items as $i => $item) {
                $idUnit = DB::table('unit')->where('SW', $item['uom'])->value('ID');

                DB::table('surat_jalan_item')->insert([
                    'IDM'           => $idSJ,
                    'SourceType'    => $item['source_type'] ?? 'PI',
                    'Ordinal'       => $i + 1,
                    'LinkID'        => $item['link_id'],
                    'LinkOrd'       => $item['link_ord'],
                    'Product'       => $item['product'] ?? '',
                    'ProductChinese'=> $item['product_chinese'] ?? '',
                    'Qty'           => $item['qty'] ?? 0,
                    'Unit'          => $idUnit,
                    'Note'          => $item['note'] ?? '',
                    'RefPO_ID'      => $item['refpo_id'],
                    'RefPO_Ord'     => $item['refpo_ord'],
                ]);
            }

            StatusTracker::onSave('SJ', $idSJ);
 
            DB::commit();
 
            return response()->json([
                'success' => true,
                // 'message' => 'Delivery Note saved successfully.',
                'message' => __('messages.save_success'),
                'data'    => ['idSJ' => $idSJ],
            ]);
 
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                // 'message' => 'Failed to save:' . $e->getMessage(),
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // ── Submit: ubah status + kirim email ─────────────────────────
    public function submit(Request $request){
        $idSJ = $request->input('id_sj');

        $sjData = DB::table('surat_jalan')->where('ID', $idSJ)->first();
        if (!$sjData) {
            return response()->json($this->SetReturn(false, __('messages.sj_not_found'), null, null), 404);
        }
        if ($sjData->Status === 'Submitted') {
            return response()->json($this->SetReturn(false, __('messages.sj_already_submitted'), null, null), 422);
        }        
 
        DB::table('surat_jalan')->where('ID', $idSJ)->update([
            'Status'     => 'Submitted',
            'Active'    => 'P'
        ]);

        StatusTracker::onSubmit('SJ', $idSJ);
 
        return response()->json([
            'success' => true,
            // 'message' => 'Delivery Note submitted successfully.',
            'message' => __('messages.submit_success'),
        ]);
    }

    public function receive(Request $request){
        $idSJ       = $request->input('id_sj');
        $receivedBy = $request->input('received_by', '');

        $sjData = DB::table('surat_jalan')->where('ID', $idSJ)->first();
        if (!$sjData) {
            return response()->json($this->SetReturn(false, __('messages.sj_not_found'), null, null), 404);
        }
        if ($sjData->Status === 'Received') {
            return response()->json($this->SetReturn(false, __('messages.already_confirmed'), null, null), 422);
        }           
 
        DB::table('surat_jalan')->where('ID', $idSJ)->update([
            'Status'       => 'Received',
            'ReceivedDate' => now()->toDateString(),
            'ReceivedBy'   => $receivedBy,
            'UserUpdate'   => session('UserEntry'),
            'updated_at'   => now(),
        ]);

        StatusTracker::onConfirmSJ($idSJ, 'Received');
 
        return response()->json([
            'success' => true,
            // 'message' => 'Goods receipt has been confirmed.',
            'message' => __('messages.goods_receipt_confirmed'),
        ]);
    }

    // ── Print ─────────────────────────────────────────────────────
    public function print(Request $request){
        $id = $request->get('id_sj');
        $Header = DB::table('surat_jalan')->where('ID', $id)->first();
        if (!$Header) abort(404);
 
        $items = DB::table('surat_jalan_item as sji')
            ->join('unit as u', 'sji.Unit', '=', 'u.ID')
            ->leftJoin('purchaseinvoice as pi', function ($join) {
                $join->on('pi.ID', '=', 'sji.LinkID')
                     ->where('sji.SourceType', '=', 'PI');
            })
            ->leftJoin('purchaseorder as po', 'po.ID', '=', 'sji.RefPO_ID')
            ->where('sji.IDM', $id)
            ->orderBy('sji.Ordinal')
            ->select(
                'sji.*',
                'u.SW as UnitSW',
                'pi.SW as PI_SW',
                'po.SW as PO_SW'
            )
            ->get();

        $verifyUrl = url('/scan?code=' . urlencode($Header->SW));

        // Surat jalan Internal (semua sumber PO/INV-nya Internal) dicetak tanpa kop perusahaan.
        $isInternal = \App\Helpers\DocType::isInternalDeliveryNote($id);

        return view('Buying.DeliveryNote.print', compact('Header', 'items', 'verifyUrl', 'isInternal'));
    }

    public function packing(Request $request){
        $id = $request->get('id_sj');
        $Header = DB::table('surat_jalan')->where('ID', $id)->first();
        if (!$Header) abort(404);
 
        $items = DB::table('surat_jalan_item as sji')
            ->join('unit as u', 'sji.Unit', '=', 'u.ID')
            ->where('sji.IDM', $id)
            ->orderBy('sji.Ordinal')
            ->select(
                'sji.*',
                'u.SW as UnitSW'
            )
            ->get();
 
        $verifyUrl = url('/scan?code=' . urlencode($Header->SW));

        $isInternal = \App\Helpers\DocType::isInternalDeliveryNote($id);

        return view('Buying.DeliveryNote.packing', compact('Header', 'items', 'verifyUrl', 'isInternal'));
    }
    
    public function scanIndex(){
        return view('Buying.DeliveryNote.scan');
    }

    // Kompatibilitas QR lama yang menyimpan URL /scan/find/{code}.
    // Aplikasi scanner eksternal yang membuka URL ini diarahkan ke halaman /scan.
    public function scanRedirect($code){
        return redirect('/scan?code=' . urlencode($code));
    }

    public function scanFind(Request $request){
        $code = strtoupper(trim($request->get('code', '')));
        if (!$code) {
            // return response()->json($this->SetReturn(false, 'QRCode is required.', null, null), 422);
            return response()->json($this->SetReturn(false, __('messages.qrcode_required'), null, null), 422);
        }

        $Header = DB::table('surat_jalan')->where('SW', $code)->first();

        if (!$Header) {
            // return response()->json($this->SetReturn(false, 'Document not found.', null, null), 404);
            return response()->json($this->SetReturn(false, __('messages.document_not_found'), null, null), 404);
        }

        if ($Header->Active == "A") {
            // return response()->json($this->SetReturn(false, 'Document has not been submitted.', null, null), 404);
            return response()->json($this->SetReturn(false, __('messages.document_not_submitted'), null, null), 404);
        }

        $items = DB::table('surat_jalan_item as sji')
            ->join('unit as u', 'sji.Unit', '=', 'u.ID')
            ->where('sji.IDM', $Header->ID)
            ->orderBy('sji.Ordinal')
            ->select('sji.*', 'u.SW as UnitSW')
            ->get();

        return response()->json($this->SetReturn(true, __('messages.success'), [
            'id'               => $Header->ID,
            'sw'               => $Header->SW,
            'trans_date'       => $Header->TransDate
                ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y')
                : '-',
            'supplier'         => $Header->Supplier ?? '-',
            'delivery_address' => $Header->DeliveryAddress ?? '-',
            'status'           => $Header->Status ?? 'Draft',
            'remarks'          => $Header->Remarks ?? '',
            'received_date'    => $Header->ReceivedDate
                ? \Carbon\Carbon::parse($Header->ReceivedDate)->format('d M Y')
                : null,
            'received_by'      => $Header->ReceivedBy ?? null,
            'total_items'      => $items->count(),
            'total_qty'        => $items->sum('Qty'),
            'items'            => $items->map(fn($item, $i) => [
                'no'              => $i + 1,
                'product'         => $item->Product,
                'product_chinese' => $item->ProductChinese ?? '',
                'qty'             => $item->Qty,
                'uom'             => $item->UnitSW ?? '-',
                'note'            => $item->Note ?? '',
                'source_type'     => $item->SourceType ?? 'PI',
            ])->values(),
        ], null));
    }

    // ── API: Konfirmasi Received ──────────────────────────────────────────
    public function scanReceive(Request $request){
        $id          = $request->input('id');
        $receivedBy  = $request->input('received_by', session('UserEntry'));

        $Header = DB::table('surat_jalan')->where('ID', $id)->first();

        if (!$Header) {
            return response()->json($this->SetReturn(false, __('messages.document_not_found'), null, null), 404);
            // return response()->json($this->SetReturn(false, 'Document not found.', null, null), 404);
        }

        if ($Header->Status === 'Received') {
            return response()->json($this->SetReturn(false, __('messages.already_confirmed'), null, null), 422);
            // return response()->json($this->SetReturn(false, 'The document has already been confirmed.', null, null), 422);
        }

        if ($Header->Status !== 'Submitted') {
            return response()->json($this->SetReturn(false, __('messages.not_submitted_cannot_confirm'), null, null), 422);
            // return response()->json($this->SetReturn(false, 'The document has not been submitted and cannot be confirmed.', null, null), 422);
        }

        DB::table('surat_jalan')->where('ID', $id)->update([
            'Status'       => 'Received',
            'ReceivedDate' => now()->toDateString(),
            'ReceivedBy'   => $receivedBy,
        ]);

        StatusTracker::onConfirmSJ($id, 'Received');

        // return response()->json($this->SetReturn(true, 'Goods receipt confirmed successfully.', [
        return response()->json($this->SetReturn(true, __('messages.goods_receipt_confirmed'), [
            'received_by'   => $receivedBy,
            'received_date' => now()->format('d M Y'),
        ], null));
    }    
}