@include('layouts.frontheader')
<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/about_banner.png')}}" alt="" class="img-fluid w-100">
        <div class="col-lg-10 banner_txt">
            <h1 class="main_head">{{ $category->title }}</h1>
            <p>{!! $category->category_short_desc !!}</p>
            <a href="{{ route('front.contact') }}" class="comman_btn">Enquiry Now</a>
        </div>
    </div>
</section>
<section class="mt-100">
    <div class="container">
        <div class="mb-3 mb-md-5">
                <h2 class="main_head_black text-start mb-3">{{ $category->sub_title }}</h2>
                <p>{!! $category->category_desc !!}</p>
        </div> 
        <div class="category_wrapper">
            <div class="row">
                @foreach ($products as $product) 
                
                    <div class="col-lg-3 mb-4 mb-md-5">
                        <div class="product_card">
                        @php
                        // Handle both single and multiple image cases
                            $imageData = $product->image;
                            $firstImage = '';

                            if ($imageData) {
                                // Try to decode JSON
                                $decoded = json_decode($imageData, true);
                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                    $firstImage = $decoded[0] ?? ''; // get first image
                                } else {
                                    $firstImage = $imageData; // single image
                                }

                                // Clean any quotes if present
                                $firstImage = str_replace(['"', "'"], '', $firstImage);
                            }
                        @endphp

                    <div class="prod_img_wrapper card-hover-effect">
                        <div class="prod_btn">
                            <a href="javascript:void(0);" class="comman_btn" data-bs-toggle="modal"
                                data-bs-target="#staticBackdrop"
                                data-product="{{ $product->product_name }}">
                                Enquire Now
                            </a>
                        </div>

                        <div class="prod_img">
                            @if (!empty($firstImage))
                                <img src="{{ asset('public/admin/product/' . $firstImage) }}" alt="{{ $product->product_name }}" class="img-fluid">
                            @else
                                <img src="{{ asset('public/admin/product/default.jpg') }}" alt="No Image" class="img-fluid">
                            @endif
                        </div>
                    </div>
                            <a href="{{ route('front.product.deatils' , ['product_url' => $product->product_url]) }}" class="prod_title">
                                <p class="title_24 mb-0">{{ $product->product_name }}</p>

                                <div class="styled-wrapper"> 
                                    <button class="button">
                                        <div class="button-box">
                                            <span class="button-elem">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 26 26" fill="none">
                                                    <path
                                                        d="M7 1L18.7115 12.3538C18.8025 12.4367 18.8751 12.5368 18.9248 12.6479C18.9744 12.7591 19 12.8789 19 13C19 13.1211 18.9744 13.2409 18.9248 13.3521C18.8751 13.4632 18.8025 13.5633 18.7115 13.6462L7 25"
                                                        stroke="#40AC44" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg> 
                                            </span> 
                                            <span class="button-elem">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 26 26" fill="none">
                                                    <path
                                                        d="M7 1L18.7115 12.3538C18.8025 12.4367 18.8751 12.5368 18.9248 12.6479C18.9744 12.7591 19 12.8789 19 13C19 13.1211 18.9744 13.2409 18.9248 13.3521C18.8751 13.4632 18.8025 13.5633 18.7115 13.6462L7 25"
                                                        stroke="#40AC44" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                        </div>
                                    </button>
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            
            </div>
        </div>
    </div>
</section>

<div class="container">
    <hr class="mt-100" style="border-color: #999999;">
</div>

@if($key_benifits && $key_benifits->isNotEmpty())  
    <section class="key_benefits mt-60">
        <div class="container">
            <h4 class="title_48">Key Benefits</h4>
            
            <div class="row">
                @foreach ($key_benifits as $key_benifit)
                    <div class="col-md-3 mb-4 mb-md-0">
                        <div class="key_benefits_card">
                            <h6 class="title_24">{{ $key_benifit->title }}</h6>
                                {!! $key_benifit->description !!}
                        </div>
                    </div>
                @endforeach

                
            </div>
        </div>
    </section>
@endif

@include('layouts.frontfooter')