<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductMaster;
use App\Models\ProductEnquiry;
use App\Models\Application;

class DashboardController extends Controller
{
    public function index(){

        $product_count = ProductMaster::where('product_status' , 'Active')->count();
        $product_inquiry = ProductEnquiry::count();
        return view("admin.dashboard.index" , compact('product_count' , 'product_inquiry'));
    }
}
