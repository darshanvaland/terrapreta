@include('layouts.frontheader')

<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/blogs-banner.png')}}" alt="" class="img-fluid w-100">
        <div class="col-lg-10 banner_txt">
            <h1 class="main_head">Blogs</h1>
            <p>Stay updated with expert tips, research, and stories from the world of agri-biological solutions.</p>
            <a href="{{ route('front.contact')}}" class="comman_btn">Enquiry Now</a>
        </div>
    </div>
</section>

<section class="mt-100">
    <div class="container">
        <div class="row">
            @foreach ($blogdata as $blog)
                <div class="col-md-3 mb-5">
                    <div class="blogs_card">
                        <div class="prod_btn"> 
                            <a  class="comman_btn">{{ \Carbon\Carbon::parse($blog->date)->format('d-m-Y') }}
                            </a>
                        </div>
                        <img src="{{ asset('public/admin/blogs/front_image/' . $blog->front_image)}}" alt="" class="img-fluid">
                        <div class="styled-wrapper">
                           <a href="{{ route('front.blog.details', ['url' => $blog->url]) }}">
                             <button class="button">
                                <div class="button-box">
                                    <span class="button-elem">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 26 26"
                                            fill="none">
                                            <path
                                                d="M7 1L18.7115 12.3538C18.8025 12.4367 18.8751 12.5368 18.9248 12.6479C18.9744 12.7591 19 12.8789 19 13C19 13.1211 18.9744 13.2409 18.9248 13.3521C18.8751 13.4632 18.8025 13.5633 18.7115 13.6462L7 25"
                                                stroke="#40AC44" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    <span class="button-elem">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 26 26"
                                            fill="none">
                                            <path
                                                d="M7 1L18.7115 12.3538C18.8025 12.4367 18.8751 12.5368 18.9248 12.6479C18.9744 12.7591 19 12.8789 19 13C19 13.1211 18.9744 13.2409 18.9248 13.3521C18.8751 13.4632 18.8025 13.5633 18.7115 13.6462L7 25"
                                                stroke="#40AC44" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </div>
                            </button>
                           </a>
                        </div>
                    </div>
                    <p class="title_24 mb-0">{!! $blog->title !!}</p>
                </div>
            @endforeach

        </div> 
    </div>
</section>
@include('layouts.ft_img')
@include('layouts.frontfooter') 