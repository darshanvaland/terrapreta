<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InquiryForm extends Model
{
    use HasFactory;
    protected $table = 'inquiry_form';
    protected $fillable = [
        'name', 'email', 'phone', 'country', 'message'
    ];
     protected $casts = [
        'services' => 'array', // auto cast JSON
    ];
}
