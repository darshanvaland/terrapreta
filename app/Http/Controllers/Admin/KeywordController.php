<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Keyword;
use Illuminate\Support\Facades\Validator;
use DataTables;
class KeywordController extends Controller
{
    public function index(){
        return view("admin.keywords.index");
    }

    public function StoreUpdate(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'title'   => 'required|string|max:255|unique:keyword,title,' . $request->keyword_id,
            'status' => 'required|in:Active,In-Active',
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Update if keyword_id exists, else create new
        $keyword = Keyword::updateOrCreate(
            ['id' => $request->keyword_id], // Condition: update if this ID exists
            [
                'title'   => $request->title,
                'status' => $request->status
            ]
        );

        return response()->json([
            'status'  => true,
            'message' => $request->keyword_id ? 'Keyword updated successfully.' : 'Keyword created successfully.',
            'data'    => $keyword
        ]);
    }


    public function getData(){
        $keyword = Keyword::orderBy('id', 'desc')->get(); 


        return DataTables::of($keyword)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                
                return '
                    <button type="button" class="btn btn-outline-primary btn-sm edit_keyword" data-id="' . $row->id . '">
                        <i class="icofont-edit"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_keyword" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function Destory($id){
        $keyword = Keyword::find($id);
        if(empty($keyword)){
            return response()->json([
                'result' => false,
                "message" => "keyword Not Found."
            ]);
        }
        $keyword->delete();
        return response()->json([
            'result' => true,
            'message' => "Data Deleted."
        ]);
    }

    public function edit($id)
    {
        $keyword = Keyword::find($id);
        if ($keyword) {
            return response()->json([
                'status' => true, 
                'data' => $keyword
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Keyword not found.'
            ], 404);
        }
    }

}
