<?php
// ═══════════════════════════════════════════════════
// app/Models/Asset.php
// ═══════════════════════════════════════════════════

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'assets';

    protected $fillable = [
        'kode_asset', 'nama_asset', 'kategori', 'sub_kategori',
        'status', 'kondisi', 'deskripsi',
        'merek', 'model', 'serial_number', 'no_inventaris',
        'spesifikasi', 'warna', 'dimensi', 'berat',
        'lokasi', 'ruangan', 'departemen', 'penanggung_jawab',
        'tgl_perolehan', 'harga_perolehan', 'nilai_buku',
        'nilai_residu', 'umur_ekonomis', 'metode_depresiasi',
        'tgl_mulai_depresiasi', 'akumulasi_depresiasi',
        'masa_garansi', 'tgl_mulai_garansi', 'tgl_akhir_garansi',
        'vendor', 'kontak_vendor',
        'no_sj', 'id_sj_item', 'no_po',
        'foto_path', 'dokumen_path', 'catatan',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'tgl_perolehan'     => 'date',
        'tgl_mulai_garansi' => 'date',
        'tgl_akhir_garansi' => 'date',
        'harga_perolehan'   => 'decimal:2',
        'nilai_buku'        => 'decimal:2',
        'nilai_residu'      => 'decimal:2',
        'akumulasi_depresiasi' => 'decimal:2',
    ];
}