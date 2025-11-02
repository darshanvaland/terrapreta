@include('layouts.frontheader')
<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/journey_bg.png')}}" alt="" class="img-fluid w-100">
        <div class=" banner_txt">
            <h1 class="main_head">Our Journey</h1>
            <p>Every great story begins with a vision. Ours started with a simple yet powerful belief:
                agriculture can thrive when science, innovation, and sustainability work together.</p>
            <a href="{{ route('front.about') }}" class="comman_btn">About Us</a>
        </div>
    </div>
</section>
<section class="mt-100">
    <div class="container"> 
        <div class="row gx-xl-5">
            <div class="col-md-7 mb-4 mb-lg-0">
                <h2 class="main_head_black text-start">From an Inspired Idea to a Global Agri-Innovation Leader</h2>
                <P>The name Terrapreta comes from Terra Preta, the Amazon’s most fertile
                    soil, enriched by natural microbiological
                    activity. This wonder of nature inspired us to replicate its fertility worldwide, creating healthier
                    soils and resilient
                    farming systems.</P>
                <div>
                    <h4 class="title_24">How It All Began</h4>
                    <p>Terrapreta was born out of a vision to transform agriculture biologically, reducing dependency on
                        harsh chemicals and building sustainable solutions for farmers. What started as a mission to
                        solve crop loss and soil degradation has grown into a global agri-biological movement.</p>
                </div>
                <div>
                    <h4 class="title_24 mb-3">Our Growth Philosophy</h4>
                    <div class="phil_boxes">
                        <div class="phil_box">
                            <img clss="img-fluid" src="{{ asset('public/front/images/ogp.svg')}}" alt="Our Growth Philosophy">
                            <div class="phil_name">Modern <br> Methodology</div>
                        </div>
                        <div class="phil_box">
                            <img clss="img-fluid" src="{{ asset('public/front/images/ri.svg')}}" alt="Research & Innovation">
                            <div class="phil_name">Research & <br> Innovation</div>
                        </div>
                        <div class="phil_box">
                            <img clss="img-fluid" src="{{ asset('public/front/images/sus.svg')}}" alt="Sustainability">
                            <div class="phil_name">Sustainability</div>
                        </div>
                        <div class="phil_box">
                            <img clss="img-fluid" src="{{ asset('public/front/images/gr.svg')}}" alt="Global Reach">
                            <div class="phil_name">Global Reach</div>
                        </div>
                        <div class="phil_box">
                            <img clss="img-fluid" src="{{ asset('public/front/images/fca.svg')}}" alt="Farmer-Centric Approach">
                            <div class="phil_name">Farmer-Centric <br> Approach</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5 ps-md-5 ">
                <img src="{{ asset('public/front/images/journey_main.png')}}" alt="unleashing power biotechnology" class="img-fluid">
            </div>
        </div>
    </div>
</section> 
@include('front.milestone') 
<section class="mt-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <P class="title_48 text-start fw-normal">
                    <span class="text-fill-animate">
                        <b>Our journey doesn’t stop here.</b><br>
                    Terrapreta is committed to developing next-generation agri-biological solutions to help farmers
                    overcome climate challenges, increase productivity, and preserve soil fertility for future
                    generations.
                    </span>
                </P>
            </div>  
            <div class="col-lg-4 ps-md-4">
                <div class="jour_img_wrapper">
                    <img src="{{ asset('public/front/images/journey_img.png')}}" alt="" class="img-fluid">
                    <div class="jour_img_text">
                        <h4 class="title_48 text-white">Explore Our Products</h4>
                        <a href="{{ route('front.category') }}" class="comman_btn">Products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('layouts.ft_form')
@include('layouts.frontfooter')
