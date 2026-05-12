<?php

namespace App\Models\erp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class supplierofferitem extends Model
{
    use HasFactory;
    protected $table = 'supplierofferitem';
    protected $guarded = [];
    public $timestamps = false;
}
