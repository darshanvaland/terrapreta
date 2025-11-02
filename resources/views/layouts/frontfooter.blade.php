   @php
       use App\Models\Category;
       $categorys = Category::where('status' , 'Active')->orderBy('index_id' , 'ASC')->get();
   @endphp
   
   <footer class="footer">
       <div class="container">
           <div class="row">
               <div class="col-md-3 mb-3">
                  <a href="{{ route('front.home') }}">
                    <img src="{{ asset('public/front/images/ft_logo.svg')}}" alt="ft_logo" class="img-fluid ft_log">
                  </a>
                   <div class="d-flex">
                       <a href="{{ route('front.terms.condition') }}" class="">Terms and condition</a><span class="mx-2">|</span><a
                           href="{{ route('front.privacy.policy') }}" class="">Privacy Policy</a>
                   </div>
                   <div>
                       <P>© {{ date('Y') }} Terrapreta International Pvt Ltd.</P>
                   </div> 
               </div>
               <div class="col-md-9 row ft_items">
                   <div class="ft_menu col-md-3 col-6 mb-3 mb-md-0">
                       <h3 class="ft_menu_title">Quick Links</h3>
                       <ul class="ft_list">
                           <li><a href="{{ route('front.home') }}">Home</a></li>
                           
                           <li><a href="{{ route('front.about') }}">About Us</a></li>
                           <li><a href="{{ route('front.joureny') }}">Our Journey</a></li>
                           <li><a href="{{ route('front.blogs') }}">Blogs</a></li>
                            <li><a class="nav-link" href="{{ route('front.career') }}">Career</a></li>
                           <li><a href="{{ route('front.contact') }}">Contact Us</a></li>
                       </ul>
                   </div>
                   <div class="ft_menu col-md-3 col-6 mb-3 mb-md-0">
                       <a href="{{ route('front.category') }}"><h3 class="ft_menu_title">Products</h3></a>
                       <ul class="ft_list">
                           @foreach ($categorys as $category)
                                <li><a href="{{ route('front.product' ,['category_url' => $category->url]) }}">{{ $category->title }}</a></li>
                           @endforeach
                       </ul>
                   </div>
                   <div class="col-xxl-4 col-lg-4 ft_menu">
                       <h3 class="ft_menu_title">Contact</h3>
                       <p class="mb-0"><b>Registred Office</b></p>
                       <ul class="ft_list">
                           <li>
                               <b>A: </b><a href="https://maps.app.goo.gl/fzZ4DmxaCWHfNRdP6" target="_blank">B-403, Signature 2 Sanand Highway, Sarkhej, Ahmedabad, Ahmedabad, Gujarat, India 382210</a>
                               <p class="mb-0 mt-2"><b>Communication Address</b></p>
                               <b>A: </b>
                               <a href="https://maps.app.goo.gl/mHEpTQFkCzbt3h578" target="_blank">A-1011, WTT (World Trade Tower), Makaraba, Ahmedabad, Gujarat, India-380051.</a>
                           </li>
                           <li class="mt-2"><b>E: </b><a href="mailto:kalpesh@terrapreta.cloud"> kalpesh@terrapreta.cloud</a></li>
                           <li class="mt-2"><b>M: </b><a href="tel:+919898641591"> +919898641591</a></li>

                       </ul>
                   </div>
                   <div class="ft_menu col-md-2 col-6 mb-3 mb-md-0">
                       <h3 class="ft_menu_title">Follow Us</h3>
                       <div class="social_items">
                           <a href="https://www.facebook.com/people/Terrapreta-International/61581871547789/" target="_blank"><img src="{{ asset('public/front/images/facebook_icon.svg')}}" alt="facebook" class="img-fluid"></a>
                           <a href="https://www.instagram.com/terrapreta.international/" target="_blank"><img src="{{ asset('public/front/images/insta_icon.svg')}}" alt="instagram" class="img-fluid"></a>
                           <a href="https://in.linkedin.com/company/terrapreta-international-pvt-ltd" target="_blank"><img src="{{ asset('public/front/images/linkedin_icon.svg')}}" alt="linkedin" class="img-fluid"></a>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </footer>
   <div style="line-height:0;overflow:hidden;">
       <video width="100%" autoplay muted loop playsinline style=" object-fit: contain;width: 100vw;">
          <source src="{{ asset('public/front/images/ft_vid.mp4')}}" type="video/mp4">
        </video>
   </div>
   
   <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content"> 
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Enquiry Now </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal_form career_form_wrapper mt-0">
                        <form id="enquireForm" action="{{ route('product.inquiry') }}" method="post">
                            @csrf 
                            <div class="row">
                                <div class="col-lg-12 mb-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="name" id="full_name" placeholder=""
                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/\s+/g, ' ').trimStart();" maxlength="70">
                                        <label class="fw-normal"  for="full_name">Full Name* :</label>
                                    </div>
                                    <small id="full_name_error" class="text-danger" style="display:none;">Please enter your name.</small>
                                </div>


                                <div class="col-lg-12 mb-4">
                                    <div class="form-floating">
                                        <input type="number" name="contact" class="form-control" id="contact_number" placeholder=""
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" maxlength="12" minlength="10">
                                        <label class="fw-normal" for="contact_number">Contact Number* :</label>
                                    </div>
                                    <small id="contact_number_error" class="text-danger" style="display:none;">Please enter a valid contact number.</small>
                                </div>

                                <div class="col-lg-12 mb-4">
                                    <div class="form-floating">
                                        <input type="text" name="email" class="form-control" id="email_address" placeholder="">
                                        <label class="fw-normal" for="email_address">Email Address* :</label>
                                    </div>
                                    <small id="email_address_error" class="text-danger" style="display:none;">Please enter a valid email.</small>
                                </div>

                                <div class="col-lg-12 mb-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="product_name" id="ProductName" placeholder="" readonly>
                                        <label class="fw-normal" for="ProductName" sty>Product :</label>
                                    </div>
                                </div>

                                <div class="col-lg-12 mb-4">
                                    <div class="form-floating">
                                        <textarea class="form-control" name="message" id="message" placeholder=""></textarea>
                                        <label class="fw-normal" for="message">Message :</label>
                                    </div>
                                    <small id="message_error" class="text-danger" style="display:none;">Please enter a message.</small>
                                </div>

                                

                                <div class="col-lg-12">
                                    <button type="submit" class="btn-shine">
                                        <span>Submit</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
   <!-- bootstrap -->
   <script src="https://code.jquery.com/jquery-3.7.1.min.js"
       integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
       integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous">
   </script>

    <!-- jQuery + Owl Carousel JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    
    <!--Aos animation-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init();
</script>

    
   <!-- Swiper JS -->
   <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
   <script src="{{ asset('public/front/js/main.js')}}"></script>
   </body> 

   </html>
   
   <script>
    var modal = document.getElementById('staticBackdrop');

    modal.addEventListener('show.bs.modal', function (event) {
        // Button that triggered the modal
        var button = event.relatedTarget;
        var productName = button.getAttribute('data-product');

        // Update the modal input field
        var input = modal.querySelector('#ProductName');
        input.value = productName;
    });





document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('enquireForm');
    const submitButton = form.querySelector('button[type="submit"]');

    const fullName = document.getElementById('full_name');
    // const experience = document.getElementById('experience');
    const contactNumber = document.getElementById('contact_number');
    const emailAddress = document.getElementById('email_address');
    const productName = document.getElementById('ProductName');
    const message = document.getElementById('message');

    const fullNameError = document.getElementById('full_name_error');
    // const experienceError = document.getElementById('experience_error');
    const contactNumberError = document.getElementById('contact_number_error');
    const emailAddressError = document.getElementById('email_address_error');
    const messageError = document.getElementById('message_error');

    function isValidEmail(email) {
        const re = /^[a-zA-Z0-9._%+-]{2,64}@[a-zA-Z0-9.-]+\.[A-Za-z]{2,10}$/;
        return re.test(email);
    } 

    // Full Name validation: letters and spaces only
    fullName.addEventListener('input', function() {
        const value = fullName.value.trim();
        const valid = /^[A-Za-z\s]*$/.test(value);
        if (value === '' || !valid) {
            fullNameError.style.display = 'block';
        } else {
            fullNameError.style.display = 'none';
        }
    });

   

    // Contact number validation: digits only
    contactNumber.addEventListener('input', function() {
        const value = contactNumber.value.trim();
        if (value === '' || !/^\d{7,}$/.test(value)) {
            contactNumberError.style.display = 'block';
        } else {
            contactNumberError.style.display = 'none';
        }
    });

    // Email validation
    emailAddress.addEventListener('input', function() {
        const value = emailAddress.value.trim();
        if (!isValidEmail(value)) {
            emailAddressError.style.display = 'block';
        } else {
            emailAddressError.style.display = 'none';
        }
    });

    

    // Form submit
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        let isValid = true; 

        if (fullName.value.trim() === '' || !/^[A-Za-z\s]+$/.test(fullName.value.trim())) { fullNameError.style.display = 'block'; isValid = false; } else { fullNameError.style.display = 'none'; }
        // if (experience.value.trim() === '' || !/^\d+$/.test(experience.value.trim())) { experienceError.style.display = 'block'; isValid = false; } else { experienceError.style.display = 'none'; }
        if (contactNumber.value.trim() === '' || !/^\d{7,}$/.test(contactNumber.value.trim())) { contactNumberError.style.display = 'block'; isValid = false; } else { contactNumberError.style.display = 'none'; }
        if (!isValidEmail(emailAddress.value.trim())) { emailAddressError.style.display = 'block'; isValid = false; } else { emailAddressError.style.display = 'none'; }
        // if (message.value.trim() === '') { messageError.style.display = 'block'; isValid = false; } else { messageError.style.display = 'none'; }

        if (!isValid) return;

        
        submitButton.textContent = 'Submitting...';
        submitButton.disabled = true;
        form.submit();
       
    });
});


</script>