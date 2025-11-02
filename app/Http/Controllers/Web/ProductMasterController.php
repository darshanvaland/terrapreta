<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ProductMaster;
use Illuminate\Support\Facades\Validator;
use App\Models\ProductEnquiry;
use App\Models\KeyBenifits;
use App\Services\GoogleSheetService;
class ProductMasterController extends Controller
{
    public function Index($category_url) 
    {      
        $category = Category::where('status' , 'Active')->where('url' , $category_url)->first();
        $products = ProductMaster::where('product_status' , 'Active')->where('category_url' , $category_url)->get();
        
        $key_benifits_array = json_decode($category->key_benefits , true) ?? [];
        $key_benifits = KeyBenifits::where('status' , 'Active')
                                ->whereIN('title' , $key_benifits_array)
                                ->get();
        
                    
        $metatitle = $category->meta_title ?? '';  
        $metadescription = $category->meta_description ?? '';  
        return view('front.product', compact('metatitle', 'metadescription' , 'category' , 'products' , 'key_benifits'));
    }
 
    

    public function productDetails($product_url){
        $product_details = ProductMaster::where('product_status' , 'Active')->where('product_url' , $product_url)->first();
        $metatitle = $product_details->meta_title ?? '';
        $metadescription = $product_details->meta_desc ?? '';
        $category = Category::where('status' , 'Active')->where('url' ,$product_details->category_url )->first();
        
        $similer_products = ProductMaster::where('product_status' , 'Active')
                                                ->where('id' ,'!=' , $product_details->id)
                                                ->where('category_url' , $category->url)->get();
        // return $similer_product;
        return view('front.product-details' , compact('metatitle', 'metadescription' , 'product_details' , 'category' , 'similer_products'));
    }


    public function productInquiryStore(Request $request , GoogleSheetService $sheetService)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'contact' => 'required|digits_between:10,15',
            'email' => 'required|email|max:60',
            'product_name' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        ProductEnquiry::create([
            'name' => $request->name,
            'contact' => $request->contact,
            'email' => $request->email,
            'product_name' => $request->product_name,
            'message' => $request->message,
        ]);

        $sheetData = [
            'form_type'     => 'Product Inquiry',
            'name'          => $request->name ?? '',
            'company_name'  => '',
            'category'      => '',
            'contact'       => $request->contact ?? '',
            'email'         => $request->email ?? '',
            'country'       => '',
            'product_name'  => $request->product_name ?? '',
            'subject'       => '',
            'message'       => $request->message ?? '',
        ];


        $sheetService->send($sheetData);

        return redirect()->route('thankyou')->with('success', 'Your enquiry has been submitted successfully.');
    }
}
