<?php

namespace App\Models\erp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class purchaseinquiryitem extends Model
{
    use HasFactory;
    protected $table = 'purchaseinquiryitem';
    protected $guarded = [];
    public $timestamps = false;
}
