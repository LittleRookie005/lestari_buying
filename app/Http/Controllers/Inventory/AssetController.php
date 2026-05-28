<?php

namespace App\Http\Controllers\Inventory;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Asset;
use App\Models\SuratJalan;
use App\Models\SuratJalanItem;

class AssetController extends Controller{
    /* ══════════════════════════════════════════
     *  INDEX — Daftar Asset
     * ══════════════════════════════════════════ */
    public function index()
    {
        $assets = Asset::orderByDesc('created_at')->paginate(15);

        return view('Inventory.Asset.index', [
            'assets'           => $assets,
            'total'            => Asset::count(),
            'total_aktif'      => Asset::where('status', 'Aktif')->count(),
            'total_maintenance'=> Asset::where('status', 'Maintenance')->count(),
            'total_nonaktif'   => Asset::where('status', 'Tidak Aktif')->count(),
        ]);
    }

    /* ══════════════════════════════════════════
     *  SURAT JALAN — halaman trigger tambah asset
     *  GET /Asset/SuratJalan  →  return JSON { success, data.html }
     * ══════════════════════════════════════════ */
    public function suratJalan()
    {
        $html = view('Inventory.Asset.surat-jalan')->render();

        return response()->json([
            'success' => true,
            'data'    => ['html' => $html],
        ]);
    }

    /* ══════════════════════════════════════════
     *  GET SJ — cari data surat jalan by nomor
     *  GET /Asset/GetSJ?no_sj=SJ-2025-00142
     * ══════════════════════════════════════════ */
    public function getSJ(Request $request)
    {
        $noSJ = $request->no_sj;

        // Header SJ
        $sj = DB::table('surat_jalan')
            ->where('SW', $noSJ)
            ->first();

        if (!$sj) {
            return response()->json([
                'success' => false,
                'message' => 'Surat Jalan tidak ditemukan.'
            ], 404);
        }

        // Detail Item SJ
        $items = DB::table('surat_jalan_items')
            ->select(
                'id',
                'kode_barang',
                'nama_barang',
                'spesifikasi',
                'qty',
                'satuan',
                DB::raw('IFNULL(harga_satuan, 0) as harga')
            )
            ->where('surat_jalan_id', $sj->id)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'no_sj'    => $sj->no_sj,
                'tgl_sj'   => $sj->tgl_sj
                ? Carbon::parse($sj->tgl_sj)->format('Y-m-d')
                : '',
                'vendor'   => $sj->vendor,
                'no_po'    => $sj->no_po,
                'penerima' => $sj->penerima,
                'items'    => $items,
            ]
        ]);
    }

    /* ══════════════════════════════════════════
     *  STORE — simpan asset baru dari SJ
     *  POST /Asset/Store
     * ══════════════════════════════════════════ */
    public function store(Request $request)
    {
        $request->validate([
            'nama_asset'       => 'required|string|max:255',
            'kategori'         => 'required|string',
            'status'           => 'required|string',
            'kondisi'          => 'required|string',
            'lokasi'           => 'required|string',
            'departemen'       => 'required|string',
            'penanggung_jawab' => 'required|string',
            'tgl_perolehan'    => 'required|date',
            'no_sj'            => 'nullable|string',
        ]);

        /* Generate kode asset: AST-YYYY-XXXX */
        $kode = 'AST-' . date('Y') . '-' . str_pad(Asset::whereYear('created_at', date('Y'))->count() + 1, 4, '0', STR_PAD_LEFT);

        /* Bersihkan format rupiah */
        $harga  = (int) str_replace(['.', ','], '', $request->harga_perolehan ?? '0');
        $residu = (int) str_replace(['.', ','], '', $request->nilai_residu   ?? '0');

        $asset = Asset::create([
            'kode_asset'        => $kode,
            'nama_asset'        => $request->nama_asset,
            'kategori'          => $request->kategori,
            'sub_kategori'      => $request->sub_kategori,
            'status'            => $request->status,
            'kondisi'           => $request->kondisi,
            'merek'             => $request->merek,
            'model'             => $request->model,
            'serial_number'     => $request->serial_number,
            'no_inventaris'     => $request->no_inventaris,
            'spesifikasi'       => $request->spesifikasi,
            'warna'             => $request->warna,
            'lokasi'            => $request->lokasi,
            'ruangan'           => $request->ruangan,
            'departemen'        => $request->departemen,
            'penanggung_jawab'  => $request->penanggung_jawab,
            'tgl_perolehan'     => $request->tgl_perolehan,
            'harga_perolehan'   => $harga,
            'nilai_residu'      => $residu,
            'umur_ekonomis'     => $request->umur_ekonomis,
            'metode_depresiasi' => $request->metode_depresiasi,
            'nilai_buku'        => $harga,       // awal = harga beli
            'no_sj'             => $request->no_sj,
            'id_sj_item'        => $request->id_sj_item,
            'no_po'             => $request->no_po,
            'catatan'           => $request->catatan,
            'created_by'        => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Asset berhasil disimpan.',
            'data'    => ['kode_asset' => $asset->kode_asset, 'id' => $asset->id],
        ]);
    }

    /* ══════════════════════════════════════════
     *  DETAIL
     *  GET /Asset/Detail?id=X
     * ══════════════════════════════════════════ */
    public function detail(Request $request)
    {
        $asset = Asset::findOrFail($request->id);
        $html  = view('Asset.detail', compact('asset'))->render();

        return response()->json(['success' => true, 'data' => ['html' => $html]]);
    }

    /* ══════════════════════════════════════════
     *  EDIT
     *  GET /Asset/Edit?id=X
     * ══════════════════════════════════════════ */
    public function edit(Request $request)
    {
        $asset = Asset::findOrFail($request->id);
        $html  = view('Asset.edit', compact('asset'))->render();

        return response()->json(['success' => true, 'data' => ['html' => $html]]);
    }

    /* ══════════════════════════════════════════
     *  HAPUS
     *  POST /Asset/Hapus
     * ══════════════════════════════════════════ */
    public function hapus(Request $request)
    {
        $asset = Asset::findOrFail($request->id);
        $asset->delete();

        return response()->json(['success' => true, 'message' => 'Asset berhasil dihapus.']);
    }

    /* ══════════════════════════════════════════
     *  EXPORT
     *  GET /Asset/Export
     * ══════════════════════════════════════════ */
    public function export(Request $request)
    {
        $filter = $request->filter ?? 'all';
        $query  = Asset::query();

        if ($filter !== 'all') {
            $query->where('status', ucfirst($filter));
        }

        // TODO: implementasi Excel/PDF export sesuai kebutuhan
        // Contoh: return Excel::download(new AssetExport($query->get()), 'asset.xlsx');

        return response()->json(['success' => true, 'message' => 'Export sedang diproses.']);
    }
}