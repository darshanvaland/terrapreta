@include('layouts.frontheader')
<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/carrer_banner.png')}}" alt="" class="img-fluid w-100">
        <div class="col-lg-10 banner_txt">
            <h1 class="main_head">Career</h1>
            <p>We are growing fast and looking for passionate professionals to be part of our journey. If you’re ready to take your career to the next level, explore our current openings below.</p>
            <a href="{{ route('front.contact') }}" class="comman_btn">Enquiry Now</a>
        </div>
    </div>
</section>
<section class="mt-100">
    <div class="container"> 
        <div class="col-md-12 mb-5">
            <h2 class="main_head_black text-start">Join Our Team, Shape the Future</h2>
            <P class="title_24 fw-normal mb-4">Apply via Email: <a href="mailto:career@terrapreta.cloud">career@terrapreta.cloud</a></P>
            <P>At Terrapreta, we are revolutionizing traditional farming by delivering innovative agricultural solutions
                that address modern-day challenges like crop loss, climate change, drought, resilient pests, and plant
                diseases. Our mission is to create success stories in agriculture and horticulture by equipping farmers
                worldwide with effective, affordable, and sustainable agri-biological products. We craft our solutions
                using green materials, life-friendly chemicals, and proven biomolecules to ensure long-term soil and
                crop health.</P>
        </div>
        <div class="row gx-xl-5"> 
            <div class="col-md-5 pe-auto pe-lg-3 mb-4 mb-md-0">
                <div class="row gy-4">
                    <div class="col-lg-12">
                        <h4 class="title_24">Why Work With Us</h4>
                    </div>
                    <div class="col-md-12">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/go.svg')}}" alt="Growth Opportunities" class="img-fluid">
                            <div>
                                <h4 class="title_24">Grow With Purpose</h4>
                                <P class="mb-0">Build your career while contributing to sustainable agriculture.</P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/sc.svg')}}" alt="Supportive Culture" class="img-fluid">
                            <div>
                                <h4 class="title_24">Collaborative Culture</h4>
                                <P class="mb-0">Work with a team that values ideas, respect, and innovation.</P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/sc.svg')}}" alt="Global Exposure" class="img-fluid">
                            <div>
                                <h4 class="title_24">Global Exposure</h4>
                                <P class="mb-0">Be part of National and International trade in fertilizers, chemicals.</P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/ge.svg')}}" alt="Growth Opportunities" class="img-fluid">
                            <div>
                                <h4 class="title_24">Meaningful Impact</h4>
                                <P class="mb-0">Help improve soil health and support farmers worldwide.</P>
                            </div>
                        </div>
                    </div>  
                    
                    <div class="col-md-12">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/iw.svg')}}" alt="Impactful Work" class="img-fluid">
                            <div>
                                <h4 class="title_24">Innovate for the Future
 </h4>
                                <P class="mb-0">Join us in creating smarter, greener farming solutions.
 </P>
                            </div>
                        </div>
                    </div>  
                </div>
            </div>
            <div class="col-md-7">
                <div class="sticky-col">
                    <img src="{{ asset('public/front/images/career_main.png')}}" alt="unleashing power biotechnology" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>
<section class="mt-100 d-none">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="main_head_black text-start mb-4 mb-md-5">Open Positions</h2>
            </div>
            @foreach ($job_lists as $job_list)
                <div class="col-lg-4 mb-4">
                    <div class="position_box">
                        <div class="opening_pill">
                            {{ $job_list->no_opening }}
                        </div>
                        <h4 class="title_24 my-4">{{ $job_list->title }}</h4>
                        {{-- details --}}
                        {!! $job_list->details !!}
                        <a href="{{ route('front.career.details' , ['job_url' => $job_list->url]) }}" class="comman_btn">Apply Now</a>
                    </div>
                </div>
            @endforeach 
        </div>
    </div>
</section>
 

 
@include('layouts.ft_form') 
@include('layouts.frontfooter')  