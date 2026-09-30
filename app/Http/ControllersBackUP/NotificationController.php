<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Carbon\Carbon;

class NotificationController extends Controller
{
    private const LIMIT = 20;

    // Icon + warna per modul (event 'received' di-override khusus SJ)
    private static array $meta = [
        'PI'  => ['icon' => 'ti ti-file-text',       'color' => 'info'],
        'SO'  => ['icon' => 'ti ti-discount-2',      'color' => 'primary'],
        'PIF' => ['icon' => 'ti ti-file-check',      'color' => 'primary'],
        'RFQ' => ['icon' => 'ti ti-help-circle',     'color' => 'warning'],
        'QTN' => ['icon' => 'ti ti-quote',           'color' => 'primary'],
        'PO'  => ['icon' => 'ti ti-shopping-cart',   'color' => 'success'],
        'INV' => ['icon' => 'ti ti-file-invoice',    'color' => 'danger'],
        'SJ'  => ['icon' => 'ti ti-truck-delivery',  'color' => 'info'],
        'TRQ' => ['icon' => 'ti ti-user-cog',        'color' => 'warning'],
    ];

    /** Daftar notifikasi + jumlah belum dibaca untuk user saat ini. */
    public function index(Request $request)
    {
        $rows = $this->baseQuery()
            ->orderByDesc('ID')
            ->limit(self::LIMIT)
            ->get();

        $unread = (int) $this->baseQuery()->where('IsRead', 0)->count();

        $items = $rows->map(fn ($n) => $this->present($n))->all();

        return response()->json([
            'success' => true,
            'unread'  => $unread,
            'items'   => $items,
        ]);
    }

    /** Tandai satu notifikasi sebagai dibaca (dipanggil saat di-klik isinya). */
    public function markRead(Request $request, $id)
    {
        $this->baseQuery()->where('ID', $id)->update([
            'IsRead' => 1,
            'ReadAt' => date('Y-m-d H:i:s'),
        ]);
        return response()->json(['success' => true]);
    }

    /** Toggle dibaca <-> belum dibaca (titik di notifikasi). */
    public function toggleRead(Request $request, $id)
    {
        $row = $this->baseQuery()->where('ID', $id)->first();
        if (!$row) {
            return response()->json(['success' => false], 404);
        }

        $newRead = ((int) $row->IsRead === 1) ? 0 : 1;
        $this->baseQuery()->where('ID', $id)->update([
            'IsRead' => $newRead,
            'ReadAt' => $newRead ? date('Y-m-d H:i:s') : null,
        ]);

        return response()->json(['success' => true, 'is_read' => (bool) $newRead]);
    }

    /** Tandai semua sebagai dibaca. */
    public function markAllRead(Request $request)
    {
        $this->baseQuery()->where('IsRead', 0)->update([
            'IsRead' => 1,
            'ReadAt' => date('Y-m-d H:i:s'),
        ]);
        return response()->json(['success' => true]);
    }

    // ── Query dasar: notifikasi yang ditujukan untuk role user ini ──
    // Setiap penerima (termasuk superuser) punya barisnya sendiri, jadi
    // status baca berdiri sendiri-sendiri. Superuser kini hanya melihat
    // baris ber-RecipientLevel 'superuser' (salinan khususnya), bukan
    // baris milik admin pembelian / supplier.
    private function baseQuery()
    {
        $level = strtolower(session('LevelUser') ?? '');
        return DB::table('notifications')
            ->whereRaw('LOWER(RecipientLevel) = ?', [$level]);
    }

    // ── Siapkan satu notifikasi untuk ditampilkan (lintas bahasa) ──
    private function present($n): array
    {
        $module = strtoupper($n->Module);
        $event  = $n->Event ?: 'submitted';
        $key    = match (true) {
            $event === 'received'                       => 'SJ_received',
            $module === 'PO' && $event === 'approval'   => 'PO_approval',
            $module === 'PO' && $event === 'technician' => 'PO_technician',
            default                                     => $module,
        };

        $meta = self::$meta[$module] ?? ['icon' => 'ti ti-bell', 'color' => 'secondary'];
        if ($event === 'received') $meta = ['icon' => 'ti ti-package-import', 'color' => 'success'];
        if ($module === 'PO' && $event === 'approval') $meta = ['icon' => 'ti ti-checkup-list', 'color' => 'warning'];
        if ($module === 'PO' && $event === 'technician') $meta = ['icon' => 'ti ti-user-cog', 'color' => 'warning'];

        $title   = Lang::has("notif.title.$key") ? __("notif.title.$key") : ($n->DocCode ?? $module);
        $message = Lang::has("notif.message.$key")
            ? __("notif.message.$key", ['code' => $n->DocCode ?? '-'])
            : ($n->DocCode ?? '');

        $timeAgo = $n->created_at
            ? Carbon::parse($n->created_at)->locale(app()->getLocale())->diffForHumans()
            : '';

        return [
            'id'       => $n->ID,
            'module'   => $module,
            'title'    => $title,
            'message'  => $message,
            'code'     => $n->DocCode,
            'url'      => $n->Url,
            'icon'     => $meta['icon'],
            'color'    => $meta['color'],
            'is_read'  => (int) $n->IsRead === 1,
            'actor'    => $n->ActorName,
            'time_ago' => $timeAgo,
        ];
    }
}
