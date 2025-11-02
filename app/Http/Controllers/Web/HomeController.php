<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Country;
use App\Models\ProductMaster;
use App\Models\Blogs;
use Intervention\Image\ImageManager;
use App\Models\RequestQuate;
use App\Services\GoogleSheetService;
class HomeController extends Controller 
{ 
    public function index()   
    {
        $metatitle = "Terrapreta: Bio-Solutions for Sustainable Soil";  
        $metadescription = "Discover Terrapreta’s range of bio-fungicides & beneficial microbes that enrich soil naturally and increase crop yield.";  
        $products =   ProductMaster::where('product_status' , 'Active')->orderBy('index_id' , 'ASC')->get();   
        $blogs =  Blogs::where('status' , 'Active')->orderBy('id','desc')->take(2)->get();
        return view('front.dashboard',compact('metatitle','metadescription' , 'products' , 'blogs'));
    }
 
   
     
    public function Thankyou()
    {
        $metatitle = "";
        $metadescription = "";

        return view('front.thank-you',compact('metatitle','metadescription'));
    } 

    public function About()
    {
       $metatitle="About Terrapreta – Innovative Agro Solutions Company";
       $metadescription="Terrapreta is a leading agro solutions company providing biofertilizers, plant growth promoters, and sustainable crop solutions for healthier, higher-yielding plants."; 

        return view('front.about',compact('metatitle','metadescription'));
    }

    public function Blogs()
    {
        $metatitle= "Blogs – Insights on Sustainable Agriculture";
        $metadescription= "Explore Terrapreta's blog for expert articles, research, and insights on sustainable agriculture, biofertilizers, and innovative crop solutions.";
        
        $blogdata = Blogs::wherenull('deleted_at')->get();
        return view('front.blogs',compact('metatitle','metadescription','blogdata'));
    }

    public function BlogsDetails($url) 
    {
        $blogdetail = Blogs::whereNull('deleted_at')->where('url', $url)->first();

        $metatitle = $blogdetail->meta_title ?? '';
        $metadescription = $blogdetail->meta_description ?? '';

        return view('front.blog-details',compact('metatitle','metadescription','blogdetail'));
    }

    public function contact()
    {
        
        $metatitle="Contact Terrapreta International Pvt Ltd."; 
        $metadescription="Get in touch with Terrapreta International Pvt Ltd Agrovet for inquiries, support, or collaborations. Find our Ahmedabad office details and contact info.";

        return view('front.contact-us',compact('metatitle', 'metadescription'));
    }

    

    
    public function Category(){
        $metatitle = "Terrapreta Product Categories – Fertilizers & Agro Solutions";
        $metadescription = "Explore Terrapreta's diverse product categories including BioNativ, TerraPure, Liquid, Prosolu, and TerraSmart. Find fertilizers, bio-pesticides, and plant growth promoters.";
        $categorys = Category::where('status' , 'Active')->orderBy('index_id' , 'ASC')->get(); ;
        return view('front.category_list', compact('metatitle','metadescription' , 'categorys'));

    }

    

    

    public function privacy()
    {
        $metatitle="Privacy Policy – Terrapreta International Pvt Ltd.";
        $metadescription="Review how Terrapreta International Pvt Ltd. collects, uses, and protects your personal information. Understand your privacy rights and our data practices.";

        return view('front.privacy-policy', compact('metatitle','metadescription'));
    }

    

    public function termscondition()
    { 
        $metatitle="Terms & Conditions – Terrapreta International Pvt Ltd.";
        $metadescription="Review the terms and conditions governing the use of Terrapreta International Pvt Ltd.'s website and services, including user responsibilities and legal disclaimers.";
        
        return view('front.terms-condition', compact('metatitle','metadescription'));
    }
    public function Joureny()
    {
        $metatitle="Our Terrapreta Journey – Innovating Sustainable Agriculture";
        $metadescription="Discover Terrapreta's journey from inception to becoming a leader in sustainable agro-solutions, committed to enhancing global agriculture through innovation.";

        return view('front.joureny',compact('metatitle','metadescription'));
    }
    

    public function getCountries(Request $request) 
    { 
        if ($request->has('exact')) {
            return response()->json([
                'results' => Country::where('name', $request->exact)
                    ->selectRaw('id, name as text')
                    ->get()
            ]);
        }

        if ($request->has('term')) {
            $term = $request->term;
            return response()->json([
                'results' => Country::where('name', 'LIKE', "%{$term}%")
                    ->selectRaw('id, name as text')
                    ->orderBy('name')
                    ->get()
            ]); 
        }

        // Return all countries if no parameters are given
        return response()->json([
            'results' => Country::selectRaw('id, name as text')
                ->orderBy('name')
                ->get()
        ]);
    }
    
    public function showCaptcha(Request $request)
    {
        $width = 150;
        $height = 60;

        // Generate random captcha text
        $characters = '0123456789'; // Only numbers like in your image
        $captcha_text = '';
        for ($i = 0; $i < 4; $i++) { // 4 digits like your example
            $captcha_text .= $characters[rand(0, strlen($characters) - 1)];
        }
 
        // Store captcha in session
        session(['captcha_code' => $captcha_text]);
 
        // Create ImageManager with GD driver
        $manager = ImageManager::gd();
        $img = $manager->create($width, $height)->fill('#f8f8f8'); // Light gray background

        // Add colorful background dots
        $colors = ['#f0dcdbff', '#ceebf5ff', '#daf1daff', '#c5c1adff', '#e7c5e7ff', '#b8b59bff', '#cab6afff'];
        
        for ($i = 0; $i < 80; $i++) {
            $color = $colors[array_rand($colors)];
            $x = rand(0, $width);
            $y = rand(0, $height);
            
            // Create small circles instead of single pixels
            $img->drawCircle($x, $y, function ($circle) use ($color) {
                $circle->radius(rand(1, 3));
                $circle->background($color);
            });
        }
        
        // Add some subtle gray dots for texture
        for ($i = 0; $i < 30; $i++) {
            $img->drawPixel(rand(0, $width), rand(0, $height), '#e0e0e0');
        }

        // Add some very light noise lines
        for ($i = 0; $i < 3; $i++) {
            $img->drawLine(function($line) use ($width, $height) {
                $line->from(rand(0, $width), rand(0, $height))
                    ->to(rand(0, $width), rand(0, $height))
                    ->color('#eeeeee');
            });
        }

        // Add each digit with spacing like in your image
        $start_x = 20;
        $spacing = 35;
        
        for ($i = 0; $i < strlen($captcha_text); $i++) {
            $char = $captcha_text[$i];
            $x = $start_x + ($i * $spacing); 
            
            // Add slight random offset for each character
            $offset_x = rand(-3, 3);
            $offset_y = rand(-2, 2);
            
            $img->text($char, $x + $offset_x, 35 + $offset_y, function ($font) {
                $font->filename(public_path('front/font/Roboto-Black.ttf'));
                $font->size(28);
                $font->color('#666666'); // Dark gray text
                $font->align('center');
                $font->valign('center');
            });
        }
        return $img->toPng();
    }

    public function verifyCaptcha(Request $request)
    {
        $userInput = $request->input('custom_captcha'); // value from input
        $captchaCode = session('captcha_code'); // value stored in session

        if ($userInput === $captchaCode) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false, 'message' => 'Captcha incorrect']);
        }
    }
    
    public function RequestQuate(Request $request , GoogleSheetService $sheetService)
    {
        try {
            $request_quate = new RequestQuate();
            $request_quate->name = $request->name;
            $request_quate->company_name = $request->company;
            $request_quate->category = $request->category;
            $request_quate->contact = $request->contact;
            $request_quate->email = $request->email;
            $request_quate->message = $request->message;
            $request_quate->save();

            $sheetData = [
                'form_type'     => 'Request Quote',
                'name'          => $request->name ?? '',
                'company_name'  => $request->company ?? '',
                'category'      => $request->category ?? '',
                'contact'       => $request->contact ?? '',
                'email'         => $request->email ?? '',
                'country'       => '',
                'product_name'  => '',
                'subject'       => '',
                'message'       => $request->message ?? '',
            ];


            $sheetService->send($sheetData);

            return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully!');
        } catch (\Exception $e) {
            Log::error('Request Quote error', ['error' => $e->getMessage()]);
            return redirect()->route('thankyou')->with('error', 'An error occurred. Please try again.');
        }
    }
    
    public function contactstore(Request $request , GoogleSheetService $sheetService)
    {
        try {
            $post = new Contact;
            $post->name = $request->name;
            $post->email = $request->email;
            $post->number = $request->contact;
            $post->company_name = $request->company;
            $post->subject = $request->subject;
            $post->interested_in = $request->interest;
            $post->activity = $request->activity;
            $post->country = $request->country;
            $post->message = $request->message ?? '';
            $post->save();

            $sheetData = [
                'form_type'     => 'Contact Form',
                'name'          => $request->name ?? '',
                'company_name'  => $request->company ?? '',
                'category'      => '',
                'contact'       => $request->contact ?? '',
                'email'         => $request->email ?? '',
                'country'       => $request->country ?? '',
                'product_name'  => '',
                'subject'       => $request->subject ?? '',
                'message'       => $request->message ?? '',
            ];


            $sheetService->send($sheetData);

            return redirect()->route('thankyou')->with('success', 'Quote submitted successfully!');
        } catch (\Exception $e) {
            Log::error('Contact form error', ['error' => $e->getMessage()]);
            return redirect()->route('thankyou')->with('error', 'An error occurred. Please try again.');
        }
    }
}
