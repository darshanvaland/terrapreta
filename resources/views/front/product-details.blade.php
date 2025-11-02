@include('layouts.frontheader')

<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/about_banner.png')}}" alt="" class="img-fluid w-100">
        <div class="col-lg-10 banner_txt">
            <h1 class="main_head">{{ $product_details->product_name }}</h1>
            <P>{!! $product_details->hiro_section_desc !!}</P>
            <a href="javascript:void(0);" class="comman_btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-product="{{ $product_details->product_name }}">Enquiry Now</a>
        </div>
    </div>
</section>
<section class="mt-100">
    <div class="container">
        <div class="breadcrumb-flex"> 
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb custom-breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:void(0);">Products</a>
                    </li>
                    <li class="breadcrumb-item"> 
                        <a href="{{ route('front.product' , ['category_url' => $category->url]) }}">{{ $category->title }}</a>
                    </li>
                    <li class="breadcrumb-item active text-success" aria-current="page">
                        {{ $product_details->product_name }}
                    </li>
                </ol>
            </nav>
            <div class="breadcrumb-line"></div>
        </div>

        <div class="row">
            <div class="col-md-5 mb-4 mb-md-0">
                <div class="sticky-col product_card_details overflow-hidden">
                    <div class="swiper prod-det_slide">
                        <div class="swiper-wrapper">
                            @php
                                $images = json_decode($product_details->image, true);
                            @endphp

                            @if (!empty($images) && is_array($images))
                                @foreach ($images as $img)
                                    <div class="swiper-slide">
                                        <img src="{{ asset('public/admin/product/' . $img) }}" alt="product_detail" class="img-fluid">
                                    </div>
                                @endforeach
                            @else
                                <div class="swiper-slide">
                                    <img src="{{ asset('public/admin/product/' . $product_details->image) }}" alt="product_detail" class="img-fluid">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <h2 class="main_head_black text-start">{{ $product_details->product_name }}</h2>
                    @if ($product_details->product_desc)
                        {!! $product_details->product_desc !!}
                    @endif
                
                <div>
                    @if ($product_details->packaging)    
                        <h4 class="title_36 mb-3">Packaging :</h4>
                        {!! $product_details->packaging !!}
                    @endif
                </div>
                
                <div class="row">
                    @php
                        $keywords = json_decode($product_details->keywords ,  true) ?? [];
                    @endphp
                    @foreach ($keywords as $keyword)    
                        <div class="col-md-3">
                            <div class="d-flex">
                                <svg class="me-2" xmlns="http://www.w3.org/2000/svg" width="21" height="19" viewBox="0 0 21 19"
                                    fill="none">
                                    <path
                                        d="M10.5 0L12.8574 7.25532H20.4861L14.3143 11.7394L16.6717 18.9947L10.5 14.5106L4.32825 18.9947L6.68565 11.7394L0.513906 7.25532H8.1426L10.5 0Z"
                                        fill="#40AC44" />
                                </svg> 
                                <div>
                                    <P>{{ $keyword  }}</P>
                                </div>
                            </div>
                        </div>
                    @endforeach
                     
                </div> 
                <a href="javascript:void(0);" class="comman_btn" data-bs-toggle="modal"
                                        data-bs-target="#staticBackdrop"
                                        data-product="{{ $product_details->product_name }}">Enquire Now</a>

                <div class="row mt-4"> 
                    @if ($product_details->brochure_pdf)
                        <div class="col-md-4">
                            <div class="d-flex  gap-2 align-items-center">
                                <a href="{{ asset('public/admin/product/brochure/' . $product_details->brochure_pdf) }}" class="button-elem" download>
                                    <svg width="42" height="42" viewBox="0 0 42 42" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.5" y="0.5" width="41" height="41" rx="20.5" fill="white" />
                                        <rect x="0.5" y="0.5" width="41" height="41" rx="20.5" stroke="#40AC44" />
                                        <path
                                            d="M29 17L21.4308 24.8076C21.3755 24.8684 21.3088 24.9168 21.2347 24.9498C21.1606 24.9829 21.0807 25 21 25C20.9193 25 20.8394 24.9829 20.7653 24.9498C20.6912 24.9168 20.6245 24.8684 20.5692 24.8076L13 17"
                                            stroke="#40AC44" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
    
                                </a>
                                <P class="mb-0">View Brochure</P>
                            </div>
                        </div>
                    @endif
                    @if ($product_details->tds_pdf)
                        <div class="col-md-4">
                            <div class="d-flex  gap-2 align-items-center">
                                <a href="{{ asset('public/admin/product/tds/' . $product_details->tds_pdf) }}" class="button-elem" download>
                                    <svg width="42" height="42" viewBox="0 0 42 42" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.5" y="0.5" width="41" height="41" rx="20.5" fill="white" />
                                        <rect x="0.5" y="0.5" width="41" height="41" rx="20.5" stroke="#40AC44" />
                                        <path
                                            d="M29 17L21.4308 24.8076C21.3755 24.8684 21.3088 24.9168 21.2347 24.9498C21.1606 24.9829 21.0807 25 21 25C20.9193 25 20.8394 24.9829 20.7653 24.9498C20.6912 24.9168 20.6245 24.8684 20.5692 24.8076L13 17"
                                            stroke="#40AC44" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                </a>
                                <P class="mb-0">View TDS</P>
                            </div>
                        </div>
                    @endif
                    @if ($product_details->msds_pdf)    
                        <div class="col-md-4">
                            <div class="d-flex gap-2 align-items-center">
                                <a href="{{ asset('public/admin/product/msds/' . $product_details->msds_pdf) }}" class="button-elem" download>
                                    <svg width="42" height="42" viewBox="0 0 42 42" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="0.5" y="0.5" width="41" height="41" rx="20.5" fill="white" />
                                        <rect x="0.5" y="0.5" width="41" height="41" rx="20.5" stroke="#40AC44" />
                                        <path
                                            d="M29 17L21.4308 24.8076C21.3755 24.8684 21.3088 24.9168 21.2347 24.9498C21.1606 24.9829 21.0807 25 21 25C20.9193 25 20.8394 24.9829 20.7653 24.9498C20.6912 24.9168 20.6245 24.8684 20.5692 24.8076L13 17"
                                            stroke="#40AC44" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                </a >
                                <P class="mb-0">View MSDS</P>
                            </div>
                        </div>
                    @endif
                </div>
                <hr>
                <div>
                    @if ($product_details->benifits)
                        <h4 class="title_36 mb-3">Benefits :</h4>
                        {!! $product_details->benifits !!}
                        
                    @endif
                </div>
                <hr>
                <div>
                    @if ($product_details->key_usp)
                        <h4 class="title_36 mb-3">Key USP :</h4>
                        {!! $product_details->key_usp !!}
                        
                    @endif
                </div>
                <hr>
                <div>
                    @if ( $product_details->product_usage )    
                        <h4 class="title_36 mb-3">Usage :</h4>
                        {!! $product_details->product_usage !!}
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
<section class="mt-100">
    <div class="container">
        <hr>
        <h2 class="main_head_black mt-5 mb-4">Similar Products</h2>
        <div class="owl-carousel owl-theme product-slider">
            @foreach ($similer_products as $similer_product)
                @php
                    // Decode image if it's JSON
                    $images = json_decode($similer_product->image, true);
            
                    // If decoding failed (means it's not JSON), use it directly
                    if (json_last_error() === JSON_ERROR_NONE && is_array($images)) {
                        $image = $images[0] ?? null;
                    } else {
                        $image = $similer_product->image;
                    }
                @endphp
                <div class="item">
                    <div class="product_card">
                        <div class="prod_img_wrapper">
                            <div class="prod_btn">
                                <a href="javascript:void(0);" class="comman_btn" data-bs-toggle="modal"
                                        data-bs-target="#staticBackdrop"
                                        data-product="{{ $similer_product->product_name }}">Enquire Now</a>
                            </div>
                            <div class="prod_img">
                                <img src="{{ asset('public/admin/product/' . $image) }}" alt="" class="img-fluid">
                            </div>
                        </div>
                        <a href="{{ route('front.product.deatils' , ['product_url' => $similer_product->product_url]) }}" class="prod_title">
                            <p class="title_24 mb-0">{{ $similer_product->product_name }}</p>
                            <div class="styled-wrapper">
                                <button class="button">
                                    <div class="button-box">
                                        <span class="button-elem">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 26 26" fill="none">
                                                <path
                                                    d="M7 1L18.7 12.35C18.8 12.44 18.87 12.54 18.92 12.65C18.97 12.76 19 12.88 19 13C19 13.12 18.97 13.24 18.92 13.35C18.87 13.46 18.8 13.56 18.71 13.65L7 25"
                                                    stroke="#40AC44" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <span class="button-elem">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 26 26" fill="none">
                                                <path
                                                    d="M7 1L18.7 12.35C18.8 12.44 18.87 12.54 18.92 12.65C18.97 12.76 19 12.88 19 13C19 13.12 18.97 13.24 18.92 13.35C18.87 13.46 18.8 13.56 18.71 13.65L7 25"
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
</section>
@include('layouts.ft_img')
@include('layouts.frontfooter')