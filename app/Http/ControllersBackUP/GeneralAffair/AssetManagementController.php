<?php
namespace App\Http\Controllers\GeneralAffair;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AssetManagementController extends Controller
{
    private function SetReturn($success, $message, $data, $error){
        return compact('success', 'message', 'data', 'error');
    }

    // ── Index: daftar Asset + pending SJ ──────────────────────────
    public function index(){
        $dataAsset = DB::table('asset')
            ->orderByDesc('ID')
            ->get();

        $stats = [
            'total'       => DB::table('asset')->count(),
            'active'      => DB::table('asset')->where('Status', 'Active')->count(),
            'in_use'      => DB::table('asset')->where('Status', 'InUse')->count(),
            'maintenance' => DB::table('asset')->where('Status', 'Maintenance')->count(),
            'disposed'    => DB::table('asset')->where('Status', 'Disposed')->count(),
        ];

        // SJ yang sudah Received tapi belum semua qty di-generate jadi asset
        $dataPending = DB::select("
            SELECT sj.*, sj.SW as CodeSJ,
                COALESCE(d.TotalItem, 0) as TotalItem,
                COALESCE(d.TotalQty, 0) as TotalQty,
                COALESCE(a.TotalAsset, 0) as TotalAsset,
                (COALESCE(d.TotalQty, 0) - COALESCE(a.TotalAsset, 0)) as Remaining
            FROM surat_jalan sj
            LEFT JOIN (
                SELECT IDM, COUNT(*) as TotalItem, SUM(Qty) as TotalQty
                FROM surat_jalan_item GROUP BY IDM
            ) d ON d.IDM = sj.ID
            LEFT JOIN (
                SELECT LinkSJ_ID, COUNT(*) as TotalAsset
                FROM asset WHERE LinkSJ_ID IS NOT NULL
                GROUP BY LinkSJ_ID
            ) a ON a.LinkSJ_ID = sj.ID
            WHERE sj.Status = 'Received'
            AND COALESCE(a.TotalAsset, 0) < COALESCE(d.TotalQty, 0)
            ORDER BY sj.ID DESC
        ");    
        
        // HANYA MENAMPILKAN SJ YANG BELUM DI BUATKAN SAMA SEKALI ASSET NYA
        // $dataPending = DB::select("
        //     SELECT sj.*, sj.SW as CodeSJ,
        //         COALESCE(d.TotalItem, 0) as TotalItem,
        //         COALESCE(d.TotalQty, 0) as TotalQty
        //     FROM surat_jalan sj
        //     LEFT JOIN (
        //         SELECT IDM, COUNT(*) as TotalItem, SUM(Qty) as TotalQty
        //         FROM surat_jalan_item GROUP BY IDM
        //     ) d ON d.IDM = sj.ID
        //     LEFT JOIN (
        //         SELECT LinkSJ_ID, COUNT(*) as TotalAsset
        //         FROM asset WHERE LinkSJ_ID IS NOT NULL
        //         GROUP BY LinkSJ_ID
        //     ) a ON a.LinkSJ_ID = sj.ID
        //     WHERE sj.Status = 'Received'
        //     AND COALESCE(a.TotalAsset, 0) = 0
        //     ORDER BY sj.ID DESC
        // ");        

        return view('GeneralAffair.AssetManagement.index', compact('dataAsset', 'stats', 'dataPending'));
    }

    // ── Create: form Asset kosong (manual) ────────────────────────
    public function create(){
        $Header = (object) [
            'ID'              => null,
            'SW'              => '',
            'AssetName'       => '',
            'Category'        => '',
            'ProductChinese'  => '',
            'SerialNumber'    => '',
            'Description'     => '',
            'LinkSJ_ID'       => null,
            'LinkSJ_SW'       => '',
            'Supplier'        => '',
            'AcquisitionDate' => date('Y-m-d'),
            'AcquisitionCost' => 0,
            'Location'        => '',
            'Department'      => '',
            'AssignedTo'      => '',
            'Condition'       => 'New',
            'Status'          => 'Active',
            'Active'          => 'A',
            'Remarks'         => '',
            'UserName'        => session('UserEntry'),
        ];

        $mode = 'create';

        $returnHTML = view('GeneralAffair.AssetManagement.show', compact('Header', 'mode'))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // ── Show: load Asset yang sudah ada ───────────────────────────
    public function show(Request $request){
        $id = $request->id_asset;
        $Header = DB::table('asset')->where('ID', $id)->first();

        if (!$Header) {
            return response()->json($this->SetReturn(false, 'Asset tidak ditemukan.', null, null), 404);
        }

        $mode = match ($Header->Status) {
            'Disposed' => 'disposed',
            'Lost'     => 'lost',
            default    => 'view',
        };

        $returnHTML = view('GeneralAffair.AssetManagement.show', compact('Header', 'mode'))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // ── Show SJ: preview SJ untuk generate asset ──────────────────
    public function showSJ(Request $request){
        $id = $request->id_sj;
        $SJ = DB::table('surat_jalan')->where('ID', $id)->first();

        if (!$SJ) {
            return response()->json($this->SetReturn(false, 'Surat Jalan tidak ditemukan.', null, null), 404);
        }

        $items = DB::table('surat_jalan_item as sji')
            ->leftJoin('unit as u', 'sji.Unit', '=', 'u.ID')
            ->leftJoin(DB::raw('(
                SELECT LinkSJ_ID, LinkSJI_ID, COUNT(*) as AssetCount
                FROM asset WHERE LinkSJI_ID IS NOT NULL
                GROUP BY LinkSJ_ID, LinkSJI_ID
            ) as ac'), function($join) {
                $join->on('ac.LinkSJI_ID', '=', 'sji.Ordinal')
                    ->on('ac.LinkSJ_ID', '=', 'sji.IDM');
            })
            ->where('sji.IDM', $id)
            ->orderBy('sji.Ordinal')
            ->select('sji.*', 'u.SW as UnitSW', DB::raw('COALESCE(ac.AssetCount, 0) as AssetCount'))
            ->get();

        $countItems = $items->count();

        $returnHTML = view('GeneralAffair.AssetManagement.generate', compact(
            'SJ', 'items', 'countItems'
        ))->render();

        return response()->json(
            $this->SetReturn(true, 'Success', ['html' => $returnHTML], null)
        );
    }

    // ── Save: simpan / update Asset ───────────────────────────────
    public function store(Request $request){
        $data    = $request->all();
        $idAsset = $data['id_asset'] ?? null;
        $user    = session('UserEntry');

        DB::beginTransaction();
        try {
            $assetData = [
                'AssetName'       => $data['asset_name'] ?? '',
                'Category'        => $data['category'] ?? '',
                'ProductChinese'  => $data['product_chinese'] ?? '',
                'SerialNumber'    => $data['serial_number'] ?? '',
                'Description'     => $data['description'] ?? '',
                'AcquisitionDate' => $data['acquisition_date'] ?: date('Y-m-d'),
                'AcquisitionCost' => $data['acquisition_cost'] ?? 0,
                'Location'        => $data['location'] ?? '',
                'Department'      => $data['department'] ?? '',
                'AssignedTo'      => $data['assigned_to'] ?? '',
                'Condition'       => $data['condition'] ?? 'New',
                'Status'          => $data['status'] ?? 'Active',
                'Remarks'         => $data['remarks'] ?? '',
            ];

            if ($idAsset) {
                DB::table('asset')->where('ID', $idAsset)->update($assetData + [
                    'UserUpdate' => $user,
                    'updated_at' => now(),
                ]);
            } else {
                $ordinal = $this->getNextSWOrdinal();
                $assetData['SW']         = 'AST-' . date('Ymd') . '-' . str_pad($ordinal, 5, '0', STR_PAD_LEFT);
                $assetData['SWOrdinal']  = $ordinal;
                $assetData['Active']     = 'A';
                $assetData['UserName']   = $user;
                $assetData['created_at'] = now();
                $assetData['updated_at'] = now();
                $idAsset = DB::table('asset')->insertGetId($assetData);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Asset berhasil disimpan.',
                'data'    => ['idAsset' => $idAsset],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ── Generate Assets dari Surat Jalan ──────────────────────────
    public function generateFromSJ(Request $request){
        $data = $request->json()->all();          // ← FIX 1: baca JSON
        $idSJ = $data['id_sj'];
        $itemIds = $data['item_ids'] ?? [];       // ← FIX 2: ambil item_ids

        $user = session('UserEntry');

        $SJ = DB::table('surat_jalan')->where('ID', $idSJ)->first();
        if (!$SJ) {
            return response()->json($this->SetReturn(false, 'Surat Jalan tidak ditemukan.', null, null), 404);
        }

        if ($SJ->Status !== 'Received') {
            return response()->json($this->SetReturn(false,
                'SJ harus berstatus Received. Status sekarang: ' . $SJ->Status,
                null, null), 422);
        }

        // Ambil items yang belum fully generated
        $query = DB::table('surat_jalan_item as sji')
            ->leftJoin(DB::raw('(
                SELECT LinkSJ_ID, LinkSJI_ID, COUNT(*) as AssetCount
                FROM asset WHERE LinkSJI_ID IS NOT NULL
                GROUP BY LinkSJ_ID, LinkSJI_ID
            ) as ac'), function($join) {
                $join->on('ac.LinkSJI_ID', '=', 'sji.Ordinal')
                    ->on('ac.LinkSJ_ID', '=', 'sji.IDM');
            })
            ->where('sji.IDM', $idSJ)
            ->whereRaw('sji.Qty > COALESCE(ac.AssetCount, 0)');

        // ── FIX 2: filter hanya item yang dipilih ──
        if (!empty($itemIds)) {
            $query->whereIn('sji.Ordinal', $itemIds);
        }

        $items = $query->select('sji.*', DB::raw('COALESCE(ac.AssetCount, 0) as AssetCount'))
            ->get();

        if ($items->isEmpty()) {
            return response()->json($this->SetReturn(false,
                'Tidak ada item yang bisa di-generate.',
                null, null), 422);
        }

        DB::beginTransaction();
        try {
            $totalGenerated = 0;

            foreach ($items as $item) {
                $remaining = (int) $item->Qty - (int) $item->AssetCount;

                for ($i = 0; $i < $remaining; $i++) {
                    $ordinal = $this->getNextSWOrdinal();
                    $sw = 'AST-' . date('Ymd') . '-' . str_pad($ordinal, 5, '0', STR_PAD_LEFT);

                    DB::table('asset')->insert([
                        'SW'              => $sw,
                        'SWOrdinal'       => $ordinal,
                        'AssetName'       => $item->Product,
                        'ProductChinese'  => $item->ProductChinese ?? '',
                        'LinkSJ_ID'       => $SJ->ID,
                        'LinkSJI_ID'      => $item->Ordinal,
                        'LinkSJ_SW'       => $SJ->SW,
                        'Supplier'        => $SJ->Supplier ?? '',
                        'AcquisitionDate' => $SJ->ReceivedDate ?? $SJ->TransDate,
                        'AcquisitionCost' => 0,
                        'Condition'       => 'New',
                        'Status'          => 'Active',
                        'Active'          => 'A',
                        'UserName'        => $user,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                    $totalGenerated++;
                }
            }

            DB::commit();
            return response()->json($this->SetReturn(true,
                "{$totalGenerated} asset berhasil di-generate dari {$SJ->SW}.",
                ['total' => $totalGenerated, 'sj_id' => $idSJ],
                null));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false,
                'Gagal generate: ' . $e->getMessage(),
                null, $e->getMessage()), 500);
        }
    }

    // ── Helper: next ordinal ──────────────────────────────────────
    private function getNextSWOrdinal(): int
    {
        $row = DB::selectOne("
            SELECT CASE WHEN MAX(SWOrdinal) IS NULL THEN 1 ELSE MAX(SWOrdinal) + 1 END AS NextOrd
            FROM asset
        ");
        return (int) $row->NextOrd;
    }

    // ── Export CSV ────────────────────────────────────────────────
    public function exportCSV(){
        $assets = DB::table('asset')->orderBy('SW')->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="assets-' . date('Ymd') . '.csv"',
        ];

        $callback = function () use ($assets) {
            $fh = fopen('php://output', 'w');
            fputcsv($fh, ['Code','Asset Name','Chinese','Category','Serial',
                          'Location','Department','Assigned To',
                          'Condition','Status','Ref SJ','Supplier',
                          'Acquisition Date','Cost']);
            foreach ($assets as $a) {
                fputcsv($fh, [
                    $a->SW, $a->AssetName, $a->ProductChinese, $a->Category,
                    $a->SerialNumber, $a->Location, $a->Department, $a->AssignedTo,
                    $a->Condition, $a->Status, $a->LinkSJ_SW, $a->Supplier,
                    $a->AcquisitionDate, $a->AcquisitionCost,
                ]);
            }
            fclose($fh);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ── Print Label QR Code ───────────────────────────────────────
    public function printLabel(Request $request){
        $ids = $request->input('ids'); // bisa single atau array

        if (!is_array($ids)) {
            $ids = [$ids];
        }

        $assets = DB::table('asset')
            ->whereIn('ID', $ids)
            ->orderBy('SW')
            ->get();

        if ($assets->isEmpty()) {
            return response()->json($this->SetReturn(false, 'Asset tidak ditemukan.', null, null), 404);
        }

        return view('GeneralAffair.AssetManagement.print-label', compact('assets'));
    }    
}
