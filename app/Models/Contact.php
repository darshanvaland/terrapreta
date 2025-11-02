<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $table = 'contact';
    protected $primarykey = 'id';
    protected $dates = ['deleted_at'];
 
    protected $fillable = ['name',
        'company_name', 'email', 'number', 'subject', 'country', 'interested_in' ,'activity' , 'message']; 
}
