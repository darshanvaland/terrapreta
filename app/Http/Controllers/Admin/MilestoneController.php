<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Milestone;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Str;
use DataTables;
class MilestoneController extends Controller
{ 
    public function index(){
        return view('admin.milestone.index');
    }

    public function create(){
        return view('admin.milestone.create');  
    }

    public function Store(Request $request)
    {
        // Validation for image upload (not PDF)
        $validator = Validator::make($request->all(), [
            'milestone_year'    => 'required|string|max:255',
            'milestone_desc'    => 'required|string|max:500',
            'milestone_title'   => 'required|string|max:255',
            'milestone_status'  => 'nullable|in:Active,In-Active',
            'milestone_alt'     => 'required|string|max:255',
            'milestone_image'   => 'required|file|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the validation errors.');
        }

        try {
            
            $imagePath = ''; 
            // Handle image upload 
            if ($request->hasFile('milestone_image') && $request->file('milestone_image')->isValid()) {
                // Try with compression first
                $imagePath = storeImage($request->file('milestone_image'), 'admin/milestone');
                
                if (!$imagePath) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload image. Please try again.')
                        ->withInput();
                }
            } 

            // Now create the milestone
            $milestone = Milestone::create([
                'year'   => $request->milestone_year,
                'description'   => $request->milestone_desc,
                'status' => $request->milestone_status,
                'title'  => $request->milestone_title,
                'alt_tag'    => $request->milestone_alt,
                'image'  => $imagePath,
            ]);
            return redirect()->route('milestone')->with('success', 'Milestone created successfully!');
        } catch (\Exception $e) {
            \Log::error('MilestoneStore error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to create milestone: ' . $e->getMessage());
        }
    }  

    public function getData()
    {
        $milestone = Milestone::whereNull('deleted_at')->get();
        return DataTables::of($milestone)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                
                $editUrl = route('milestone.edit', $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">
                        <i class="icofont-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_milestone" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button> 
                '; 
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function Edit($id){
        $milestone = Milestone::find($id);
        return view('admin.milestone.edit' , compact('milestone'));
    }

    public function Destory($id){
        $milestone = Milestone::find($id);
        if(empty($milestone)){
            return response()->json([
                'result' => false,
                "message" => "Milestone Not Found."
            ]);
        }
        $milestone->delete();
        return response()->json([
            'result' => true,
            'message' => "Data Deleted."
        ]);
    }

 
    public function Update(Request $request, $id)
    {
       
        $validator = Validator::make($request->all(), [
            'milestone_year'    => 'required|string|max:255',
            'milestone_desc'    => 'required|string|max:500',
            'milestone_title'   => 'required|string|max:255',
            'milestone_status'  => 'required|in:Active,In-Active',
            'milestone_alt'     => 'required|string|max:255',
            'milestone_image'   => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048', 

            'milestone_desc'       => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // remove all HTML tags and whitespace
                    $plainText = trim(strip_tags($value));
                    if ($plainText === '') {
                        $fail("Description cannot be blank.");
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please correct the highlighted errors.');
        }

        try {
            // 2. Find the milestone
            $milestone = Milestone::findOrFail($id);

            $imagePath = $milestone->image;
            // Handle image upload 
            if ($request->hasFile('milestone_image') && $request->file('milestone_image')->isValid()) {
                // Try with compression first
                $imagePath = storeImage($request->file('milestone_image'), 'admin/milestone');
                
                if (!$imagePath) {
                    return redirect()->back()
                        ->with('error', 'Failed to upload image. Please try again.')
                        ->withInput();
                }
            } 

            // 4. Update milestone data
            $milestone->update([
                'year'        => $request->milestone_year,
                'title'       => $request->milestone_title,
                'description' => $request->milestone_desc,
                'status'      => $request->milestone_status,
                'alt_tag'     => $request->milestone_alt,
                'image'       => $imagePath, 
            ]);

            return redirect()->route('milestone')->with('success', 'Milestone updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Milestone update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update milestone: ' . $e->getMessage());
        }
    }

}
