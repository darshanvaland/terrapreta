@include('layouts.frontheader')

<style>
    .bolg_details h3
    {
           font-size: 16px;
           font-weight: 700;
    }
    
      .bolg_details h2
    {
        font-size: 30px;
    }
</style>

<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/blogs-banner.png')}}" alt="" class="img-fluid w-100">
        <div class="col-lg-10 banner_txt">
            <h1 class="main_head">{{ $blogdetail->title }}</h1>
            <a href="{{ route('front.contact') }}" class="comman_btn">Enquiry Now</a>
        </div>
    </div>
</section>

<section class="mt-100">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h2 class="main_head_black text-start">{{ $blogdetail->title }}</h2>
                <p class="title_24 fw-normal mb-4">{!! $blogdetail->short_description  !!}</p>
            </div>
            <div class="col-md-6 ps-md-5">
                <img class="img-fluid" src="{{ asset('public/admin/blogs/detail_image/' . $blogdetail->detail_image) }}" alt="">
            </div>
        </div>
    </div>
</section>

<section class="mt-60">
    <div class="container">
        <div class="bolg_details">
            {!! $blogdetail->detail_description !!}

            <hr>

            <div>
                {!! $blogdetail->conclusion !!}
            </div>

            <div class="blogs-details_baner">
                <img src="{{ asset('public/admin/blogs/cta_image/' . $blogdetail->cta_image) }}" alt="" class="img-fluid w-100">
                <div class="blogs-details_baners">
                    <h2 class="main_head">{{ $blogdetail->cta_text }}</h2>
                    <!--<a href="javascript::void(0)" class="comman_btn">Explore Mono Potassium Phosphate</a>-->
                    @if(!empty($blogdetail->cta_text == 'The Terrapreta Duo For A Great Yield!!'))
                        <a href="{{ $blogdetail->cta_text == 'The Terrapreta Duo For A Great Yield!!' 
                                    ? route('front.product.deatils', ['product_url' => 'npk-13-00-45-nop']) 
                                    : 'javascript:void(0)' }}" 
                           class="comman_btn">
                            {{ $blogdetail->cta_text == 'The Terrapreta Duo For A Great Yield!!' ? 'Buy Now' : $blogdetail->cta_text }}
                        </a>
                    @endif

                </div>
            </div>
        </div>
    </div>
</section>
@include('layouts.ft_img')
@include('layouts.frontfooter')