<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class ProductMaster extends Model
{
    protected $table = 'product_masters';
    use SoftDeletes;
    protected $fillable = [
        'id',  
        'category_url',
        'product_name', 
        'product_code',
        'product_url',
        'meta_title', 
        'product_status',
        'keywords',
        'meta_desc',
        'benifits',
        'key_usp',
        'product_usage',
        'product_desc',
        'hiro_section_desc',
        'brochure_pdf',
        'color_code',
        'msds_pdf',
        'tds_pdf', 
        'image',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_url', 'url');
    }
     
   
}
 