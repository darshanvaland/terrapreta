<?php

//=================Admin===============
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\BlogsController; 
use App\Http\Controllers\Admin\MilestoneController;

use App\Http\Controllers\Admin\CategoryController;

use App\Http\Controllers\Admin\JobsController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\KeywordController;
 use App\Http\Controllers\Admin\KeyBenifitsController;
//=================WEB=================    
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductMasterController;
use App\Http\Controllers\Web\CarrerMasterController;

 

    Route::get('/', [HomeController::class, 'index'])->name('front.home');
    Route::get('/about-us' , [HomeController::class , 'About'])->name('front.about');
    Route::get('/joureny' , [HomeController::class , 'Joureny'])->name('front.joureny');
    Route::get('/contact' , [HomeController::class , 'Contact'])->name('front.contact');
    Route::get('/blogs' , [HomeController::class , 'Blogs'])->name('front.blogs');
    route::get('/blogs/{url}' , [HomeController::class , 'BlogsDetails'])->name('front.blog.details');
    route::get('/product/{category_url}' , [ProductMasterController::class ,'Index'])->name('front.product');
    route::get('/product-details/{product_url}' ,[ProductMasterController::class ,'productDetails'])->name('front.product.deatils');
    
    Route::get('/captcha-image', [HomeController::class, 'showCaptcha'])->name('captcha.image');
    Route::post('/verify-captcha', [HomeController::class, 'verifyCaptcha'])->name('captcha.verify');
    Route::Post('/product-inquiry' , [ProductMasterController::class ,'productInquiryStore'])->name('product.inquiry');
    Route::get('/get-countries', [HomeController::class, 'getCountries'])->name('get.countries');
    route::post('/contact/store' , [HomeController::class, 'contactstore'])->name('contact.store');
    route::get('/product-category' , [HomeController::class , 'Category'])->name('front.category');
    route::get('/thank-you' , [HomeController::class , 'Thankyou'])->name('thankyou');
    
    //carrer page
    route::get('/career' , [CarrerMasterController::class , 'Career'])->name('front.career');
    route::get('/career-details/{job_url}' ,[CarrerMasterController::class , 'CareerDetails'] )->name('front.career.details');
    route::post('/carrer-store' , [CarrerMasterController::class , 'CareerStore'])->name('carrer.store');
    route::post('/request_quate' , [HomeController::class , 'RequestQuate'])->name('request_quate');
    Route::get('/privacy-policy' , [HomeController::class , 'privacy'])->name('front.privacy.policy');
    Route::get('/terms-condition' , [HomeController::class , 'termscondition'])->name('front.terms.condition');
    
    Route::middleware('guest')->group(function(){
        Route::get('/register' , [LoginController::class , 'register_page'])->name('register');
        Route::post('/register' , [LoginController::class , 'register'])->name('register');
        Route::get('/login',[LoginController::class , 'login_page'])->name('login'); 
        Route::Post('/login',[LoginController::class , 'login'])->name('login'); 
    }); 
    
    // that is access for admin and super admin;
    Route::middleware(['auth' , 'role:admin,super_admin'])->prefix('admin')->group(function(){
        Route::get('/' , [DashboardController::class , 'index'])->name('dashboard');
        Route::post('/logout' , [LoginController::class , 'logout'])->name('logout');

        
        // keyword
        route::get('keyword' , [KeywordController::class , 'index'])->name('keyword');
        Route::POST('/add/keyword' , [KeywordController::class , 'StoreUpdate'])->name('keywordStoreAndUpdate');
        Route::get("/get-keyword-Data" , [KeywordController::class , "getData"])->name('keyword_get_data');
        Route::get('/edit/keyword/{id}' , [KeywordController::class , 'Edit'])->name('keyword.edit');
        Route::delete("/delete/keyword/{id}" , [KeywordController::class , 'Destory'])->name('keyword.delete');

        
        //milestone 
        Route::get('/milestone' , [MilestoneController::class , 'index'])->name('milestone');
        Route::get('/add/milestone' , [MilestoneController::class , 'create'])->name('milestone.addmilestone');
        Route::post('/milestone/store' , [MilestoneController::class , "Store"])->name('milestone.store');
        Route::get("/get-milestone-Data" , [MilestoneController::class , "getData"])->name('getmilestoneData');
        Route::get('/edit/milestone/{id}' , [MilestoneController::class , 'Edit'])->name('milestone.edit');
        Route::delete("/delete/milestone/{id}" , [MilestoneController::class , 'Destory'])->name('milestone.delete');
        Route::put('/update/milestone/{id}' , [MilestoneController::class , 'Update'])->name('milestone.update');

        
        //Jobs
        route::get('/jobs', [JobsController::class , 'index'])->name('jobs');
        route::get('/add/jobs' , [JobsController::class , 'createJobs'])->name('jobs.addJobs');
        route::post('/jobs/store' , [JobsController::class , "JobsStore"])->name('jobs.store');
        route::get("/getjobsData" , [JobsController::class , "getJobsData"])->name('getJobsData');
        route::get('/edit/jobs/{id}' , [JobsController::class , 'EditJobs'])->name('jobs.edit');
        route::delete("/delete/jobs/{id}" , [JobsController::class , 'DestoryJobs'])->name('jobs.delete');
        route::put('/update/jobs/{id}' , [JobsController::class , 'UpdateJobs'])->name('jobs.update');
        
        // key Benifits
        route::get('key-benifits' , [KeyBenifitsController::class , 'index'])->name('keyBenifits');
        Route::POST('/add/key-benifits' , [KeyBenifitsController::class , 'StoreUpdate'])->name('keybenifitsStoreAndUpdate');
        Route::get("/get-key-benifits-Data" , [KeyBenifitsController::class , "getData"])->name('keybenifits_get_data');
        Route::get('/edit/key-benifits/{id}' , [KeyBenifitsController::class , 'Edit'])->name('keybenifits.edit');
        Route::delete("/delete/key-benifits/{id}" , [KeyBenifitsController::class , 'Destory'])->name('keybenifits.delete');




        //Blogs 
        Route::get('/blogs' , [BlogsController::class , 'index'])->name('blogs');
        Route::get('/add/blogs' , [BlogsController::class , 'createBlogs'])->name('blogs.addBlogs');
        Route::post('/blogs/store' , [BlogsController::class , "BlogsStore"])->name('blogs.store');
        Route::get("/getBlogsData" , [BlogsController::class , "getBlogsData"])->name('getBlogsData');
        Route::get('/edit/blogs/{id}' , [BlogsController::class , 'EditBlogs'])->name('blogs.edit');
        Route::delete("/delete/blogs/{id}" , [BlogsController::class , 'DestoryBlogs'])->name('blogs.delete');
        Route::put('/update/blogs/{id}' , [BlogsController::class , 'UpdateBlogs'])->name('blogs.update');

       

        //category 
        Route::get('/category' , [CategoryController::class , 'index'])->name('category');
        Route::get('/add/category' , [CategoryController::class , 'createCategory'])->name('category.addCategory');
        Route::post('/category/store' , [CategoryController::class , "CategoryStore"])->name('category.store');
        Route::get("/getCatgoryData" , [CategoryController::class , "getCategoryData"])->name('getCategoryData');
        Route::get('/edit/category/{id}' , [CategoryController::class , 'EditCategory'])->name('category.edit');
        Route::delete("/delete/category/{id}" , [CategoryController::class , 'DestoryCategory'])->name('category.delete');
        Route::put('/update/category/{id}' , [CategoryController::class , 'UpdateCategory'])->name('category.update');

        
        //product Crud 
        route::get('/product' , [ProductController::class , 'index'])->name('product');
        route::get('/add/product' , [ProductController::class , 'createProduct'])->name('product.addProduct');
        route::post('/product/store' , [ProductController::class , "ProductStore"])->name('product.store');
        route::get("/getProductData" , [ProductController::class , "getProductData"])->name('getProductData');
        route::get('/edit/product/{id}' , [ProductController::class , 'EditProduct'])->name('product.edit');
        route::delete("/delete/product/{id}" , [ProductController::class , 'DestoryProduct'])->name('product.delete');
        route::Post('/update/product/{id}' , [ProductController::class , 'UpdateProduct'])->name('product.update');
        
        
    });  
    

     
 

    // that is only for front-user  
    route::middleware(['auth' , 'role:sales'])->group(function(){
        route::get('/front-dashboard' , function() {
            return 'Front-user'; 
        });
        // route::post('/logout' , [LoginController::class , 'logout'])->name('logout');

    }); 