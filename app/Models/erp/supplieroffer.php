<?php

namespace App\Models\erp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class supplieroffer extends Model
{
    use HasFactory;

    protected $table = 'supplieroffer';
    protected $guarded = [];
    protected $primaryKey = 'ID';
    public $timestamps = false;
}