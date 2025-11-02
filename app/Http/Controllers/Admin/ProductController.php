<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductMaster;

use App\Models\Category;
use App\Models\Keyword;
use Illuminate\Support\Facades\Validator; 
use DataTables;
class ProductController extends Controller
{ 
    /**
     * Display a listing of the resource.
     * 
     * @return \Illuminate\Http\Response 
     */
    public function index(){
        return view('admin.product.index'); 
    }

    public function createProduct(){

        $data['category'] = Category::where('status' , 'Active')->get();
        $data['keyword'] = Keyword::where('status' , 'Active')->get();
        return view('admin.product.create' , compact('data' ));
    }
    public function ProductStore(Request $request)
    {
        
        $rules = [
            'category_url'  => 'required|string|max:255',
            'product_name'         => 'required|string|max:255',
            'product_code'         => 'nullable|string|max:100',
            'product_url'          => 'required|string|max:255|unique:product_masters,product_url',
            'meta_title'           => 'required|string|max:255',
            // 'image'             => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'images'                => 'required|array|min:1',
            'images.*'              => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'product_status'       => 'required|in:Active,In-Active',
            'w_s_price'            => 'nullable|numeric|min:0',
            'm_r_price'            => 'nullable|numeric|min:0',
            'meta_desc'            => 'required|string',
            'benifits'             => 'nullable|string', 
            'key_usp'              => 'nullable|string', 
            'usage'                => 'nullable|string', 
            'product_desc'         => 'nullable|string',
            'packaging'            => 'nullable|string',
            'hiro_section_desc'    => 'nullable|string',
            'grade'                => 'nullable',
            'keywords'             => 'required|array|min:1', 
        ]; 

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please correct the highlighted errors.');
        }
        try {
           
            $imagePaths = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    if ($file->isValid()) {
                        $path = storeImage($file, 'admin/product');
                        if ($path) {
                            $imagePaths[] = $path;
                        }
                    }
                }
            }

            $brochure_pdf_Path = ''; 
            if ($request->hasFile('brochure_pdf') && $request->file('brochure_pdf')->isValid()) {
                $brochure_pdf_Path = storePDFWithOriginalName($request->file('brochure_pdf'), 'admin/product/brochure');
                if (!$brochure_pdf_Path) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload brochure_pdf. Please try again.')
                        ->withInput();
                } 
            }

            $TDS_pdf_Path = ''; 
            if ($request->hasFile('tds_pdf') && $request->file('tds_pdf')->isValid()) {
                $TDS_pdf_Path = storePDFWithOriginalName($request->file('tds_pdf'), 'admin/product/tds');
                if (!$TDS_pdf_Path) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload TDS. Please try again.')
                        ->withInput();
                } 
            }
 
            $MSDS_pdf_Path = ''; 
            if ($request->hasFile('msds_pdf') && $request->file('msds_pdf')->isValid()) {
                $MSDS_pdf_Path = storePDFWithOriginalName($request->file('msds_pdf'), 'admin/product/msds');
                if (!$MSDS_pdf_Path) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload MSDS. Please try again.')
                        ->withInput();
                } 
            }

            // ✅ Save Product
            $product = new ProductMaster();
            $product->category_url        = $request->category_url;
            $product->product_name        = $request->product_name;
            $product->product_code        = $request->product_code;
            $product->product_url         = $request->product_url;
            $product->meta_title          = $request->meta_title;
            $product->image               = json_encode($imagePaths);
            $product->product_status      = $request->product_status;
            $product->meta_desc           = $request->meta_desc;
            $product->benifits  = $request->benifits;
            $product->key_usp  = $request->key_usp;
            $product->product_usage  = $request->usage;
            $product->product_desc        = $request->product_desc; 
            $product->packaging        = $request->packaging; 
            $product->grade        = $request->grade; 
            $product->brochure_pdf        = $brochure_pdf_Path; 
            $product->msds_pdf        = $MSDS_pdf_Path; 
            $product->tds_pdf        = $TDS_pdf_Path; 
            $product->keywords              = json_encode($request->keywords);
            $product->hiro_section_desc              = $request->hiro_section_desc;
            $product->color_code              = $request->color_code;
            $product->save();

            return redirect()->route('product')
                ->with('success', 'Product created successfully!');

        } catch (\Exception $e) {
            \Log::error('Product creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to save product: ' . $e->getMessage());
        }
    }


 
    public function getProductData()
    {
        $product = ProductMaster::orderBy('id', 'desc')->get(); 
 

        return DataTables::of($product)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                
                $editUrl = route('product.edit', $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">
                        <i class="icofont-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_product" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function EditProduct($id){
        $data['category'] = Category::where('status' , 'Active')->get();
        $data['product'] = ProductMaster::find($id);
        $data['keyword'] = Keyword::where('status' , 'Active')->get();
        return view('admin.product.edit' , compact('data'));
    }

    public function DestoryProduct($id){
        $product = ProductMaster::find($id);
        if(empty($product)){
            return response()->json([
                'result' => false, 
                "message" => "Product Not Found."
            ]);
        }
        $product->delete();
        return response()->json([
            'result' => true,
            'message' => "Data Deleted."
        ]);
    }


    public function UpdateProduct(Request $request, $id)
    {
        $rules = [
            'category_url'         => 'required|string',
            'product_name'         => 'required|string|max:255',
            'product_code'         => 'nullable|string|max:100',
            'product_url'          => 'required|string|max:255|unique:product_masters,product_url,' . $id,
            'meta_title'           => 'required|string|max:255',
            'image'          => 'nullable|array',
            'image.*'        => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'details_image'          => 'nullable',
            
            'product_status'       => 'required|in:Active,In-Active',
            'meta_desc'       => [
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
            'benifits'   => 'nullable|string',
            'key_usp'   => 'nullable|string',
            'usage'   => 'nullable|string',
            'product_desc'         => 'nullable|string',
            'packaging'             => 'nullable|string', 
            'grade'                 => 'nullable',
            'hiro_section_desc'                 => 'nullable',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            \Log::info($validator->errors());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please correct the highlighted errors.');
        }

        try {
            $product = ProductMaster::findOrFail($id);
 
            // $imagePath = $product->image; 
                $existingImages = $request->input('existing_images', []); // those not removed

                // Handle new uploads
                if ($request->hasFile('image')) {
                    foreach ($request->file('image') as $file) {
                        if ($file->isValid()) {
                            $path = storeImage($file, 'admin/product');
                            if ($path) {
                                $existingImages[] = $path;
                            }
                        }
                    }
                }
                // Save final image array as JSON
                $product->image = json_encode($existingImages);
            // $details_path = $product->details_image ?? null;

            // // Handle image upload 

            $brochure_pdf_Path = $product->brochure_pdf; 
            if ($request->hasFile('brochure_pdf') && $request->file('brochure_pdf')->isValid()) {
                $brochure_pdf_Path = storePDFWithOriginalName($request->file('brochure_pdf'), 'admin/product/brochure');
                if (!$brochure_pdf_Path) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload brochure_pdf. Please try again.')
                        ->withInput();
                } 
            }
 
            $TDS_pdf_Path = $product->tds_pdf; ; 
            if ($request->hasFile('tds_pdf') && $request->file('tds_pdf')->isValid()) {
                $TDS_pdf_Path = storePDFWithOriginalName($request->file('tds_pdf'), 'admin/product/tds');
                if (!$TDS_pdf_Path) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload TDS. Please try again.')
                        ->withInput();
                } 
            }
 
            $MSDS_pdf_Path = $product->msds_pdf; ; 
            if ($request->hasFile('msds_pdf') && $request->file('msds_pdf')->isValid()) {
                $MSDS_pdf_Path = storePDFWithOriginalName($request->file('msds_pdf'), 'admin/product/msds');
                if (!$MSDS_pdf_Path) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload MSDS. Please try again.')
                        ->withInput();
                } 
            }

            $product->category_url        = $request->category_url;
            $product->product_name        = $request->product_name;
            $product->product_code        = $request->product_code;
            $product->product_url         = $request->product_url;
            $product->meta_title          = $request->meta_title;
            $product->product_status      = $request->product_status;
            $product->meta_desc           = $request->meta_desc;
            $product->benifits  = $request->benifits;
            $product->key_usp  = $request->key_usp;
            $product->product_usage  = $request->usage;
            $product->product_desc        = $request->product_desc; 
            $product->packaging        = $request->packaging; 
            $product->grade        = $request->grade; 
            // $product->details_image = $details_path;
            $product->keywords              = json_encode($request->keywords);
            $product->brochure_pdf        = $brochure_pdf_Path; 
            $product->msds_pdf        = $MSDS_pdf_Path; 
            $product->tds_pdf        = $TDS_pdf_Path; 
            $product->hiro_section_desc              = $request->hiro_section_desc;
            $product->color_code              = $request->color_code;
            $product->save(); 

            return redirect()->route('product')
                ->with('success', 'Product updated successfully!'); 

        } catch (\Exception $e) {
            \Log::error('Product update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

}
