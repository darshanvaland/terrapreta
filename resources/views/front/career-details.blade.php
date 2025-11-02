@include('layouts.frontheader')
<section class="banner">
    <div class="banner_wrapper">
        <img src="{{ asset('public/front/images/career_banner.png')}}" alt="" class="img-fluid w-100">
        <div class="col-lg-10 banner_txt">
            <h1 class="main_head">{{ $job_detials->title }}</h1>           
            <a href="{{ route('front.contact') }}" class="comman_btn ">Enquiry Now</a>
        </div>
    </div>
</section>
<section class="career_detail mt-100"> 
    <div class="container">
        <div class="row">
            <div class="col-lg-8"> 
                <div class="carrer_right"> 
                    <div class="career_head">
                        <div class="career_title">
                            <h2 class="main_head_black">{{ $job_detials->title }}</h2>
                            <div class="opening_pill">{{ $job_detials->no_opening }}</div>
                        </div>
                        {!! $job_detials->details !!} 
                        <a href="{{ route('front.contact') }}" class="comman_btn">Contact Us</a>
                    </div> 
                    {{-- short Description --}} 
                    {!! $job_detials->short_description !!} 
                    
                    {{-- long Description --}}
                    {!! $job_detials->description !!}
                    <div class="career_form_wrapper">
                        <p>Fill out the form below with your details, and we’ll get back to you as soon as possible.</p>
                        <form action="{{ route('carrer.store') }}" id="career_form" method="POST" enctype="multipart/form-data">
                             @csrf
                            <div class="row">
                                <!-- Full Name -->
                                <div class="col-lg-6 mb-5">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="full_name" name="full_name" placeholder=""
                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/\s+/g, ' ').trimStart();" maxlength="70">
                                        <label for="full_name">Full Name*</label>
                                        <small class="text-danger error-message" id="full_name_error"></small>
                                        <input type="text" name="job_position" id="" value="{{ $job_detials->title }}" hidden>
                                    </div>
                                </div>

                                <!-- Years of Experience -->
                                <div class="col-lg-6 mb-5">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="experience" name="experience" placeholder="">
                                        <label for="experience">Years of Experience * :</label>
                                        <small class="text-danger error-message" id="experience_error"></small>
                                    </div>
                                </div> 

                                <!-- Contact Number -->
                                <div class="col-lg-6 mb-5">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="contact_number" name="contact_number" placeholder=""
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" maxlength="12" minlength="10">
                                        <label for="contact_number">Contact Number * :</label>
                                        <small class="text-danger error-message" id="contact_number_error"></small>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-lg-6 mb-5">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="">
                                        <label for="email">Email Address * :</label>
                                        <small class="text-danger error-message" id="email_error"></small>
                                    </div>
                                </div>

                                <!-- Message -->
                                <div class="col-lg-12 mb-5">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="message" name="message" placeholder=""></textarea>
                                        <label for="message">Message:</label>
                                        <small class="text-danger error-message" id="message_error"></small>
                                    </div>
                                </div>

                                <!-- Resume -->
                                <div class="col-lg-12 mb-5">
                                    <label for="resume">Upload Resume * :</label>
                                    <div class="custom_file_input">
                                        <label for="resume">Attach Your Resume In PDF, Word Format<br>Max Size: 5 Mb</label>
                                        <input id="resume" name="resume" type="file" class="d-none">
                                        <small class="text-danger error-message" id="resume_error"></small>
                                    </div>
                                </div>

                                <!-- Captcha -->
                                <div class="row align-items-center mb-4">
                                    <div class="col-auto">
                                        <img id="captcha-image" src="{{ route('captcha.image') }}" alt="CAPTCHA Image" style="border: 1px solid #ccc; height: 40px;">
                                    </div>
                                    <div class="col-auto">
                                        <svg id="reload-button" style="cursor: pointer;" width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M19.539 9.54947C19.539 4.46972 15.5667 0.755859 10.4869 0.755859C5.40715 0.755859 1.34335 4.81966 1.34335 9.89941C1.34335 14.9792 5.40715 19.043 10.4869 19.043C12.9252 19.043 14.9571 18.027 16.5826 16.6047" stroke="#111" stroke-miterlimit="10" stroke-linecap="round"></path>
                                            <path d="M21.5833 5.86837L19.589 9.66244L15.4799 8.32953" stroke="#111" stroke-miterlimit="10" stroke-linecap="round"></path>
                                        </svg>
                                    </div>
                                    <div class="col-auto mt-3 mt-md-0">
                                        <input class="form-control" type="text" id="custom_captcha" name="custom_captcha" placeholder="Enter captcha" autocomplete="off">
                                        <small id="custom_captcha_error" class="text-danger" style="display:none;">Please verify captcha.</small>
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-lg-12 mb-5">
                                    <input type="submit" class="comman_btn" value="Submit">
                                </div>
                            </div>
                        </form>
                    </div>                                                                  
                </div>                
            </div>
            <div class="col-lg-4">
                <div class="career_left">
                    @foreach ($job_lists as $job_list)
                        <div class="position_box mb-4 md-mb-5">
                            <div class="opening_pill">
                                {{ $job_list->no_opening }}
                            </div>
                            <h4 class="title_24 my-4">{{ $job_list->title }}</h4>
                            {!! $job_list->details !!}
                            <a href="{{ route('front.career.details' , ['job_url' => $job_list->url]) }}" class="comman_btn ">Apply Now</a>
                        </div>
                    @endforeach                   
                </div>
            </div> 
        </div>
    </div>
</section>
 
@include('layouts.ft_img') 
@include('layouts.frontfooter') 

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('career_form');
    const submitButton = form.querySelector('input[type="submit"]');

    const fullName = document.getElementById('full_name');
    const experience = document.getElementById('experience');
    const contactNumber = document.getElementById('contact_number');
    const emailAddress = document.getElementById('email');
    const message = document.getElementById('message');
    const resume = document.getElementById('resume');
    const captchaInput = document.getElementById('custom_captcha');

    const captchaError = document.getElementById('custom_captcha_error');
    const captchaImage = document.getElementById('captcha-image');
    const reloadButton = document.getElementById('reload-button');

    // Error elements 
    const fullNameError = document.getElementById('full_name_error');
    const experienceError = document.getElementById('experience_error');
    const contactError = document.getElementById('contact_number_error');
    const emailError = document.getElementById('email_error');
    const messageError = document.getElementById('message_error');
    const resumeError = document.getElementById('resume_error');

    // Reload CAPTCHA image
    reloadButton.addEventListener('click', function () {
        captchaImage.src = '{{ route("captcha.image") }}?' + Date.now();
    });

    // Validation functions
    function isValidEmail(email) {
        const re = /^[a-zA-Z0-9._%+-]{2,64}@[a-zA-Z0-9.-]+\.[A-Za-z]{2,10}$/;
        return re.test(email);
    }
 
    function isValidName(name) {
        return /^[A-Za-z\s]+$/.test(name);
    }

    function isValidContact(number) {
        return /^\d{10,}$/.test(number);
    }

    function isValidFile(file) { 
        if (!file) return false;
        const allowedExtensions = ['pdf', 'doc', 'docx'];
        const fileExtension = file.name.split('.').pop().toLowerCase();
        const maxSize = 5 * 1024 * 1024; // 5MB
        return allowedExtensions.includes(fileExtension) && file.size <= maxSize;
    }

    // Real-time validation
    fullName.addEventListener('input', () => {
        fullNameError.textContent = isValidName(fullName.value.trim()) ? '' : "Please enter a valid name.";
    });

    experience.addEventListener('input', () => {
        experienceError.textContent = experience.value.trim() !== '' ? '' : "Please enter your years of experience.";
    });

    contactNumber.addEventListener('input', () => {
        contactError.textContent = isValidContact(contactNumber.value.trim()) ? '' : "Enter valid number (min 10 digits).";
    });

    emailAddress.addEventListener('input', () => {
        emailError.textContent = isValidEmail(emailAddress.value.trim()) ? '' : "Please enter a valid email.";
    });

    resume.addEventListener('change', () => {
        resumeError.textContent = isValidFile(resume.files[0]) ? '' : "Invalid file. Only PDF/DOC/DOCX under 5MB allowed.";
    });

    captchaInput.addEventListener('input', () => {
        const value = captchaInput.value.trim();
        if (value.length === 4) {
            captchaError.style.display = 'none';
        } else if (value === '') {
            captchaError.style.display = 'block';
            captchaError.textContent = "Please enter the captcha.";
        } else {
            captchaError.style.display = 'block';
            captchaError.textContent = "Captcha must be 4 digits.";
        }   
    });

    // On form submit
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        let isValid = true;

        // Full Name
        if (!isValidName(fullName.value.trim())) {
            fullNameError.textContent = "Please enter a valid name.";
            isValid = false;
        } else fullNameError.textContent = "";

        // Experience
        if (experience.value.trim() === '') {
            experienceError.textContent = "Please enter your years of experience.";
            isValid = false;
        } else experienceError.textContent = "";

        // Contact
        if (!isValidContact(contactNumber.value.trim())) {
            contactError.textContent = "Enter valid number (min 10 digits).";
            isValid = false;
        } else contactError.textContent = "";

        // Email
        if (!isValidEmail(emailAddress.value.trim())) {
            emailError.textContent = "Please enter a valid email.";
            isValid = false;
        } else emailError.textContent = "";

        if (!resume.files.length) {
            resumeError.textContent = "Please upload your resume.";
            isValid = false;
        } else if (!isValidFile(resume.files[0])) {
            resumeError.textContent = "Invalid file. Only PDF/DOC/DOCX under 5MB allowed.";
            isValid = false;
        } else {
            resumeError.textContent = "";
        }

        // Captcha
        if (captchaInput.value.trim() === '') {
            captchaError.style.display = 'block';
            captchaError.textContent = "Please enter the captcha.";
            isValid = false;
        }

        if (!isValid) return;

        submitButton.value = 'Verifying captcha...';
        submitButton.disabled = true;

        // AJAX CAPTCHA verification
        $.ajax({
            url: '{{ route("captcha.verify") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                custom_captcha: captchaInput.value.trim()
            },
            success: function(response) {
                if (response.success) {
                    submitButton.value = 'Submitting...';
                    form.submit();
                } else {
                    captchaError.style.display = 'block';
                    captchaError.textContent = response.message;
                    submitButton.value = 'Submit';
                    submitButton.disabled = false;
                }
            },
            error: function() {
                alert('Something went wrong. Please try again.');
                submitButton.value = 'Submit';
                submitButton.disabled = false;
            }
        });
    });
});
</script>
