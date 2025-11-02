<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category';
    use SoftDeletes;
    protected $fillable = [
        'index_id',
        'title',
        'sub_title',  
        'image', 
        'background_image',
        'url',
        'status',  
        'key_benefits',
        'meta_title',
        'meta_description',  
        'category_short_desc', 
        'category_desc',  
        'updated_at',
        'deleted_at'
    ];

    public function products()
    {
        return $this->hasMany(ProductMaster::class, 'category_url', 'url')
                    ->where('product_status', 'Active');
    }
}
