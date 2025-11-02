@include('layouts.frontheader')
<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/contact_banner.png')}}" alt="" class="img-fluid w-100">
        <div class="col-lg-10 banner_txt">
            <h1 class="main_head">Contact Us</h1>
            <p>Get in Touch With Us</p>
            <a href="{{ route('front.about') }}" class="comman_btn">Know About Us</a>
        </div>
    </div>
</section>
<section class="section_mt">
    <div class="container">
        <div class="row justify-content-center g-md-4 g-xxl-5">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="contact_card">
                    <img src="{{ asset('public/front/images/wp_icon.png')}}" alt="mobile_icon" class="img-fluid">
                    <h3 class="title_24">Call Us</h3>
                    <a href="tel:+919898641591">+91 98 98 641591</a>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="contact_card">
                    <img src="{{ asset('public/front/images/email_icon.png')}}" alt="email_icon" class="img-fluid">
                    <h3 class="title_24">Email Us</h3>
                    <a href="mailto:kalpesh@terrapreta.cloud">kalpesh@terrapreta.cloud</a>
                    <!--<a href="mailto:kalpesh@terrapreta.cloud" class="title_24 fw-normal">kalpesh@terrapreta.cloud</a>-->
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="contact_card">
                    <img src="{{ asset('public/front/images/map_icon.png')}}" alt="map_icon" class="img-fluid">
                    <h3 class="title_24">Register Address</h3>
                    <a href="https://maps.app.goo.gl/fzZ4DmxaCWHfNRdP6" target="_blank">B-403, Signature-2, Sanand Highway, Sarkhej, Ahmedabad, Gujarat, India 382210.</a>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="contact_card">
                    <img src="{{ asset('public/front/images/map_icon.png')}}" alt="map_icon" class="img-fluid">
                    <h3 class="title_24">Communication Office Address</h3>
                    <a target="_blank" href="https://maps.app.goo.gl/uFaXdzGUSvewshsX6">A-1011, WTT (World Trade Tower), Makaraba, Ahmedabad, Gujarat, India-380051.</a>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="contact_card">
                    <img src="{{ asset('public/front/images/map_icon.png')}}" alt="map_icon" class="img-fluid">
                    <h3 class="title_24">Tamil Nadu Office Address</h3>
                    <a href="https://maps.app.goo.gl/fGDwJa5doUYojgDZ9" target="_blank">No. 241-243, Orakkadu Road, Sholavaram, Tiruvallur, Tamil Nadu, Chennai, India - 600067</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section_mt">
    <div class="container-fluid ps-0 pe-0">
        <iframe class="contenc_map" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d16490.793805867666!2d72.49598487808228!3d22.99046035085437!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e9160a4e4cb53%3A0x27baf78b518d6884!2sTERRAPRETA%20INTERNATIONAL%20PVT%20LTD!5e0!3m2!1sen!2sin!4v1757593307805!5m2!1sen!2sin" width="100%" height="800" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>

@include('layouts.ft_form')
@include('layouts.frontfooter')


