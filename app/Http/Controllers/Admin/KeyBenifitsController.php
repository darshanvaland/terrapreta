<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KeyBenifits;
use Illuminate\Support\Facades\Validator;
use DataTables;
class KeyBenifitsController extends Controller
{
    public function index(){
        return view("admin.key_benifits.index");
    }

    public function StoreUpdate(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'title'   => 'required|string|max:255|unique:key_benifits,title,' . $request->keybenifits_id,
            'status' => 'required|in:Active,In-Active',
        ]);
  
        if ($validator->fails()) { 
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Update if keybenifits_id exists, else create new
        $key_benifits = KeyBenifits::updateOrCreate(
            ['id' => $request->keybenifits_id], // Condition: update if this ID exists
            [
                'title'   => $request->title,
                'description'   => $request->description,
                'status' => $request->status
            ]
        );

        return response()->json([
            'status'  => true,
            'message' => $request->keybenifits_id ? 'Key Benifits updated successfully.' : 'Key Benifits created successfully.',
            'data'    => $key_benifits
        ]);
    }


    public function getData(){
        $key_benifits = KeyBenifits::orderBy('id', 'desc')->get(); 


        return DataTables::of($key_benifits)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                
                return '
                    <button type="button" class="btn btn-outline-primary btn-sm edit_key_benifits" data-id="' . $row->id . '">
                        <i class="icofont-edit"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_key_benifits" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function Destory($id){
        $key_benifits = KeyBenifits::find($id);
        if(empty($key_benifits)){
            return response()->json([
                'result' => false,
                "message" => "key Benifits Not Found."
            ]);
        }
        $key_benifits->delete();
        return response()->json([
            'result' => true,
            'message' => "Data Deleted."
        ]);
    }

    public function edit($id)
    {
        $key_benifits = KeyBenifits::find($id);
        if ($key_benifits) {
            return response()->json([
                'status' => true, 
                'data' => $key_benifits
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Key Benifits not found.'
            ], 404);
        }
    }

}
