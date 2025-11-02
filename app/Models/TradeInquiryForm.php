<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TradeInquiryForm extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'trade_inquiry';
    protected $primarykey = 'id';
    protected $dates = ['deleted_at'];
}
 