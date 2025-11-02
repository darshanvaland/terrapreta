@include('layouts.frontheader')
<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/about_banner.png')}}" alt="" class="img-fluid w-100">
        <div class=" banner_txt">
            <h1 class="main_head">About Us</h1>
            <p>Turning Science into Sustainable Success</p>
            <a href="{{ route('front.contact')}}" class="comman_btn">Enquiry Now</a>
        </div>
    </div>
</section>
<section class="mt-100">
    <div class="container">
        <div class="col-md-12 mb-5">
            <h2 class="main_head_black text-start">Who We Are</h2>
            <P class="title_24 fw-normal mb-md-4">Innovative agri-biological solutions for sustainable farming.</P>
            <P>At Terrapreta, we are revolutionizing traditional farming by delivering innovative agricultural solutions
                that address modern-day challenges like crop loss, climate change, drought, resilient pests, and plant
                diseases. Our mission is to create success stories in agriculture and horticulture by equipping farmers
                worldwide with effective, affordable, and sustainable agri-biological products. We craft our solutions
                using green materials, life-friendly chemicals, and proven biomolecules to ensure long-term soil and
                crop health.</P>
        </div>
        <div class="row">
            <div class="col-md-5">
                <div class="row">
                    <div class="col-lg-12 mb-4 mb-md-3">
                        <h4 class="title_24">What We Offer:</h4>
                    </div>
                    <div class="col-md-12 mb-4 mb-md-3">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/plant-growth.svg')}}" alt="Plant Growth Promoters" class="img-fluid">
                            <div>
                                <h4 class="title_24 mb-2">Plant Growth Promoters</h4>
                                <P class="mb-0">Enhancing crop strength & yield</P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4 mb-md-3">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/npk.svg')}}" alt="NPK fertilizers and Micronutrients" class="img-fluid">
                            <div>
                                <h4 class="title_24 mb-2">NPK fertilizers and Micronutrients</h4>
                                <P class="mb-0">Boosting natural plant processes by providing nutrients </P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4 mb-md-3">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/Biopesticides.svg')}}" alt="Biopesticides & Biologicals" class="img-fluid">
                            <div>
                                <h4 class="title_24 mb-2">Biopesticides & Biologicals</h4>
                                <P class="mb-0">Eco-friendly pest management</P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4 mb-md-3">
                        <div class=" biotech_card">
                            <img src="{{ asset('public/front/images/Chemicals.svg')}}" alt="Chemicals" class="img-fluid">
                            <div>
                                <h4 class="title_24 mb-2">Chemicals</h4>
                                <P class="mb-0">Raw materials for industrial need</P>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <img src="{{ asset('public/front/images/about_main.png')}}" alt="unleashing power biotechnology" class="img-fluid">
                <div class="pt-3">
                    <h3>Add-ons</h3>
                    <span>We also offer contract manufacturing, third-party private labeling and B2B supplier services.</span>
                 </div>
            </div>
            
        </div>
    </div>
</section>
<section class="ceo mt-100 section_pt">
    <div class="container">
        <div>
            <P class="title_48 text-start fw-normal">
                <span class="text-fill-animate">
                    <b>Our Mission</b> is to empower farmers with effective, eco-friendly agricultural solutions that ensure
                sustainable productivity.<b> Our Vision </b> is to biologically transform agriculture into a resilient,
                future-ready system that nourishes people and the planet.
                    
                </span>
            </P>
        </div>
        <div class="ceo_wrapper">
            <div class="ceo_box aos-animate" data-aos="fade-down" data-aos-duration="800" data-aos-delay="200">
                <img src="{{ asset('public/front/images/ceo_1.png')}}" class="img-fluid">
                <h4 class="title_24">Kalpesh Sorathiya</h4>
                <p>Managing director</p>
            </div>
            <div class="ceo_box aos-animate" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">
                <img src="{{ asset('public/front/images/ceo_2.png')}}" class="img-fluid">
                <h4 class="title_24">Kuldip Sorathiya</h4>
                <p>Director and CO founder</p>
            </div>
        </div>
    </div>
</section>
<section class="mt-100">
    <div class="container">
        <h2 class="title_48">Global Presence</h2>
        <div class="counter_wrapper">
            <div class="counter_box aos-animate" data-aos="flip-left" data-aos-duration="800" data-aos-delay="0">
                <div class="counter" data-target="35000">35,000+</div>
                <p class="counter_title">Farmers served</p>
                <p class="counter_desc">Empowering farmers with better yield & soil health.</p>
            </div>
            <div class="counter_box aos-animate" data-aos="fade-right" data-aos-duration="800" data-aos-delay="700">
                <div class="counter" data-target="8">8+</div>
                <p class="counter_title">Countries Reached</p>
                <p class="counter_desc">Growing Terrapreta solutions across continents.</p>
            </div>
            <div class="counter_box aos-animate" data-aos="fade-right" data-aos-duration="800" data-aos-delay="1300">
                <div class="counter" data-target="10">10+</div>
                <p class="counter_title">Years of Expertise</p>
                <p class="counter_desc">Strong foundation in chemicals and agri-biotechnology.</p>
            </div>
            <div class="counter_box aos-animate" data-aos="fade-right" data-aos-duration="800" data-aos-delay="1900">
                <div class="counter" data-target="300">300+</div>
                <p class="counter_title">Field Trials Conducted</p>
                <p class="counter_desc">Proven effectiveness before market launch.</p>
            </div>
        </div>
    </div>
</section>
<section class="sustainability  position-relative mt-100">
    <div class="container-fluid ps-0 pe-0">
        <div class="sustainability_wrapper">
            <div class="col-lg-12">
                <h2 class="main_head text-start">Cultivating a Greener Tomorrow</h2>
                <ul>
                    <li>Harnessing biotechnology for soil health & fertility</li>
                    <li>Promoting circular farming practices</li>
                    <li>Minimizing water & resource wastage</li>
                    <li>Enabling farmers to transition to climate-smart agriculture</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('public/front/images/about2_bg.png')}}" alt="sustainability" class="img-fluid w-100">

    </div>
</section>

<script>
    // -------------------- counter -----------------------

function animateCounter(element) {
    const target = +element.getAttribute('data-target');
    const speed = 200; // lower = faster
    const increment = target / speed;

    let count = 0;

    const updateCounter = () => {
        count += increment;
        if (count < target) {
            element.textContent = Math.floor(count);
            requestAnimationFrame(updateCounter);
        } else {
            element.textContent = target + "+";
        }
    };

    updateCounter();
}

// Trigger when in view
const counterSection = document.querySelector('.counter_wrapper');
let started = false;

window.addEventListener('scroll', () => {
    const sectionTop = counterSection.getBoundingClientRect().top;
    const windowHeight = window.innerHeight;

    if (sectionTop < windowHeight && !started) {
        document.querySelectorAll('.counter').forEach(counter => {
            animateCounter(counter);
        });
        started = true;
    }
});
</script>

@include('layouts.ft_form') 
@include('layouts.frontfooter') 