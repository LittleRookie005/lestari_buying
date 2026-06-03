<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoodsReceipt extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'gr_number', 'delivery_note_id', 'sj_number', 'po_number',
        'supplier_name', 'supplier_code', 'received_date', 'received_by',
        'status', 'notes',
    ];

    protected $casts = [
        'received_date' => 'date',
    ];

    /* ── Relationships ── */

    public function items(): HasMany
    {
        return $this->hasMany(GoodsReceiptItem::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /* ── Auto GR Number ── */

    public static function generateGrNumber(): string
    {
        $prefix = 'GR-' . now()->format('Ym');
        $last   = static::withTrashed()
            ->where('gr_number', 'like', $prefix . '%')
            ->orderByDesc('gr_number')
            ->value('gr_number');

        $seq = $last ? (int) substr($last, -4) + 1 : 1;

        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    /* ── Scopes ── */

    public function scopeSearch($query, ?string $term)
    {
        if (!$term) return $query;

        return $query->where(function ($q) use ($term) {
            $q->where('gr_number', 'like', "%{$term}%")
              ->orWhere('sj_number', 'like', "%{$term}%")
              ->orWhere('supplier_name', 'like', "%{$term}%");
        });
    }
}
