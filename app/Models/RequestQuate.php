<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class RequestQuate extends Model
{
    protected $table = 'quote_form';
    use SoftDeletes;
    protected $fillable = [
        'name',
        'company_name', 
        'category',
        'contact', 
        'email', 
        'message',  
        'updated_at',
        'created_at'
    ];
}
