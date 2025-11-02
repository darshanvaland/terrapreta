<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Blogs extends Model
{
    protected $table = 'blogs';
    use SoftDeletes;
    protected $fillable = [
        'title',
        'short_description',
        'front_image',
        'detail_image',
        'url',
        'cta_image', 
        'cta_text',
        'date',
        'meta_title',
        'meta_description',
        'detail_description',
        'status',
        'conclusion',
        'updated_at',
        'deleted_at'
    ];
}
 