@include('layouts.frontheader')

<section class="hero_banner_bg">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <h1 class="main_head">TERRAPRETA</h1>
            <P class="col-md-12 text-white text-center">
                From India to the world — empowering agri-businesses with next-generation formulations and sustainable
                products.
            </P>
            <div class=" text-center">
                <a href="{{ route('front.about') }}" class="comman_btn2">Know About Us</a>
            </div>
        </div>
       
        <div class="swiper banner-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="{{ asset('public/front/images/prosolu_banner.png')}}" alt="terrapreta_banner" class="img-fluid">
                </div>
                <div class="swiper-slide">
                    <img src="{{ asset('public/front/images/terraPure_banner.png')}}" alt="sustainability" class="img-fluid">
                </div>
                <div class="swiper-slide">
                    <img src="{{ asset('public/front/images/liquid_banner.png')}}" alt="potassium" class="img-fluid">
                </div>
                <div class="swiper-slide">
                    <img src="{{ asset('public/front/images/bioNativ_banner.png')}}" alt="potassium" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section_mt ">
    <div class="container">
        <h2 class="title_48 mb-md-5 mb-4">Turning Science into Sustainable Success</h2>
        <div class="row">
            <div class="col-6 col-md-2">
                <div class="advantage_item">
                    <img src="{{ asset('public/front/images/soluble-fertilizers.svg')}}" alt="soluble_fertilizers" class="img-fluid">
                    <P>100% Water Soluble Fertilizers</P>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="advantage_item">
                    <img src="{{ asset('public/front/images/imported-high-purity-products.svg')}}" alt="soluble_fertilizers" class="img-fluid">
                    <P>Imported High Purity Products</P>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="advantage_item">
                    <img src="{{ asset('public/front/images/multi-nutrient-solutions.svg')}}" alt="soluble_fertilizers" class="img-fluid">
                    <P>Multi-Nutrient <br> Solutions</P>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="advantage_item">
                    <img src="{{ asset('public/front/images/soluble-fertilizers.svg')}}" alt="soluble_fertilizers" class="img-fluid">
                    <P>For All Crops & <br> Stages</P>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="advantage_item">
                    <img src="{{ asset('public/front/images/eco-friendly-sustainable.svg')}}" alt="soluble_fertilizers" class="img-fluid">
                    <P>Eco-Friendly & Sustainable</P>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="advantage_item">
                    <img src="{{ asset('public/front/images/expert-support-guidance.svg')}}" alt="soluble_fertilizers" class="img-fluid">
                    <P>Expert Support & Guidance</P>
                </div>
            </div>
        </div>
        <P class="title_48 text-start fw-normal mt-100">
            <span class="text-fill-animate">
                <b>At Terrapreta,</b> we deliver world-class fertilizers, bio-stimulants, and advanced
            agri-input solutions designed to transform agriculture. With global sourcing networks, cutting-edge R&D, and
            sustainable practices, we empower agri-businesses, distributors, and growers to achieve higher yields,
            maximize profitability.
            </span>
        </P>
    </div>
</section>
<section class="light_bg section_pt section_mt pb-5 products-sider overflow-hidden">
    <div class="container">
      <div class="home_pro_all">
            <h2 class="main_head_black text-start">In the Spotlight</h2>
            <hr>
            <span><a href="{{ route('front.category') }}" class="comman_btn">View All</a></span>
        </div>
        <div class="products-carousel mt-4 mt-md-5">
            <div class="swiper-wrapper">
                @foreach ($products as $product)
                    @php
                        // Decode image if it's JSON
                        $images = json_decode($product->image, true);
                
                        // If decoding failed (means it's not JSON), use it directly
                        if (json_last_error() === JSON_ERROR_NONE && is_array($images)) {
                            $image = $images[0] ?? null;
                        } else {
                            $image = $product->image;
                        }
                    @endphp
                
                    @if ($image)
                        <a href="{{ route('front.product.deatils', ['product_url' => $product->product_url]) }}" class="swiper-slide single-product">
                            <h4 class="product_pill" style="background-color:{{ $product->color_code }}">
                                {{ $product->product_name }}
                            </h4>
                            <div class="text-center my-5">
                                <img src="{{ asset('public/admin/product/' . $image) }}" alt="{{ $product->product_name }}" class="img-fluid">
                            </div>
                        </a>
                    @endif
                @endforeach

            </div>
            <!--<div class=swiper-navigation-container>-->
            <!--    <div class=swiper-left></div>-->
            <!--    <div class=swiper-right></div>-->
            <!--</div>-->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

    </div>
</section>
<section class="power_biotechnology section_pt section_pb">
    <div class="container">
        <div class="col-md-12 mb-5">
            <h2 class="main_head_black text-start">Unleashing the Power of Biotechnology</h2>
            <P class="title_24 fw-normal mb-4">Where science meets farming for sustainable growth.</P>
            <P>At Terrapreta, we combine the power of science, innovation, and sustainability to deliver advanced
                bio-stimulants and high-performance agri-input solutions. Through cutting-edge biotechnology, global
                sourcing, and next-generation formulations, we empower farmers, agri-businesses, and distributors to
                achieve higher yields, healthier crops, and sustainable growth. Our mission is simple — to fuel global
                agricultural success while nurturing the planet for future generations</P>
        </div>
        <div class="row">
            <div class="col-md-7">
                <div class="row">
                    <div class="col-md-12 mb-4 mb-md-3">
                        <div class="biotech_card biotech_card_home">
                            <img src="{{ asset('public/front/images/crop_advisory.svg')}}" alt="crop advisory" class="img-fluid">
                            <div>
                                <h4 class="title_24">Advanced Biotechnology Solutions</h4>
                                <P class="mb-0">Harnessing the latest breakthroughs in biotechnology, we create
                                    innovative bio-stimulants and agri-input formulations that enhance soil health,
                                    boost crop productivity, and deliver measurable results.</P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4 mb-md-3">
                        <div class=" biotech_card biotech_card_home">
                            <img src="{{ asset('public/front/images/smart_diagnostics.svg')}}" alt="Smart Diagnostics" class="img-fluid">
                            <div>
                                <h4 class="title_24">Global Sourcing & Expertise</h4>
                                <P class="mb-0">With a strong international presence and trusted supplier networks
                                    across multiple continents, we deliver world-class raw materials and formulations,
                                    ensuring consistent quality and global competitiveness.</P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4 mb-md-3">
                        <div class=" biotech_card biotech_card_home">
                            <img src="{{ asset('public/front/images/supply_chain.svg')}}" alt="End-to-End Supply Chain" class="img-fluid">
                            <div>
                                <h4 class="title_24">Sustainable & Future-Ready Agriculture</h4>
                                <P class="mb-0">Our products are designed to balance productivity with ecological
                                    responsibility, helping agri-businesses achieve higher yields while protecting the
                                    environment and supporting sustainable farming practices.</P>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4 mb-md-3">
                        <div class=" biotech_card biotech_card_home">
                            <img src="{{ asset('public/front/images/precision_farming.svg')}}" alt="Precision Farming" class="img-fluid">
                            <div>
                                <h4 class="title_24">Partnering for Your Growth</h4>
                                <P class="mb-0">At Terrapreta, we go beyond being a supplier — we’re your strategic
                                    growth partner, offering customized solutions, technical expertise, and long-term
                                    support to help you stay ahead in a dynamic agri-market.</P>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <img src="{{ asset('public/front/images/unleashing_power_biotechnology.png')}}" alt="unleashing power biotechnology"
                    class="img-fluid">
            </div>
        </div>
    </div>
</section>
<section class="sustainability  position-relative">
    <div class="container-fluid ps-0 pe-0">
        <div class="sustainability_wrapper">
            <div class="col-md-4">
                <h2 class="main_head text-start">Sustainability</h2>
                <P class="title_24 mb-4 text-white">Farming with Responsibility</P>
                <P class="text-white">We believe in nourishing crops while protecting the planet. TERRAPRETA’s
                    fertilizers are designed to
                    reduce nutrient loss, improve water use efficiency, and support sustainable agriculture.</P>
            </div>
        </div>
        <img src="{{ asset('public/front/images/sustainability.png')}}" alt="sustainability" class="img-fluid">

    </div>
</section>
<section class="section_mt">
    <div class="container">
        <div class="row gx-xxl-5 gx-md-4">
            <div class="col-md-5 mb-3 mb-md-0">
                <img src="{{ asset('public/front/images/blog.png')}}" alt="blog" class="img-fluid ">
            </div>
            <div class="col-md-7">
                <h2 class="main_head_black text-start">From Soil to Success:</h2>
                <p class="title_24" style="font-weight: 400;">Because at Terrapreta, we believe growth begins beneath the surface — and ends in prosperity.</p>

                <div class="row mt-4">
                    @foreach ($blogs as $blog)
                        <div class="col-md-6 mb-4 mb-md-0">
                            <div class="blog_card">
                                <img src="{{ asset('public/admin/blogs/front_image/' . $blog->front_image)}}" alt="{{ $blog->title}}" class="img-fluid ">
                                <div>
                                    <h4 class="title_24 mb-2">{{ $blog->title }}</h4>
                                        @php
                                            $firstParagraph = '';
                                            if (preg_match_all('/<p>(.*?)<\/p>/s', $blog->short_description, $matches)) {
                                                $firstParagraph = collect($matches[1])->first(function ($p) {
                                                    return trim(strip_tags($p)) !== '';
                                                });
                                            }
                                        @endphp
                                        
                                        <p class="mb-0">{{ $firstParagraph }}</p>

                                </div>
                                <div>
                                    <a href="{{ route('front.blog.details' , ['url' => $blog->url ]) }}" class="comman_btn ">Read More</a>
                                </div>
                            </div>
                        </div>
                        
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@include('layouts.ft_form') 
@include('layouts.frontfooter')


