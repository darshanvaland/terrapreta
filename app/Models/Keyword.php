<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Keyword extends Model
{
    protected $table = 'keyword';
    use SoftDeletes;
    protected $fillable = [
        'title',
        'status', 
        'category_desc', 
        'updated_at',
        'deleted_at'
    ];
}
