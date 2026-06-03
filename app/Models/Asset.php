<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'asset_code', 'asset_name', 'category', 'item_code', 'serial_number',
        'description', 'goods_receipt_id', 'goods_receipt_item_id', 'sj_number',
        'po_number', 'supplier_name', 'supplier_code', 'acquisition_date',
        'acquisition_cost', 'location', 'department', 'assigned_to',
        'condition', 'status', 'notes', 'created_by',
    ];

    protected $casts = [
        'acquisition_date' => 'date',
        'acquisition_cost' => 'decimal:2',
    ];

    /* ── Relationships ── */

    public function goodsReceipt(): BelongsTo
    {
        return $this->belongsTo(GoodsReceipt::class);
    }

    public function goodsReceiptItem(): BelongsTo
    {
        return $this->belongsTo(GoodsReceiptItem::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /* ── Auto Asset Code ── */

    public static function generateAssetCode(): string
    {
        $last = static::withTrashed()
            ->orderByDesc('id')
            ->value('asset_code');

        $seq = $last ? (int) substr($last, 4) + 1 : 1;

        return 'AST-' . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }

    /* ── Accessors ── */

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'active'      => ['class' => 'badge bg-label-success', 'label' => 'Active'],
            'in_use'      => ['class' => 'badge bg-label-info',    'label' => 'In Use'],
            'maintenance' => ['class' => 'badge bg-label-warning', 'label' => 'Maintenance'],
            'disposed'    => ['class' => 'badge bg-label-danger',  'label' => 'Disposed'],
            'lost'        => ['class' => 'badge bg-label-dark',    'label' => 'Lost'],
            default       => ['class' => 'badge bg-label-secondary', 'label' => ucfirst($this->status)],
        };
    }

    /* ── Scopes ── */

    public function scopeSearch($query, ?string $term)
    {
        if (!$term) return $query;

        return $query->where(function ($q) use ($term) {
            $q->where('asset_code', 'like', "%{$term}%")
              ->orWhere('asset_name', 'like', "%{$term}%")
              ->orWhere('serial_number', 'like', "%{$term}%")
              ->orWhere('sj_number', 'like', "%{$term}%")
              ->orWhere('item_code', 'like', "%{$term}%");
        });
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['disposed', 'lost']);
    }
}
