<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\KeyBenifits;
use Intervention\Image\ImageManager;

use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Str;
use DataTables;

class CategoryController extends Controller
{  
    public function index(){
        return view('admin.category.index');
    } 

    public function createCategory(){
        
        $data['keybenifits'] = KeyBenifits::where('status' , 'Active')->get();
        return view('admin.category.create' , compact('data'));
    }  

    

    public function CategoryStore(Request $request)
    {
        // Step 1: Validation with Laravel 12 syntax
        $validator = Validator::make($request->all(), [
            'title'               => 'required|string|max:255',
            'sub_title'               => 'required|string|max:255',
            'url'                   => 'required|string|max:255|unique:category,url',
            'image'               => 'required|file|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_title'          => 'required|string|max:255',
            'meta_description'    => 'required|string|max:500',
            'status'              => 'required|in:Active,In-Active',
            'key_benefits'                => 'required|array|min:1',
        ]);
        
        
        if ($validator->fails()) { 
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the validation errors.');
        }
        
        try { 
            $imagePath = '';
            $background_imagePath = '';
            
            $latest = Category::latest('index_id')->first();

            $index_id = $latest ? $latest->index_id + 1 : 1;
            // Handle image upload 
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                // Try with compression first
                $imagePath = storeImage($request->file('image'), 'admin/category');
                 
                if (!$imagePath) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload image. Please try again.')
                        ->withInput();
                }
            }

             // Handle image upload 
            if ($request->hasFile('backgorund_image') && $request->file('backgorund_image')->isValid()) {
                // Try with compression first
                $background_imagePath = storeImage($request->file('backgorund_image'), 'admin/category/background');
                 
                if (!$background_imagePath) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload image. Please try again.')
                        ->withInput();
                }
            }
            
            // Store in database using Laravel 12
            Category::create([
                'title'              => $request->input('title'),
                'sub_title'              => $request->input('sub_title'), 
                'url'                => $request->input('url'),
                'status'             => $request->input('status', 'Active'),
                'image'              => $imagePath, 
                'background_image'   => $background_imagePath, 
                'meta_title'         => $request->input('meta_title'),
                'meta_description'   => $request->input('meta_description'),
                'category_short_desc'   => $request->input('category_short_desc'),
                'category_desc'   => $request->input('category_desc'),
                'key_benefits'   => json_encode($request->input('key_benefits')),
                'index_id' => $index_id
            ]);  
            
            return redirect()->route('category')
                ->with('success', 'Category created successfully!');

        } catch (\Exception $e) {
            \Log::error('CategoryStore error: ' . $e->getMessage(), [
                'request_data' => $request->except(['image']),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Clean up uploaded image if database insert fails
            if (!empty($imagePath)) {
                $fullPath = public_path('admin/category/' . $imagePath);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }

            return redirect()->back()
                ->with('error', 'Failed to create category. Please try again.')
                ->withInput();
        }
    }

    public function getCategoryData()
    {
       $category = Category::whereNull('deleted_at')->get();
         
        return DataTables::of($category)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                 
                $editUrl = route('category.edit', $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">
                        <i class="icofont-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_category" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function EditCategory($id){
        $category = Category::find($id);
        $data['keybenifits'] = KeyBenifits::where('status' , 'Active')->get();
        return view('admin.category.edit',compact('category' , 'data'));
    }

    public function DestoryCategory($id){
        $category = Category::find($id);
        if(empty($category)){
            return response()->json([
                'result' => false,
                "message" => "Product Not Found."
            ]);
        }
        $category->delete();
        return response()->json([
            'result' => true,
            'message' => "Data Deleted."  
        ]);
    }

    public function UpdateCategory(Request $request, $id)
    {
        // Step 1: Validation
        $validator = Validator::make($request->all(), [
            'title'             => 'required|string',
            'sub_title'             => 'required|string',
            'meta_title'        => 'required|string',
            'key_benefits'                => 'required|array|min:1',
            'meta_description'       => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // remove all HTML tags and whitespace
                    $plainText = trim(strip_tags($value));
                    if ($plainText === '') {
                        $fail("Meta Description cannot be blank.");
                    }
                },
            ],
            'url'        => 'required|string|max:255|unique:category,url,' . $id,
            'image'      => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
           
            'status'            => 'required|in:Active,In-Active',
        ]); 
     
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the validation errors.');
        } 
 
        try {
            // Step 2: Find existing record
            $category = Category::findOrFail($id);

            $imagePath = $category->image;
            $background_imagePath =  $category->background_image;
            if ($request->file('image')) {
                // Call the helper function  helper path is App/Helper/helper.php
                $imagePath = storeImage($request->file('image'), 'admin/category');
            }

              // Handle image upload 
            if ($request->hasFile('backgorund_image') && $request->file('backgorund_image')->isValid()) {
                // Try with compression first
                $background_imagePath = storeImage($request->file('backgorund_image'), 'admin/category/background');
                 
                if (!$background_imagePath) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload image. Please try again.')
                        ->withInput();
                }
            }

            // Step 5: Update other fields
            $category->title            = $request->title;
            $category->sub_title            = $request->sub_title;
            $category->meta_title       = $request->meta_title;
            $category->meta_description = $request->meta_description;
            $category->image =  $imagePath;
            $category->background_image   = $background_imagePath;
            $category->url              = $request->url; 
            $category->status           = $request->status ?? 'Active';
            $category->category_short_desc              = $request->category_short_desc;
            $category->category_desc              = $request->category_desc;
            $category->key_benefits    = json_encode($request->key_benefits);
            $category->save();  

            return redirect()->route('category')->with('success', 'Category updated successfully!');
        } catch (\Exception $e) {
            \Log::error('CategoryUpdate error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update category: ' . $e->getMessage());
        }
    }
 
}
