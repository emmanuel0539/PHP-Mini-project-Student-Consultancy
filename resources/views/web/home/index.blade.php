@extends('web.layouts.master')
@section('content')


@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    </div>
@endif

@if($errors->any())
    <div class="container mt-3">
        <div class="alert alert-danger">
            Please check the form and try again.
        </div>
    </div>
@endif

<style>

.banner-section.style-1 {
    position: relative;
    overflow: hidden;
    min-height: 720px;
    display: flex;
    align-items: center;
    z-index: 1;
}

.banner-dynamic-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    transition: background-image 1.2s ease-in-out;
    transform: scale(1.08);
    filter: blur(8px);
    z-index: -2;
}

.banner-dynamic-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(
            90deg,
            rgba(0, 33, 71, 0.92),
            rgba(0, 33, 71, 0.72),
            rgba(114,154,68,0.35)
        );
    z-index: -1;
}

.glass-card {
    backdrop-filter: blur(12px);
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 24px;
    padding: 35px;
    box-shadow: 0 12px 40px rgba(0,0,0,.18);
}

.banner-content .title,
.banner-content .subtitle,
.banner-content .desc {
    color: #fff !important;
}

.banner-thumb img {
    animation: floatImage 4s ease-in-out infinite;
}

@keyframes floatImage {
    0% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-12px);
    }
    100% {
        transform: translateY(0px);
    }
}


.dynamic-student-thumb {
    position: relative;
    min-height: 520px;
}

.dynamic-student-thumb .student-slide {
    position: absolute;
    inset: 0;
    width: 100%;
    max-height: 620px;
    object-fit: contain;
    opacity: 0;
    transform: scale(0.96);
    transition: opacity 1.2s ease-in-out, transform 1.2s ease-in-out;
}

.dynamic-student-thumb .student-slide.active {
    opacity: 1;
    transform: scale(1);
    z-index: 2;
}
</style>

<!-- banner section start here -->
<section class="banner-section style-1">


<div class="banner-dynamic-bg" id="bannerDynamicBg"></div>
<div class="banner-dynamic-overlay"></div>


    <div class="container">
        <div class="section-wrapper">
            <div class="row align-items-center">
                <div class="col-xxl-5 col-xl-6 col-lg-10">
                    <div class="banner-content glass-card">
                        <h6 class="subtitle text-uppercase fw-medium">study abroad consultants</h6>
                        <h2 class="title"><span class="d-lg-block">Welcome</span> To GlobalPath.<span class="d-lg-block"></span></h2>
                        <p class="desc">We help students apply to top universities worldwide.</p>
                        <p class="desc">We guide students from admission to arrival - including university applications, scholarships, visa guidance, SOP/document support, accommodation assistance, airport pickup, and application tracking.</p>
                    </div>
                </div>


                <div class="col-xxl-7 col-xl-6">
                    <!-- <div class="banner-thumb">
                        <img src="{{ asset_url('images/banner/01.png') }}" alt="img">
                    </div> -->
                <div class="banner-thumb dynamic-student-thumb">
                    <img src="{{ asset_url('images/banner/01.png') }}" class="student-slide active" alt="student">
                    <img src="{{ asset_url('images/banner/02.png') }}" class="student-slide" alt="student">
                    <img src="{{ asset_url('images/banner/03.png') }}" class="student-slide" alt="student">
                    <img src="{{ asset_url('images/banner/04.png') }}" class="student-slide" alt="student">
                </div>


                </div>
            </div>
        </div>
    </div>
    <div class="all-shapes"></div>
<!--

    <div class="cbs-content-list d-none">
        <ul class="lab-ul">
            <li class="ccl-shape shape-1"><a href="#">16M Students Happy</a></li>
            <li class="ccl-shape shape-2"><a href="#">130K+ Total Courses</a></li>
            <li class="ccl-shape shape-3"><a href="#">89% Successful Students</a></li>
            <li class="ccl-shape shape-4"><a href="#">23M+ Learners</a></li>
            <li class="ccl-shape shape-5"><a href="#">36+ Languages</a></li>
        </ul>
    </div>
-->
    <div class="cbs-content-list">
    <ul class="lab-ul">
        <li class="ccl-shape shape-1"><a href="#">Admission Support</a></li>
        <li class="ccl-shape shape-2"><a href="#">Scholarship Guidance</a></li>
        <li class="ccl-shape shape-3"><a href="#">Visa & SOP Help</a></li>
        <li class="ccl-shape shape-4"><a href="#">Accommodation Support</a></li>
        <li class="ccl-shape shape-5"><a href="#">Student Dashboard</a></li>
    </ul>
</div>
</section>



<!-- banner section ending here -->






<!-- sponsor section start here -->
@if(isset($uni_logo) && count($uni_logo) > 0)
<div class="sponsor-section section-bg">
    <div class="container">
        <div class="section-wrapper">
            <div class="sponsor-slider">
                <div class="swiper-wrapper">
                    @foreach ($uni_logo as $logo)
                        <div class="swiper-slide">
                            <div class="sponsor-iten">
                                <div class="sponsor-thumb">
                                    <img src="{{ $logo->uni_logo_path }}" alt="sponsor">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<!-- sponsor section ending here -->




<!-- Study Destinations Section -->
@if(isset($destinations) && count($destinations) > 0)
<section class="gl-destinations padding-tb">
    <div class="container">

        <div class="section-header text-center">
            <span class="subtitle">POPULAR DESTINATIONS</span>
            <h2 class="title">Study In Top Countries</h2>
            <p>
                Explore world-class education opportunities across leading study destinations.
            </p>
        </div>

        <div class="row g-4 mt-2">

            @foreach($destinations as $destination)
                <div class="col-lg-4 col-md-6">
                    <div class="destination-card">
                        <img src="{{ $destination->image_path }}" alt="{{ $destination->title }}">

                        <div class="destination-overlay">
                            <h3>{{ $destination->title }}</h3>
                            <p>{{ $destination->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>
@endif


<!-- category section start here -->
<div class="category-section padding-tb">
    <div class="container">
        <div class="section-header text-center">
            <span class="subtitle">Popular Category</span>
            <h2 class="title">Popular Category To Choose</h2>
        </div>
        <div class="section-wrapper">
            <div class="row g-2 justify-content-center row-cols-xl-6 row-cols-md-3 row-cols-sm-2 row-cols-1">
                <div class="col">
                    <div class="category-item text-center">
                        <div class="category-inner">
                            <div class="category-thumb">
                                <img src="{{ asset_url('images/category/icon/01.jpg') }}" alt="category">
                            </div>
                            <div class="category-content">
                                <a href="#"><h6>Computer Science</h6></a>
                                <span>24 Course</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="category-item text-center">
                        <div class="category-inner">
                            <div class="category-thumb">
                                <img src="{{ asset_url('images/category/icon/02.jpg') }}" alt="category">
                            </div>
                            <div class="category-content">
                                <a href="#"><h6>Civil Engineering</h6></a>
                                <span>40 Course</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="category-item text-center">
                        <div class="category-inner">
                            <div class="category-thumb">
                                <img src="{{ asset_url('images/category/icon/03.jpg') }}" alt="category">
                            </div>
                            <div class="category-content">
                                <a href="#"><h6>Business Analysis</h6></a>
                                <span>27 Course</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="category-item text-center">
                        <div class="category-inner">
                            <div class="category-thumb">
                                <img src="{{ asset_url('images/category/icon/04.jpg') }}" alt="category">
                            </div>
                            <div class="category-content">
                                <a href="#"><h6>Data Science Analytics</h6></a>
                                <span>28 Course</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="category-item text-center">
                        <div class="category-inner">
                            <div class="category-thumb">
                                <img src="{{ asset_url('images/category/icon/05.jpg') }}" alt="category">
                            </div>
                            <div class="category-content">
                                <a href="#"><h6>Learning Management</h6></a>
                                <span>78 Course</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="category-item text-center">
                        <div class="category-inner">
                            <div class="category-thumb">
                                <img src="{{ asset_url('images/category/icon/06.jpg') }}" alt="category">
                            </div>
                            <div class="category-content">
                                <a href="#"><h6>Computer Engineering</h6></a>
                                <span>38 Course</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="text-center mt-5">
                <a href="#" class="lab-btn"><span>Browse All Categories</span></a>
            </div> --}}
        </div>
    </div>
</div>
<!-- category section start here -->

<!-- ond style
<style>
.home-slider-wrapper .home-slide {
    display: none !important;
}

.home-slider-wrapper .home-slide.active {
    display: block !important;
}
</style>

-->
<!--
<style>
.home-slider-wrapper {
    position: relative;
    overflow: hidden;
    min-height: 800px;
}

.home-slide {
    position: absolute;
    width: 100%;
    top: 0;
    left: 100%;
    opacity: 0;
    transition: all 0.8s ease-in-out;
}

.home-slide.active {
    left: 0;
    opacity: 1;
    z-index: 2;
}

.home-slide.prev {
    left: -100%;
    opacity: 0;
}

.slider-img {
    width: 100%;
    height: auto;
    max-height: 780px;
    object-fit: contain;
}
</style>
-->

<section class="padding-tb section-bg">
    <div class="container">
        <div class="section-wrapper home-slider-wrapper">

            @foreach($home_sliders as $index => $slide)
                <div class="home-slide {{ $index == 0 ? 'active' : '' }}">
                    <div class="row align-items-center g-4">

                        <div class="col-lg-6">
                            <div class="about-thumb">
                                <!--
                                <img src="{{ $slide->image_path }}"
                                     alt="{{ $slide->heading }}"
                                     class="img-fluid rounded shadow"
                                     style="width: 600px; height: 780px; object-fit: cover;">
                                -->
                                <img src="{{ $slide->image_path }}"
                                    alt="{{ $slide->heading }}"
                                    class="img-fluid rounded shadow slider-img">

                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="about-content">
                                <h5 class="subtitle text-uppercase fw-medium">
                                    {{ $slide->subtitle }}
                                </h5>

                                <h2 class="title mb-3">
                                    {{ $slide->heading }}
                                </h2>

                                <p class="desc mb-3">
                                    {{ $slide->para1 }}
                                </p>

                                <p class="desc">
                                    {{ $slide->para2 }}
                                </p>

                                @if($slide->button_text)
                                    <a href="{{ $slide->button_link }}" class="lab-btn mt-3">
                                        <span>{{ $slide->button_text }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>



<!-- Trust Statistics Section -->
<section class="gl-trust-strip">
    <div class="container">
        <div class="row g-4 text-center">

            <div class="col-lg-3 col-md-6">
                <div class="trust-box">
                    <h2>80+</h2>
                    <p>Students Guided</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="trust-box">
                    <h2>10+</h2>
                    <p>Study Destinations</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="trust-box">
                    <h2>24/7</h2>
                    <p>Student Support</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="trust-box">
                    <h2>100%</h2>
                    <p>Application Tracking</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- feedback highlight section start --
<section class="padding-tb section-bg">
    <div class="container">
        <div class="section-wrapper">
            <div class="row align-items-center g-4">
                <!-- Left Image --
                <div class="col-lg-6">
                    <div class="about-thumb">
                        <img src="{{ $setting->image_path ?? ''}}" style="width: 600px; height:780px;" alt="Feedback Image" class="img-fluid rounded shadow">
                    </div>
                </div>
                <!-- Right Content --
                <div class="col-lg-6">
                    <div class="about-content">
                        <h5 class="subtitle text-uppercase fw-medium">{{ $setting->sec1_subtitle ?? ''}}</h5>
                        <h2 class="title mb-3">{{ $setting->sec1_heading ?? ''}}</h2>
                        <p class="desc mb-3">{{ $setting->sec1_para1 ?? ''}}</p>
                        <p class="desc">{{ $setting->sec1_para2 ?? ''}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
feedback highlight section end -->

<!-- info text (why choose us)section start --
<section class="padding-tb">
    <div class="container">
        <div class="section-wrapper">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h5 class="subtitle text-uppercase fw-medium">{{ $setting->sec2_subtitle ?? '' }}</h5>
                    <h2 class="title mb-4">{{ $setting->sec2_heading ?? '' }}</h2>
                    <p class="desc mb-3">{{ $setting->sec2_para1 ?? '' }}</p>
                    <p class="desc">{{ $setting->sec2_para2 ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!- info text section end -->



<!-- How It Works Section Start -->
<section class="gl-how-it-works padding-tb">
    <div class="container">

        <div class="section-header text-center">
            <span class="subtitle">HOW IT WORKS</span>

            <h2 class="title">
                Your Journey in 5 Simple Steps
            </h2>

            <p>
                From consultation to arriving at your dream university — we're with you every step of the way.
            </p>
        </div>

        <div class="row g-4 mt-4">

            <div class="col-lg col-md-6">
                <div class="how-step-card">
                    <div class="step-number">01</div>

                    <div class="step-icon">
                        <i class="icofont-discussion"></i>
                    </div>

                    <h4>Free Consultation</h4>

                    <p>
                        Meet our expert counselors to discuss your goals, profile, and best-fit destinations.
                    </p>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="how-step-card">
                    <div class="step-number">02</div>

                    <div class="step-icon">
                        <i class="icofont-university"></i>
                    </div>

                    <h4>University Selection</h4>

                    <p>
                        Receive a personalised shortlist of universities that match your academic profile and budget.
                    </p>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="how-step-card">
                    <div class="step-number">03</div>

                    <div class="step-icon">
                        <i class="icofont-paper"></i>
                    </div>

                    <h4>Application Submission</h4>

                    <p>
                        We prepare and submit polished applications with compelling SOPs and strong LORs.
                    </p>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="how-step-card">
                    <div class="step-number">04</div>

                    <div class="step-icon">
                        <i class="icofont-passport"></i>
                    </div>

                    <h4>Scholarship & Visa</h4>

                    <p>
                        Apply for scholarships and process your student visa with our expert guidance.
                    </p>
                </div>
            </div>

            <div class="col-lg col-md-6">
                <div class="how-step-card">
                    <div class="step-number">05</div>

                    <div class="step-icon">
                        <i class="icofont-airplane-alt"></i>
                    </div>

                    <h4>Admission & Travel</h4>

                    <p>
                        Pre-departure briefing, accommodation, travel arrangements, and airport pickup support.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- How It Works Section End -->



<!-- Why Choose Us Section Start -->
<section class="why-glscholars padding-tb">
    <div class="container">

        <div class="section-header text-center">
            <span class="subtitle">Why GlobalPath</span>
            <h2 class="title">Why Choose <span>Us?</span></h2>

            <p>
                We combine guidance, technology, and personal support to make
                your international education journey smooth and stress-free.
            </p>
        </div>

        <div class="row g-4 mt-4">

            <div class="col-lg-3 col-md-6 col-12">
                <div class="why-card">
                    <div class="icon">
                        <i class="icofont-book-alt"></i>
                    </div>

                    <h4>Admission Guidance</h4>

                    <p>
                        We help students choose suitable universities and guide
                        them through the admission process step by step.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="why-card">
                    <div class="icon">
                        <i class="icofont-award"></i>
                    </div>

                    <h4>Scholarship Support</h4>

                    <p>
                        Get assistance finding scholarships and financial aid
                        opportunities that match your academic profile.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="why-card">
                    <div class="icon">
                        <i class="icofont-passport"></i>
                    </div>

                    <h4>Visa Assistance</h4>

                    <p>
                        We guide students through visa applications,
                        documentation, interview preparation, and travel support.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12">
                <div class="why-card">
                    <div class="icon">
                        <i class="icofont-world"></i>
                    </div>

                    <h4>Global Opportunities</h4>

                    <p>
                        Explore study opportunities in India, Canada, UK,
                        Australia, Cyprus, and other international destinations.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
<!-- Why Choose Us Section End -->




<!-- course section start here -->
<div class="course-section padding-tb section-bg">
    <div class="container">
        <div class="section-header text-center">
            <span class="subtitle">Featured Scholarship</span>
            <h2 class="title">Pick A Scholarship To Get Started</h2>
        </div>
        <div class="section-wrapper">
            <div class="row g-4 justify-content-center row-cols-xl-3 row-cols-md-2 row-cols-1">
                @foreach($scholarship as $item)
                <div class="col">
                    <a href="{{web_url('scholarship/'. encreptIt($item->id))}}">
                        <div class="course-item">
                            <div class="course-inner">
                                <div class="course-thumb">
                                    <img src="{{ $item->thumbnail_path ?? default_img()}}" alt="course">
                                </div>
                                <div class="course-content">
                                    @if($item->fees != '')
                                        <div class="course-price">{{ $item->fees ?? 0}}</div>
                                    @endif
                                    <div class="course-category">
                                        <div class="course-reiew">
                                            <span class="ratting">
                                                <i class="icofont-ui-rating"></i>
                                                <i class="icofont-ui-rating"></i>
                                                <i class="icofont-ui-rating"></i>
                                                <i class="icofont-ui-rating"></i>
                                                <i class="icofont-ui-rating"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <a href="{{web_url('scholarship/'. encreptIt($item->id))}}"><h5>{{ $item->title ?? '' }}</h5></a>
                                    <div class="course-footer">
                                        <div class="course-btn">
                                            <a href="{{web_url('scholarship/'. encreptIt($item->id))}}" class="lab-btn-text">Read More <i class="icofont-external-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="{{web_url('all-scholarship')}}" class="lab-btn"><span>Browse All Scholarship</span></a>
        </div>
    </div>
</div>
<!-- course section ending here -->

<!-- abouts section start here -->
<!--<div class="about-section">-->
<!--    <div class="container">-->
<!--        <div class="row justify-content-center row-cols-xl-2 row-cols-1 align-items-end flex-row-reverse">-->
<!--            <div class="col">-->
<!--                <div class="about-right padding-tb">-->
<!--                    <div class="section-header">-->
<!--                        <span class="subtitle">About Our GlobalPath</span>-->
<!--                        <h2 class="title">Good Qualification Services And Better Skills</h2>-->
<!--                        <p>Distinctively provide acces mutfuncto users whereas transparent proceses somes ncentivize eficient functionalities rather than extensible archtectur communicate leveraged services and cross-platform.</p>-->
<!--                    </div>-->
<!--                    <div class="section-wrapper">-->
<!--                        <ul class="lab-ul">-->
<!--                            <li>-->
<!--                                <div class="sr-left">-->
<!--                                    <img src="{{ asset_url('images/about/icon/01.jpg') }}" alt="about icon">-->
<!--                                </div>-->
<!--                                <div class="sr-right">-->
<!--                                    <h5>Skilled Instructors</h5>-->
<!--                                    <p>Distinctively provide acces mutfuncto users whereas communicate leveraged services</p>-->
<!--                                </div>-->
<!--                            </li>-->
<!--                            <li>-->
<!--                                <div class="sr-left">-->
<!--                                    <img src="{{ asset_url('images/about/icon/02.jpg') }}" alt="about icon">-->
<!--                                </div>-->
<!--                                <div class="sr-right">-->
<!--                                    <h5>Get Certificate</h5>-->
<!--                                    <p>Distinctively provide acces mutfuncto users whereas communicate leveraged services</p>-->
<!--                                </div>-->
<!--                            </li>-->
<!--                            <li>-->
<!--                                <div class="sr-left">-->
<!--                                    <img src="{{ asset_url('images/about/icon/03.jpg') }}" alt="about icon">-->
<!--                                </div>-->
<!--                                <div class="sr-right">-->
<!--                                    <h5>Online Classes</h5>-->
<!--                                    <p>Distinctively provide acces mutfuncto users whereas communicate leveraged services</p>-->
<!--                                </div>-->
<!--                            </li>-->
<!--                        </ul>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col">-->
<!--                <div class="about-left">-->
<!--                    <div class="about-thumb">-->
<!--                        <img src="{{ asset_url('images/about/01.png') }}" alt="about">-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<!-- about section ending here -->

<div class="about-section">
    <div class="container">
        <div class="row justify-content-center row-cols-xl-2 row-cols-1 align-items-end flex-row-reverse">
            <div class="col">
                <div class="about-right padding-tb">
                    <div class="section-header">
                        <span class="subtitle">About Our GlobalPath</span>
                        <h2 class="title">Reliable Study Abroad Services for a Brighter Future</h2>
                        <p>GlobalPath supports students from start to finish on their international education journey — from school selection to pre-departure orientation, ensuring a smooth transition abroad.</p>
                    </div>
                    <div class="section-wrapper">
                        <ul class="lab-ul">
                            <li>
                                <div class="sr-left">
                                    <img src="{{ asset_url('images/about/icon/01.jpg') }}" alt="about icon">
                                </div>
                                <div class="sr-right">
                                    <h5>Comprehensive Admission & Visa Support</h5>
                                    <p>Expert guidance for choosing universities, preparing documents, submitting applications, securing admission, and handling visa processes with ease.</p>
                                </div>
                            </li>
                            <li>
                                <div class="sr-left">
                                    <img src="{{ asset_url('images/about/icon/02.jpg') }}" alt="about icon">
                                </div>
                                <div class="sr-right">
                                    <h5>Travel, Accommodation & Pre-Departure Prep</h5>
                                    <p>We assist with travel booking, finding housing near your school, and preparing you for life abroad through cultural and financial orientation.</p>
                                </div>
                            </li>
                            <li>
                                <div class="sr-left">
                                    <img src="{{ asset_url('images/about/icon/03.jpg') }}" alt="about icon">
                                </div>
                                <div class="sr-right">
                                    <h5>Extras: Scholarships, Scratch Cards & Tracking</h5>
                                    <p>Access scholarship advice, purchase WAEC/NECO scratch cards(Nigerian Students), and track your application progress securely through your dashboard.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="about-left">
                    <div class="about-thumb">
                        <img src="{{ asset_url('images/about/01.png') }}" alt="about">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Instructors Section Start Here -->
<div class="instructor-section padding-tb section-bg">
    <div class="container">
        <div class="section-header text-center">
            <span class="subtitle">Meet our Agents</span>
            <h2 class="title">Your local guide to global Education</h2>
        </div>
        <div class="section-wrapper">
            <div class="row g-4 justify-content-center row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4">
                @foreach($agents as $agent)
                <div class="col">
                    <div class="instructor-item">
                        <div class="instructor-inner">
                            <div class="instructor-thumb">
                                <img src="{{ $agent->avatar_path }}" alt="instructor">
                            </div>
                            <div class="instructor-content">
                                <h4>{{ $agent->fullname ?? '' }}</h4>
                                <p>{{ $agent->phone ?? '' }}</p>
                                <span class="ratting">
                                    <i class="icofont-ui-rating"></i>
                                    <i class="icofont-ui-rating"></i>
                                    <i class="icofont-ui-rating"></i>
                                    <i class="icofont-ui-rating"></i>
                                    <i class="icofont-ui-rating"></i>
                                </span>
                            </div>
                        </div>
                        {{-- <div class="instructor-footer">
                            <ul class="lab-ul d-flex flex-wrap justify-content-between align-items-center">
                                <li><i class="icofont-book-alt"></i> 08 courses</li>
                                <li><i class="icofont-users-alt-3"></i> 30 students</li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center footer-btn">
                <p>Your network can change lives—and earn you income.<a href="{{web_url('agent')}}">Join us as an Agent!</a></p>
            </div>
        </div>
    </div>
</div>
<!-- Instructors Section Ending Here -->






<!-- Agent Partnership Section Start -->
<section class="gl-agent-partnership padding-tb">
    <div class="container">

        <div class="row align-items-center g-4">

            <div class="col-lg-5">
                <div class="agent-partner-content">
                    <span class="subtitle">AGENT PARTNERSHIP</span>

                    <h2>
                        Partner with GlobalPath and Grow Your Business
                    </h2>

                    <p>
                        Join 200+ education agents worldwide who trust GlobalPath for university placements,
                        scholarship processing, and visa support. Expand your offerings and earn competitive commissions.
                    </p>

                    <div class="agent-btns">
                        <a href="{{ agent_url() }}" class="lab-btn">
                            <span>Register as Agent</span>
                        </a>

                        <a href="{{ web_url('contact') }}" class="agent-outline-btn">
                            Talk to Us First
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="agent-feature-card">
                            <div class="icon"><i class="icofont-money-bag"></i></div>
                            <h4>Competitive Commission</h4>
                            <p>Earn industry-leading commissions on every successful placement.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="agent-feature-card">
                            <div class="icon"><i class="icofont-support"></i></div>
                            <h4>Dedicated Support</h4>
                            <p>Your own dedicated relationship manager for seamless collaboration.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="agent-feature-card">
                            <div class="icon"><i class="icofont-dashboard-web"></i></div>
                            <h4>Real-Time Dashboard</h4>
                            <p>Track all student applications and commissions in real time.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="agent-feature-card">
                            <div class="icon"><i class="icofont-live-support"></i></div>
                            <h4>24/7 Assistance</h4>
                            <p>Round-the-clock support for you and your students.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="agent-feature-card">
                            <div class="icon"><i class="icofont-certificate-alt-1"></i></div>
                            <h4>Training & Certification</h4>
                            <p>Free training and GlobalPath partner certification program.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="agent-feature-card">
                            <div class="icon"><i class="icofont-university"></i></div>
                            <h4>Global University Access</h4>
                            <p>Access to 500+ universities and exclusive partnership deals.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>
<!-- Agent Partnership Section End -->




<!-- new student feedbak section start here -->

@if(isset($visitor_feedbacks) && count($visitor_feedbacks) > 0)
<section class="student-feedbak-section padding-tb">
    <div class="container">

        <div class="section-header text-center">
            <span class="subtitle">STUDENT STORIES</span>
            <h2 class="title">Real Feedback From Our Students</h2>
            <p>
                Hear from students who have started their international education journey with GlobalPath.
            </p>

            <div class="mt-4">
            <a href="{{ route('visitor-feedback.create') }}" class="lab-btn">
            <span>Share Your Feedback</span>
            </a>
            </div>
        </div>

        <div class="swiper gl-feedback-slider">
            <div class="swiper-wrapper">

                @foreach($visitor_feedbacks as $feedback)
                    <div class="swiper-slide">
                        <div class="stu-feed-item">
                            <div class="stu-feed-inner">

                                <div class="stu-feed-top">
                                    <div class="sft-left">

                                        <div class="sftl-thumb">
                                            <img src="{{ $feedback->image_path }}" alt="{{ $feedback->name }}">
                                        </div>

                                        <div class="sftl-content">
                                            <h6>{{ $feedback->name }}</h6>

                                            <span>
                                                {{ $feedback->course }}
                                                @if($feedback->country)
                                                    - {{ $feedback->country }}
                                                @endif
                                            </span>
                                        </div>

                                    </div>

                                    <div class="sft-right">
                                        <span class="ratting">
                                            @for($i = 1; $i <= $feedback->rating; $i++)
                                                <i class="icofont-ui-rating"></i>
                                            @endfor
                                        </span>
                                    </div>
                                </div>

                                <div class="stu-feed-bottom">
                                    <p>{{ $feedback->message }}</p>

                                    @if($feedback->university)
                                        <small>
                                            {{ $feedback->university }}
                                        </small>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="swiper-pagination mt-5"></div>
        </div>

    </div>
</section>
@endif

<!-- new student feedbak section ends here -->






<!-- blog section start here -->
 <div class="blog-section padding-tb section-bg">
    <div class="container">
        <div class="section-header text-center">
            <span class="subtitle">FROM OUR BLOG POSTS</span>
            <h2 class="title">More Articles From Resource Library</h2>
        </div>
        <div class="section-wrapper">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 justify-content-center g-4">
                <div class="col">
                    <div class="post-item">
                        <div class="post-inner">
                            <div class="post-thumb">
                                <a href="#"><img src="{{ asset_url('images/blog/01.jpg') }}" alt="blog thumb"></a>
                            </div>
                            <div class="post-content">
                                <a href="#"><h4>Scottish Creatives To Receive Funded Business.</h4></a>
                                <div class="meta-post">
                                    <ul class="lab-ul">
                                        <li><i class="icofont-ui-user"></i>Begrass Tyson</li>
                                        <li><i class="icofont-calendar"></i>April 23,2021</li>
                                    </ul>
                                </div>
                                <p>Pluoresnts customize prancing apcente customer service anding ands asing in straelg Interacvely cordinate performe</p>
                            </div>
                            <div class="post-footer">
                                <div class="pf-left">
                                    <a href="#" class="lab-btn-text">Read more <i class="icofont-external-link"></i></a>
                                </div>
                                <div class="pf-right">
                                    <i class="icofont-comment"></i>
                                    <span class="comment-count">3</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="post-item">
                        <div class="post-inner">
                            <div class="post-thumb">
                                <a href="#"><img src="{{ asset_url('images/blog/02.jpg') }}" alt="blog thumb"></a>
                            </div>
                            <div class="post-content">
                                <a href="#"><h4>Scottish Creatives To Receive Funded Business.</h4></a>
                                <div class="meta-post">
                                    <ul class="lab-ul">
                                        <li><i class="icofont-ui-user"></i>Begrass Tyson</li>
                                        <li><i class="icofont-calendar"></i>April 23,2021</li>
                                    </ul>
                                </div>
                                <p>Pluoresnts customize prancing apcente customer service anding ands asing in straelg Interacvely cordinate performe</p>
                            </div>
                            <div class="post-footer">
                                <div class="pf-left">
                                    <a href="#" class="lab-btn-text">Read more <i class="icofont-external-link"></i></a>
                                </div>
                                <div class="pf-right">
                                    <i class="icofont-comment"></i>
                                    <span class="comment-count">3</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="post-item">
                        <div class="post-inner">
                            <div class="post-thumb">
                                <a href="#"><img src="{{ asset_url('images/blog/03.jpg') }}" alt="blog thumb"></a>
                            </div>
                            <div class="post-content">
                                <a href="#"><h4>Scottish Creatives To Receive Funded Business.</h4></a>
                                <div class="meta-post">
                                    <ul class="lab-ul">
                                        <li><i class="icofont-ui-user"></i>Begrass Tyson</li>
                                        <li><i class="icofont-calendar"></i>April 23,2021</li>
                                    </ul>
                                </div>
                                <p>Pluoresnts customize prancing apcente customer service anding ands asing in straelg Interacvely cordinate performe</p>
                            </div>
                            <div class="post-footer">
                                <div class="pf-left">
                                    <a href="#" class="lab-btn-text">Read more <i class="icofont-external-link"></i></a>
                                </div>
                                <div class="pf-right">
                                    <i class="icofont-comment"></i>
                                    <span class="comment-count">3</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- blog section ending here -->
<!-- blog section start here -->
{{-- <div class="blog-section padding-tb section-bg">
    <div class="container">
        <div class="section-header text-center">
            <span class="subtitle">FORM OUR BLOG POSTS</span>
            <h2 class="title">More Articles From Resource Library</h2>
        </div>
        <div class="section-wrapper">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 justify-content-center g-4">
                <div class="col">
                    <div class="post-item">
                        <div class="post-inner">
                            <div class="post-thumb">
                                <a href="#"><img src="{{ asset_url('images/blog/01.jpg') }}" alt="blog thumb"></a>
                            </div>
                            <div class="post-content">
                                <a href="#"><h4>Scottish Creatives To Receive Funded Business.</h4></a>
                                <div class="meta-post">
                                    <ul class="lab-ul">
                                        <li><i class="icofont-ui-user"></i>Begrass Tyson</li>
                                        <li><i class="icofont-calendar"></i>April 23,2021</li>
                                    </ul>
                                </div>
                                <p>Pluoresnts customize prancing apcente customer service anding ands asing in straelg Interacvely cordinate performe</p>
                            </div>
                            <div class="post-footer">
                                <div class="pf-left">
                                    <a href="#" class="lab-btn-text">Read more <i class="icofont-external-link"></i></a>
                                </div>
                                <div class="pf-right">
                                    <i class="icofont-comment"></i>
                                    <span class="comment-count">3</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="post-item">
                        <div class="post-inner">
                            <div class="post-thumb">
                                <a href="#"><img src="{{ asset_url('images/blog/02.jpg') }}" alt="blog thumb"></a>
                            </div>
                            <div class="post-content">
                                <a href="#"><h4>Scottish Creatives To Receive Funded Business.</h4></a>
                                <div class="meta-post">
                                    <ul class="lab-ul">
                                        <li><i class="icofont-ui-user"></i>Begrass Tyson</li>
                                        <li><i class="icofont-calendar"></i>April 23,2021</li>
                                    </ul>
                                </div>
                                <p>Pluoresnts customize prancing apcente customer service anding ands asing in straelg Interacvely cordinate performe</p>
                            </div>
                            <div class="post-footer">
                                <div class="pf-left">
                                    <a href="#" class="lab-btn-text">Read more <i class="icofont-external-link"></i></a>
                                </div>
                                <div class="pf-right">
                                    <i class="icofont-comment"></i>
                                    <span class="comment-count">3</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="post-item">
                        <div class="post-inner">
                            <div class="post-thumb">
                                <a href="#"><img src="{{ asset_url('images/blog/03.jpg') }}" alt="blog thumb"></a>
                            </div>
                            <div class="post-content">
                                <a href="#"><h4>Scottish Creatives To Receive Funded Business.</h4></a>
                                <div class="meta-post">
                                    <ul class="lab-ul">
                                        <li><i class="icofont-ui-user"></i>Begrass Tyson</li>
                                        <li><i class="icofont-calendar"></i>April 23,2021</li>
                                    </ul>
                                </div>
                                <p>Pluoresnts customize prancing apcente customer service anding ands asing in straelg Interacvely cordinate performe</p>
                            </div>
                            <div class="post-footer">
                                <div class="pf-left">
                                    <a href="#" class="lab-btn-text">Read more <i class="icofont-external-link"></i></a>
                                </div>
                                <div class="pf-right">
                                    <i class="icofont-comment"></i>
                                    <span class="comment-count">3</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
<!-- blog section ending here -->

<!-- Contact Section Start -->
<section class="gl-contact-section padding-tb">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-5">

                <div class="contact-left">

                    <span class="subtitle">
                        CONTACT US
                    </span>

                    <h2>
                        Let's Start Your Journey
                    </h2>

                    <p>
                        Get a free consultation from our education experts.
                        We'll respond within 24 hours.
                    </p>

                    <div class="contact-info-list">

                        <div class="contact-info-item">
                            <div class="icon">
                                <i class="icofont-location-pin"></i>
                            </div>

                            <div class="content">
                                <h5>Lagos, Nigeria</h5>
                                <p>Lagos, Nigeria</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="icon">
                                <i class="icofont-phone"></i>
                            </div>

                            <div class="content">
                                <h5>+91 96246 49935</h5>
                                <p>Main Support Line</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="icon">
                                <i class="icofont-location-pin"></i>
                            </div>

                            <div class="content">
                                <h5>Rajkot, Gujarat, India</h5>
                                <p>Rajkot, Gujarat, India</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="icon">
                                <i class="icofont-email"></i>
                            </div>

                            <div class="content">
                                <h5>globalinkscholars@gmail.com</h5>
                                <p>Email Support</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="icon">
                                <i class="icofont-clock-time"></i>
                            </div>

                            <div class="content">
                                <h5>Mon–Sat: 9AM – 7PM IST</h5>
                                <p>Working Hours</p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-7">

                <div class="contact-form-wrapper">

                    <form action="{{ web_url('contact-submit') }}" method="POST">
    @csrf

                        <div class="row g-4">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Full Name *</label>

                                    <input type="text"
                                        name="name"
                                        class="form-control"
                                        placeholder="Your full name"
                                        required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email Address *</label>

                                    <input type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="your@email.com"
                                        required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone Number</label>

                                    <input type="text"
                                        name="phone"
                                        class="form-control"
                                        placeholder="+91 XXXXX XXXXX">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>I'm Interested In</label>

                                    <select name="interest" class="form-control">
                                        <option value="">Select interest</option>
                                        <option value="University Admissions">University Admissions</option>
                                        <option value="Scholarships">Scholarships</option>
                                        <option value="Visa Assistance">Visa Assistance</option>
                                        <option value="Accommodation Support">Accommodation Support</option>
                                        <option value="Agent Partnership">Agent Partnership</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label>Message *</label>

                                    <textarea name="message"
                                            class="form-control"
                                            rows="6"
                                            placeholder="Tell us about your academic background and goals..."
                                            required></textarea>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="lab-btn">
                                    <span>Send Message</span>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

            </div>

        </div>

    </div>
</section>
<!-- Contact Section End -->


<!-- Achievement section start here -->
<div class="achievement-section padding-tb">
    <div class="container">
        <div class="section-header text-center">
            <span class="subtitle">START TO SUCCESS</span>
            <h2 class="title">Achieve Your Goals With GlobalPath</h2>
        </div>
        <div class="section-wrapper">
            <div class="counter-part mb-4">
                <div class="row g-4 row-cols-lg-4 row-cols-sm-2 row-cols-1 justify-content-center">
                    <div class="col">
                        <div class="count-item">
                            <div class="count-inner">
                                <div class="count-content">
                                    <h2><span class="count" data-to="10" data-speed="1500"></span><span>+</span></h2>
                                    <p>Expert Guidance</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="count-item">
                            <div class="count-inner">
                                <div class="count-content">
                                    <h2><span class="count" data-to="3080" data-speed="1500"></span><span>+</span></h2>
                                    <p>Students Secure Scholarships</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="count-item">
                            <div class="count-inner">
                                <div class="count-content">
                                    <h2><span class="count" data-to="330" data-speed="1500"></span><span>+</span></h2>
                                    <p>Qualified Agents And Local Guide</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="count-item">
                            <div class="count-inner">
                                <div class="count-content">
                                    <h2><span class="count" data-to="2300" data-speed="1500"></span><span>+</span></h2>
                                    <p>Global University Access</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="achieve-part">
                <div class="row g-4 row-cols-1 row-cols-lg-2">
                    <div class="col">
                        <div class="achieve-item">
                            <div class="achieve-inner">
                                <div class="achieve-thumb">
                                    <img src="{{ asset_url('images/achive/01.png') }}" alt="achieve thumb">
                                </div>
                                <div class="achieve-content">
                                    <h4>Start Teaching Today</h4>
                                    <p>Seamlessly engage technically sound coaborative reintermed goal oriented content rather than ethica</p>
                                    <a href="#" class="lab-btn"><span>Become A Instructor</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="achieve-item">
                            <div class="achieve-inner">
                                <div class="achieve-thumb">
                                    <img src="{{ asset_url('images/achive/01.png') }}" alt="achieve thumb">
                                </div>
                                <div class="achieve-content">
                                    <h4>If You Join Our Course</h4>
                                    <p>Seamlessly engage technically sound coaborative reintermed goal oriented content rather than ethica</p>
                                    <a href="#" class="lab-btn"><span>Register For Free</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</div>
<!-- Achievement section ending here -->
<!--
<script>
document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".home-slider-wrapper .home-slide");
    let current = 0;

    if (slides.length > 1) {
        setInterval(function () {
            slides[current].classList.remove("active");

            current = (current + 1) % slides.length;

            slides[current].classList.add("active");
        }, 3000);
    }
});
</script>
-->








<script>
document.addEventListener("DOMContentLoaded", function () {

    const slides = document.querySelectorAll(".home-slide");
    let current = 0;

    slides[current].classList.add("active");

    setInterval(() => {

        slides[current].classList.remove("active");
        slides[current].classList.add("prev");

        let next = (current + 1) % slides.length;

        slides[next].classList.add("active");

        setTimeout(() => {
            slides[current].classList.remove("prev");
        }, 800);

        current = next;

    }, 4000);

});
</script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".gl-feedback-slider", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".gl-feedback-slider .swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            }
        }
    });
});
</script>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const dynamicBg = document.getElementById("bannerDynamicBg");

    if (!dynamicBg) return;

    const backgrounds = [

        "{{ asset_url('images/banner/bg1.png') }}",
        "{{ asset_url('images/banner/bg2.png') }}",
        "{{ asset_url('images/banner/bg3.png') }}",
        "{{ asset_url('images/banner/bg6.png') }}"



    ];

    let current = 0;

    function changeBannerBg() {

        dynamicBg.style.backgroundImage =
            `url('${backgrounds[current]}')`;

        current = (current + 1) % backgrounds.length;
    }

    changeBannerBg();

    setInterval(changeBannerBg, 5000);

});

</script>




<script>
document.addEventListener("DOMContentLoaded", function () {
    const studentSlides = document.querySelectorAll(".dynamic-student-thumb .student-slide");

    if (studentSlides.length <= 1) return;

    let currentStudent = 0;

    setInterval(function () {
        studentSlides[currentStudent].classList.remove("active");

        currentStudent = (currentStudent + 1) % studentSlides.length;

        studentSlides[currentStudent].classList.add("active");
    }, 5000);
});
</script>




@endsection
