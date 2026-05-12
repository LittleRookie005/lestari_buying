<?php

namespace App\Models\erp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class purchaseinquiry extends Model
{
    use HasFactory;

    protected $table = 'purchaseinquiry';
    protected $guarded = [];
    protected $primaryKey = 'ID';
    public $timestamps = false;
}