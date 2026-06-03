<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GoodsReceiptItem extends Model
{
    protected $fillable = [
        'goods_receipt_id', 'delivery_note_item_id', 'item_code', 'item_name',
        'description', 'uom', 'qty_delivered', 'qty_received', 'qty_rejected',
        'condition', 'assets_generated',
    ];

    protected $casts = [
        'assets_generated' => 'boolean',
    ];

    public function goodsReceipt(): BelongsTo
    {
        return $this->belongsTo(GoodsReceipt::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'goods_receipt_item_id');
    }
}
