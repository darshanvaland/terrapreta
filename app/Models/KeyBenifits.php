<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class KeyBenifits extends Model
{
    protected $table = 'key_benifits';
    use SoftDeletes;
    protected $fillable = [ 
        'title',
        'status', 
        'description',
        'category_desc', 
        'updated_at',
        'deleted_at'
    ];
}
