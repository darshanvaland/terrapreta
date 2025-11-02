<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ProductMaster;
use Illuminate\Support\Facades\Validator; 
use App\Models\ProductEnquiry; 
use App\Models\Jobs; 
use App\Models\Career;

class CarrerMasterController extends Controller
{
    public function Career() 
    {      
        $job_lists = Jobs::where('status' , 'Active')->get();
        $metatitle = "Careers at Terrapreta – Join Our Agro Solutions Team";  
        $metadescription = "Explore career opportunities at Terrapreta Agrovet. Join our team to innovate in sustainable agriculture and contribute to impactful agro-solutions.";  
        return view('front.career', compact('metatitle', 'metadescription' , 'job_lists' ));
    }
    
    public function CareerDetails($job_url){
        $job_detials = Jobs::where('status' , 'Active')->where('url' , $job_url)->first();
        $job_lists = Jobs::where('status' , 'Active')->where('url' ,'!=' , $job_url)->get();
        $title = "";   
        $description = "";  
        return view('front.career-details', compact('title', 'description' , 'job_detials' , 'job_lists' ));
    }
    public function CareerStore(Request $request){
 
        $resume_Path = '' ; 
        if ($request->hasFile('resume') && $request->file('resume')->isValid()) {
            $resume_Path = storePDFWithOriginalName($request->file('resume'), 'front/resume');
            if (!$resume_Path) {
                return redirect()->back()
                    ->with('error', 'Failed to upload MSDS. Please try again.')
                    ->withInput();
            } 
        }


        $career = new Career();
        $career->job_positions = $request->job_position;
        $career->fullname = $request->full_name;
        $career->experience = $request->experience;
        $career->phone = $request->contact_number;
        $career->email = $request->email;
        $career->resume = $resume_Path; 
        $career->message = $request->message;

        $career->save();

        return redirect()->route('thankyou')->with('success', 'Your enquiry has been submitted successfully.');
    }
    

    
}
