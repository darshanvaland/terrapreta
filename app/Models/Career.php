<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $table = 'career_form';
    use SoftDeletes;
    protected $fillable = [
        'job_positions',
        'fullname', 
        'experience',
        'phone', 
        'email',
        'resume',  
        'message',
        'updated_at',
        'created_at'
    ];
}
