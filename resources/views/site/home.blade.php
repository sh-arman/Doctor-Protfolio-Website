@extends('site.layouts.layout')

@section('title','Home | Dr. M A Halim Khan')

@section('content')

<!--hero banner v2 start-->
<section class="hero-banner-v2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="hero-content-inner-v2">
                    <!-- <h4><i class="fa-solid fa-heart-pulse"></i> Dr. M A Halim Khan </h4> -->
                    <h1>Dr. M A Halim Khan </h1>
                    <p>
                        MBBS, BCS (Health)  <br>
                        MD - Endocrinology & Metabolism  <br>
                        Trained on Advanced Endocrinology (Singapore)  <br>
                        Trained on Advanced Diabetology (Boston, USA) <br>
                        Assistant Professor of Endocrinology Shaheed Suhrawardy Medical College & Hospital Diabetes, Thyroid & Hormone Specialist
                    </p>
                    <a href="{{ route('about') }}" class="btn v2">Read More</a>
                </div><!--/.hero-content-inner-v2-->
            </div>
            <div class="col-md-6">
                <div class="right-img-banner-v2">
                    <img data-aos="flip-down" src="{{ asset("img/doc/pic29-1.jpg") }}" alt="">
                </div><!--/.right-img-banner-v2-->
            </div>
        </div>
    </div><!--/.container-->
</section>
<!--hero banner v2 end-->

<!--about medifest start-->
<section class="about-sec-medifest v2 position-relative">
    <div class="left-img-about-v2 d-flex justify-content-center align-items-center">
        <img src="{{ asset("img/doc/pic10.jpeg") }}" alt="">
    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-12 col-lg-6 ms-auto">
                <div class="about-right-content-v2">
                    <div class="sec-title">
                        <h3 class="d-flex align-items-center"><span class="tb d-flex"><span data-aos="fade-left"></span><span data-aos="fade-right"></span></span> About Dr. M A Halim Khan </h3>
                        <h2>Assistant Professor of Endocrinology Shaheed Suhrawardy Medical College & Hospital Diabetes, Thyroid & Hormone Specialist</h2>
                        <p>
                            Dr. M A Halim Khan is an esteemed and highly experienced Endocrinologist with a vast wealth of knowledge in the field of Endocrinology. With extensive expertise in the management and treatment of various endocrine disorders, including diabetes, thyroid disorders, and hormone-related conditions, Dr. Khan stands out as a leading authority in his field.
                        </p>
                        <a href="{{ route('about') }}" class="btn">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
<!--about medifest end-->


    <!--our service v3 start-->
    <section class="our-service-v3-sec px-120">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-center mb-50">
                        <h3 class="d-flex align-items-center justify-content-center text-white"><span class="tb clr3 d-flex"><span data-aos="fade-left" ></span><span data-aos="fade-right" ></span></span> Dr M A Halim Khan</h3>
                        <h2 class="text-white">Special Treatments</h2>
                    </div>
                </div>
                <div class="col-12">
                    <ul class="nav custom-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('diabetes') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Diabetes
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('thyroidHormoneProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Thyroid hormone problems
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('hormonalProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Hormonal problems
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('menstrualAndBreastProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Menstrual and breast problems
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('infertilityDueToHormonalProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Infertility due to hormonal problems
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('overweightAndObese') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Overweight and obese
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('cholesterolAndFatProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Cholesterol and fat problems
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('extraShortForAge') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Extra short for age
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('largeMaleBreasts') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Large male breasts
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('excessivePhysicalWeakness') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Excessive physical weakness
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('calciumProblemInTheBody') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span>Calcium problem in the body
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('lossOfMemory') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Loss of memory
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('highBloodPressure') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> High blood pressure
                            </a>
                        </li>
                         <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('adolescentProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Adolescent problems
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('maleTesticularProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Male testicular problems
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('maleAndFemaleSexIssues') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Male and female sex issues
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('preventionOfBoneLoss') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Prevention of bone loss / back pain / body pain
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('hormonalPsychologicalProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Hormonal psychological problems
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('adrenalProblems') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Adrenal/pituitary/brain problems
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('suddenWeightGainLoss') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Sudden weight gain/loss
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('physicalAndMentalRestlessness') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Physical and mental restlessness
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('deficiencyAndExcessOfSaltInTheBody') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Deficiency and excess of salt in the body
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{ route('burningHandsFeet') }}" >
                                <span><img src="{{ asset('img/icon/doctor.png') }}" alt=""></span> Burning hands/feet
                            </a>
                        </li>



                    </ul>
                </div>
            </div>
        </div>
    </section>


{{-- <!--portfolio sec start-->
<section class="portfolio-sec px-120">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="sec-title text-center mb-50">
                    <h3 class="d-flex align-items-center justify-content-center "><span class="tb d-flex"><span data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Our Portfolio</h3>
                    <h2>Great Work's by Dr. M A Halim Khan</h2>
                </div>
            </div>
            <div class="col-12">
                <div class="row g-3 popup-gallery">
                    <div class="col-md-6">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="portfolio-inner-wrap">
                                    <a href="project-details.html">
                                        <img src="{{ asset('img/doc/pic2.jpeg') }}" alt="">
                                        <div class="inner-content">
                                            <h4>Scientist medical</h4>
                                            <p>laboratory Test</p>
                                        </div>
                                    </a>
                                    <a href="img/portfolio1.jpg" title="Scientist medical laboratory" data-sub="laboratory Test" class="gl">
                                        <div class="plus-sign"><i class="fa-regular fa-plus"></i></div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="portfolio-inner-wrap">
                                    <a href="project-details.html">
                                        <img src="{{ asset('img/doc/pic3.jpeg') }}" alt="">
                                        <div class="inner-content">
                                            <h4>Scientist medical</h4>
                                            <p>laboratory Test</p>
                                        </div>
                                    </a>
                                    <a href="img/portfolio2.jpg" title="Scientist medical laboratory" data-sub="laboratory Test" class="gl">
                                        <div class="plus-sign"><i class="fa-regular fa-plus"></i></div>
                                    </a>
                                </div><!--/.portfolio-inner-wrap-->
                            </div>
                            <div class="col-md-12">
                                <div class="portfolio-inner-wrap">
                                    <a href="project-details.html">
                                        <img src="{{ asset('img/doc/pic6.jpeg') }}" alt="">
                                        <div class="inner-content">
                                            <h4>Scientist medical laboratory</h4>
                                            <p>laboratory Test</p>
                                        </div>
                                    </a>
                                    <a href="img/portfolio3.jpg" title="Scientist medical laboratory" data-sub="laboratory Test" class="gl">
                                        <div class="plus-sign"><i class="fa-regular fa-plus"></i></div>
                                    </a>
                                </div><!--/.portfolio-inner-wrap-->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="portfolio-inner-wrap">
                                    <a href="project-details.html">
                                        <img src="{{ asset('img/doc/pic9.jpeg') }}" alt="">
                                        <div class="inner-content">
                                            <h4>Scientist medical laboratory</h4>
                                            <p>laboratory Test</p>
                                        </div>
                                    </a>
                                    <a href="img/portfolio4.jpg" title="Scientist medical laboratory" data-sub="laboratory Test" class="gl">
                                        <div class="plus-sign"><i class="fa-regular fa-plus"></i></div>
                                    </a>
                                </div><!--/.portfolio-inner-wrap-->
                            </div>
                            <div class="col-md-6">
                                <div class="portfolio-inner-wrap">
                                    <a href="project-details.html">
                                        <img src="{{ asset('img/doc/pic12.jpeg') }}" alt="">
                                        <div class="inner-content">
                                            <h4>Scientist medical</h4>
                                            <p>laboratory Test</p>
                                        </div>
                                    </a>
                                    <a href="img/portfolio5.jpg" title="Scientist medical laboratory" data-sub="laboratory Test" class="gl">
                                        <div class="plus-sign"><i class="fa-regular fa-plus"></i></div>
                                    </a>
                                </div><!--/.portfolio-inner-wrap-->
                            </div>
                            <div class="col-md-6">
                                <div class="portfolio-inner-wrap">
                                    <a href="project-details.html">
                                        <img src="{{ asset('img/doc/pic19.jpeg') }}" alt="">
                                        <div class="inner-content">
                                            <h4>Scientist medical</h4>
                                            <p>laboratory Test</p>
                                        </div>
                                    </a>
                                    <a href="img/portfolio6.jpg" title="Scientist medical laboratory" data-sub="laboratory Test" class="gl">
                                        <div class="plus-sign"><i class="fa-regular fa-plus"></i></div>
                                    </a>
                                </div><!--/.portfolio-inner-wrap-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!--/.container-->
</section>
<!--portfolio sec end--> --}}

<!--appointment form sec start-->
<div class="appointment-sec-v2 px-120 overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 ms-auto">
                <div class="hero-apply-appointment-wrap v2" >
                    <div class="sec-title">
                        <h3 class="d-flex align-items-center"><span class="tb clr2 d-flex"><span data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Appointment</h3>
                        <h2>Apply For Treatments</h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <input type="text" placeholder="Your Full Name*" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <input type="email" placeholder="Email Address*" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <input type="tel" placeholder="Phone Number*" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <input id="datepicker" placeholder="Preferred Date" class="form-control" >
                        </div>
                        <div class="col-md-6">
                            <div class="select-cstm">
                                <select class="form-select" id="open-serv-id">
                                    <option>Type of Services</option>
                                    <option>Urgent</option>
                                    <option>Service 2</option>
                                    <option>Service 3</option>
                                    <option>Urgent</option>
                                </select>
                                <label for="open-serv-id"><i class="fa fa-chevron-down"></i></label>
                            </div>
                        </div>
                         <div class="col-md-6">
                            <input type="text" placeholder="Address*" class="form-control">
                        </div>
                        <!-- <div class="col-md-6">
                            <div class="select-cstm">
                                <select class="form-select" id="name-serv-id">
                                    <option>Name of Doctor</option>
                                    <option>Doc </option>
                                    <option>Service 2</option>
                                    <option>Service 3</option>
                                    <option>Urgent</option>
                                </select>
                                <label for="name-serv-id"><i class="fa fa-chevron-down"></i></label>
                            </div>
                        </div> -->
                        <!-- <div class="col-md-12">
                            <input type="text" placeholder="Address*" class="form-control">
                        </div> -->
                        <div class="col-md-12">
                            <textarea class="form-control" placeholder="Message" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" class="btn v2">New Appointment</button>
                        </div>
                    </div>
                </div><!--/.hero-apply-appointment-wrap-->
            </div>
        </div>
    </div><!--/.container-->
    <div class="left-img-appt-dm d-none d-lg-inline-block">
        <img src="img/doc/pic22.jpeg" data-aos="fade-up" data-aos-duration="3000" alt="">
    </div>
</div>
<!--appointment form sec end-->

<!--working step sec start-->
<!-- <section class="working-step-sec position-relative overflow-hidden px-120">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="sec-title text-center mb-50">
                    <h3 class="d-flex align-items-center justify-content-center "><span class="tb d-flex"><span data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Our Portfolio</h3>
                    <h2>Greet Work That We Done</h2>
                </div>
            </div>
            <div class="col-12">
                <div class="row g-4 justify-content-center">
                    <div class="col-md-4 col-lg-3">
                        <div class="work-steps-inner" data-aos="flip-left" data-aos-delay="100">
                            <div class="imgs">
                                <img src="img/home2/steps1.png" alt="">
                                <span class="num">01</span>
                            </div>
                            <div class="cont">
                                <h3>Emergency Care</h3>
                                <p>It is a long established fact that a
                                    ract by the readable content</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="work-steps-inner" data-aos="flip-left" data-aos-delay="300">
                            <div class="imgs">
                                <img src="img/home2/steps2.png" alt="">
                                <span class="num">02</span>
                            </div>
                            <div class="cont">
                                <h3>Highest Quality</h3>
                                <p>It is a long established fact that a
                                    ract by the readable content</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="work-steps-inner" data-aos="flip-left" data-aos-delay="500">
                            <div class="imgs">
                                <img src="img/home2/steps3.png" alt="">
                                <span class="num">03</span>
                            </div>
                            <div class="cont">
                                <h3>Operation Theatre</h3>
                                <p>It is a long established fact that a
                                    ract by the readable content</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="work-steps-inner" data-aos="flip-left" data-aos-delay="700">
                            <div class="imgs">
                                <img src="img/home2/steps4.png" alt="">
                                <span class="num">04</span>
                            </div>
                            <div class="cont">
                                <h3>Outdoor Checkup</h3>
                                <p>It is a long established fact that a
                                    ract by the readable content</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <img src="img/home2/process-shape1.png" alt="" class="shape-left-proc">
    <img src="img/home2/process-shape2.png" alt="" class="shape-right-proc">
</section> -->
<!--working step sec end-->

<!--testimonial sec-->
<!-- <section class="testimonial-sec px-120">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="sec-title text-center mb-50">
                    <h3 class="d-flex align-items-center justify-content-center "><span class="tb d-flex"><span data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Our Testimonials</h3>
                    <h2>Patient experience our services</h2>
                </div>
            </div>
            <div class="col-12">
                <div class="testimonial-slider-slick">
                    <div class="single">
                        <div class="testimonial-inner-wrap">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="img/home2/client1.png" alt="">
                                </div>
                                <div class="flex-grow-1">
                                    <h4>Kristin Waon</h4>
                                    <p>Patient</p>
                                </div>
                                <svg width="58" height="50" viewBox="0 0 58 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M57.439 16.2669C56.9284 14.4074 56.6731 12.4705 55.9073 10.7402C52.895 3.87047 47.4832 0.4098 40.1312 0.048236C35.5107 -0.184197 35.3575 0.280674 35.4341 4.5936C35.4851 8.7774 35.4596 8.7774 39.5185 8.80323C45.1857 8.85488 49.3467 13.581 48.7085 19.2627C48.5043 21.148 47.1513 22.3877 45.1601 22.4393C42.735 22.491 40.3099 22.5684 37.8847 22.4135C34.0811 22.1811 31.0433 25.5901 31.0433 28.8958C31.0433 33.5961 30.9412 38.2706 31.0688 42.9709C31.1709 46.5091 34.0301 49.2466 37.5529 49.2983C42.0713 49.3757 46.5642 49.3499 51.0826 49.2983C54.2991 49.2466 56.5455 47.258 57.2348 44.004C57.2858 43.7973 57.3879 43.6166 57.4645 43.41C57.439 34.3451 57.439 25.306 57.439 16.2669Z" fill="#3661FC"/>
                                <path d="M-4.95456e-07 43.6429C0.66372 44.8568 1.1998 46.1997 2.06774 47.2586C3.24202 48.7307 4.9779 49.2988 6.84143 49.2988C11.1811 49.2988 15.5208 49.3246 19.8606 49.2988C23.6387 49.273 26.2935 46.8195 26.3446 42.9715C26.4212 33.9066 26.5233 24.8158 26.268 15.751C26.0893 8.80378 20.2435 2.24399 13.1468 0.616961C11.0535 0.126269 8.85811 0.152099 6.68825 0.0746187C5.36081 0.0229678 4.59498 0.797744 4.5184 2.11487C4.44182 3.69025 4.44182 5.29145 4.5184 6.89266C4.59498 8.1323 5.38634 8.77795 6.6372 8.8296C7.81147 8.88126 9.03681 8.80378 10.1856 9.01039C15.2145 9.81099 18.4821 14.4597 17.6652 19.6248C17.4099 21.3294 16.0569 22.414 14.0913 22.4399C11.7172 22.4657 9.31761 22.4399 6.94353 22.4399C3.36966 22.4399 1.07216 24.2735 0.178692 27.8375C0.178692 27.9408 0.0765813 28.0441 -1.85012e-06 28.1474C-1.39857e-06 33.3126 -9.47011e-07 38.4778 -4.95456e-07 43.6429Z" fill="#3661FC"/>
                                </svg>
                            </div>
                            <p>There are many variations of passages of Lorem Ipsums as available, but the majority have suffered alteration in some form by as injecte humour, or randomised words which don't look evens slightly beli. If you are going to use a passage of Lorem.</p>
                        </div>
                    </div>
                    <div class="single">
                        <div class="testimonial-inner-wrap">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="img/home2/client2.png" alt="">
                                </div>
                                <div class="flex-grow-1">
                                    <h4>Aslehan Bert</h4>
                                    <p>Patient</p>
                                </div>
                                <svg width="58" height="50" viewBox="0 0 58 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M57.439 16.2669C56.9284 14.4074 56.6731 12.4705 55.9073 10.7402C52.895 3.87047 47.4832 0.4098 40.1312 0.048236C35.5107 -0.184197 35.3575 0.280674 35.4341 4.5936C35.4851 8.7774 35.4596 8.7774 39.5185 8.80323C45.1857 8.85488 49.3467 13.581 48.7085 19.2627C48.5043 21.148 47.1513 22.3877 45.1601 22.4393C42.735 22.491 40.3099 22.5684 37.8847 22.4135C34.0811 22.1811 31.0433 25.5901 31.0433 28.8958C31.0433 33.5961 30.9412 38.2706 31.0688 42.9709C31.1709 46.5091 34.0301 49.2466 37.5529 49.2983C42.0713 49.3757 46.5642 49.3499 51.0826 49.2983C54.2991 49.2466 56.5455 47.258 57.2348 44.004C57.2858 43.7973 57.3879 43.6166 57.4645 43.41C57.439 34.3451 57.439 25.306 57.439 16.2669Z" fill="#3661FC"/>
                                <path d="M-4.95456e-07 43.6429C0.66372 44.8568 1.1998 46.1997 2.06774 47.2586C3.24202 48.7307 4.9779 49.2988 6.84143 49.2988C11.1811 49.2988 15.5208 49.3246 19.8606 49.2988C23.6387 49.273 26.2935 46.8195 26.3446 42.9715C26.4212 33.9066 26.5233 24.8158 26.268 15.751C26.0893 8.80378 20.2435 2.24399 13.1468 0.616961C11.0535 0.126269 8.85811 0.152099 6.68825 0.0746187C5.36081 0.0229678 4.59498 0.797744 4.5184 2.11487C4.44182 3.69025 4.44182 5.29145 4.5184 6.89266C4.59498 8.1323 5.38634 8.77795 6.6372 8.8296C7.81147 8.88126 9.03681 8.80378 10.1856 9.01039C15.2145 9.81099 18.4821 14.4597 17.6652 19.6248C17.4099 21.3294 16.0569 22.414 14.0913 22.4399C11.7172 22.4657 9.31761 22.4399 6.94353 22.4399C3.36966 22.4399 1.07216 24.2735 0.178692 27.8375C0.178692 27.9408 0.0765813 28.0441 -1.85012e-06 28.1474C-1.39857e-06 33.3126 -9.47011e-07 38.4778 -4.95456e-07 43.6429Z" fill="#3661FC"/>
                                </svg>
                            </div>
                            <p>There are many variations of passages of Lorem Ipsums as available, but the majority have suffered alteration in some form by as injecte humour, or randomised words which don't look evens slightly beli. If you are going to use a passage of Lorem.</p>
                        </div>
                    </div>
                    <div class="single">
                        <div class="testimonial-inner-wrap">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="img/home2/client1.png" alt="">
                                </div>
                                <div class="flex-grow-1">
                                    <h4>Kristin Waon</h4>
                                    <p>Patient</p>
                                </div>
                                <svg width="58" height="50" viewBox="0 0 58 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M57.439 16.2669C56.9284 14.4074 56.6731 12.4705 55.9073 10.7402C52.895 3.87047 47.4832 0.4098 40.1312 0.048236C35.5107 -0.184197 35.3575 0.280674 35.4341 4.5936C35.4851 8.7774 35.4596 8.7774 39.5185 8.80323C45.1857 8.85488 49.3467 13.581 48.7085 19.2627C48.5043 21.148 47.1513 22.3877 45.1601 22.4393C42.735 22.491 40.3099 22.5684 37.8847 22.4135C34.0811 22.1811 31.0433 25.5901 31.0433 28.8958C31.0433 33.5961 30.9412 38.2706 31.0688 42.9709C31.1709 46.5091 34.0301 49.2466 37.5529 49.2983C42.0713 49.3757 46.5642 49.3499 51.0826 49.2983C54.2991 49.2466 56.5455 47.258 57.2348 44.004C57.2858 43.7973 57.3879 43.6166 57.4645 43.41C57.439 34.3451 57.439 25.306 57.439 16.2669Z" fill="#3661FC"/>
                                <path d="M-4.95456e-07 43.6429C0.66372 44.8568 1.1998 46.1997 2.06774 47.2586C3.24202 48.7307 4.9779 49.2988 6.84143 49.2988C11.1811 49.2988 15.5208 49.3246 19.8606 49.2988C23.6387 49.273 26.2935 46.8195 26.3446 42.9715C26.4212 33.9066 26.5233 24.8158 26.268 15.751C26.0893 8.80378 20.2435 2.24399 13.1468 0.616961C11.0535 0.126269 8.85811 0.152099 6.68825 0.0746187C5.36081 0.0229678 4.59498 0.797744 4.5184 2.11487C4.44182 3.69025 4.44182 5.29145 4.5184 6.89266C4.59498 8.1323 5.38634 8.77795 6.6372 8.8296C7.81147 8.88126 9.03681 8.80378 10.1856 9.01039C15.2145 9.81099 18.4821 14.4597 17.6652 19.6248C17.4099 21.3294 16.0569 22.414 14.0913 22.4399C11.7172 22.4657 9.31761 22.4399 6.94353 22.4399C3.36966 22.4399 1.07216 24.2735 0.178692 27.8375C0.178692 27.9408 0.0765813 28.0441 -1.85012e-06 28.1474C-1.39857e-06 33.3126 -9.47011e-07 38.4778 -4.95456e-07 43.6429Z" fill="#3661FC"/>
                                </svg>
                            </div>
                            <p>There are many variations of passages of Lorem Ipsums as available, but the majority have suffered alteration in some form by as injecte humour, or randomised words which don't look evens slightly beli. If you are going to use a passage of Lorem.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!--testimonial sec-->

    <!--faq sec start-->
    <section class="faq-sec px-120">
        <div class="container">
            <div class="row">
                <div class="col-md-6 ms-auto">
                    <div class="sec-title mb-4 pb-2">
                        <h3 class="d-flex align-items-center "><span class="tb d-flex"><span data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Common Questions</h3>
                        <h2>Frequently Asked Questions</h2>
                    </div>
                    <div class="accordion" id="Gen_accordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    What is hormone?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Hormones are the chemical substances that are produced by different glands in the body and are carried to various organs through blood.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Are hormone diseases treatable/curable?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Most of them, yes. We need to understand why the hormone level is high or low by different tests mainly blood tests. In most the cases treatment is much simple than it is thought.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Do I need to take medication for whole life if I have wrong hormone?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>This depends on the exact diagnosis. If this is due to deficiency of a hormone and we are replacing the deficient hormone then in most of the cases the answer is yes.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Are hormone problems genetic?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Well, not as a routine. Some of the problems in the field of Endocrinology has connection with genes no doubt.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Who is at risk of developing Thyroid disease?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Family history of thyroid is the main risk factor. If you have a family history and you have symptoms suggestive of under- or overactive thyroid, it is worth seeing your doctor for a physical examination and blood test.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Is Goitre and Cancer same?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>No, certainly not. Thyroid cancer is not common. A big thyroid gland for whatever the reason is called goitre.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    If I have thyroid problem, is my baby at risk?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Baby in mother’s womb needs good thyroid balance of the mother, thyroid hormone problem is a common cause of miscarriage.
                                        Also for growth of the baby depends on mother’s thyroid balance. It is very rare to have thyroid problem in the baby for mother’s thyroid issue, so there is nothing much to worry from that point.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Is there a treatment for short stature? Why an adult cannot grow taller?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Yes, there is treatment for short stature. Initially good balanced diet with exercise, thyroid function screening and treatment of chronic diseases are tried with regular growth monitoring.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div><!--/.accordion-->
                </div>
                <div class="col-md-6 ms-auto">
                    <img src="{{ asset("img/doc/pic12.jpeg") }}" alt="">
                    <img src="{{ asset("img/doc/pic16.jpeg") }}" alt="">
                </div>

            </div>
    </section>
    <!--faq sec end-->

<!--publication sec start-->
<section class="blog-sec px-120">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="sec-title text-center mb-50">
                    <h3 class="d-flex align-items-center justify-content-center "><span class="tb d-flex"><span data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Dr. M A Halim</h3>
                    <h2>Publication & Journal</h2>
                </div>
            </div>
            <div class="col-12">
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="100">
                            <div class="imgs">
                                <img src="img/publication/confirm.jpg" alt="">
                                {{-- <a href="blog-details.html" class="hidden-link">go there</a> --}}
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                </ul>
                                <h4>
                                    {{-- <a href="blog-details.html"> --}}
                                    {{-- Confirm A Unique Guideline For Quick Revision & Correct Answer of MD/MS/MPhil/Diploma MCQs --}}
                                {{-- </a> --}}
                            </h4>
                                {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="300">
                            <div class="imgs">
                                <img src="{{ asset('img/publication/pub4.jpeg') }}" alt="">
                                {{-- <a href="blog-details.html" class="hidden-link">go there</a> --}}
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                </ul>
                                <h4>
                                    {{-- <a href="blog-details.html"> --}}
                                        {{-- রমজানে ডায়েবেটিস রোগীর করণীয় --}}
                                    {{-- </a> --}}
                                </h4>
                                {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                            <div class="imgs">
                                <img src="img/publication/diabetics.jpg" alt="">
                                {{-- <a href="blog-details.html" class="hidden-link">go there</a> --}}
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                </ul>
                                <h4>
                                    {{-- <a href="blog-details.html"> --}}
                                        {{-- ডায়বেটিস নিয়ন্ত্রণের চাবি কাঠি --}}
                                    {{-- </a> --}}
                                </h4>
                                {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                            <div class="imgs">
                                <img src="{{ asset('img/publication/journal-1.png') }}" alt="">
                                <a href="{{ asset('img/publication/journal-1.pdf') }}" class="hidden-link">go there</a>
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                </ul>
                                {{-- <h4> --}}
                                    {{-- <a href="blog-details.html"> --}}
                                        {{-- ডায়বেটিস নিয়ন্ত্রণের চাবি কাঠি --}}
                                    {{-- </a> --}}
                                {{-- </h4> --}}
                                {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                            <div class="imgs">
                                <img src="{{ asset('img/publication/journal-2.png') }}" alt="">
                                <a href="{{ asset('img/publication/journal-2.pdf') }}" class="hidden-link">go there</a>
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                </ul>
                                {{-- <h4> --}}
                                    {{-- <a href="blog-details.html"> --}}
                                        {{-- ডায়বেটিস নিয়ন্ত্রণের চাবি কাঠি --}}
                                    {{-- </a> --}}
                                {{-- </h4> --}}
                                {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                            <div class="imgs">
                                <img src="{{ asset('img/publication/journal-3.png') }}" alt="">
                                <a href="{{ asset('img/publication/journal-3.pdf') }}" class="hidden-link">go there</a>
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                </ul>
                                {{-- <h4> --}}
                                    {{-- <a href="blog-details.html"> --}}
                                        {{-- ডায়বেটিস নিয়ন্ত্রণের চাবি কাঠি --}}
                                    {{-- </a> --}}
                                {{-- </h4> --}}
                                {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                            <div class="imgs">
                                <img src="{{ asset('img/publication/journal-4.png') }}" alt="">
                                <a href="{{ asset('img/publication/journal-4.pdf') }}" class="hidden-link">go there</a>
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                </ul>
                                {{-- <h4> --}}
                                    {{-- <a href="blog-details.html"> --}}
                                        {{-- ডায়বেটিস নিয়ন্ত্রণের চাবি কাঠি --}}
                                    {{-- </a> --}}
                                {{-- </h4> --}}
                                {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                            <div class="imgs">
                                <img src="{{ asset('img/publication/journal-5.png') }}" alt="">
                                <a href="{{ asset('img/publication/journal-5.pdf') }}" class="hidden-link">go there</a>
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                </ul>
                                {{-- <h4> --}}
                                    {{-- <a href="blog-details.html"> --}}
                                        {{-- ডায়বেটিস নিয়ন্ত্রণের চাবি কাঠি --}}
                                    {{-- </a> --}}
                                {{-- </h4> --}}
                                {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- <!--blog sec start-->
<section class="blog-sec px-120">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="sec-title text-center mb-50">
                    <h3 class="d-flex align-items-center justify-content-center "><span class="tb d-flex"><span data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Our News</h3>
                    <h2>See Our Latest Blog</h2>
                </div>
            </div>
            <div class="col-12">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="100">
                            <div class="imgs">
                                <img src="img/blog1.jpg" alt="">
                                <span class="tag">Ct Scan Working</span>
                                <a href="blog-details.html" class="hidden-link">go there</a>
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Admin</li>
                                    <li><i class="fa-regular fa-calendar-days"></i> 10 Jan 2023</li>
                                </ul>
                                <h4><a href="blog-details.html">Doctor getting patient ready for as ct scan discussing working</a></h4>
                                <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a>
                            </div>
                        </div><!--/.single-blog-inner-->
                    </div>
                    <div class="col-md-4">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="300">
                            <div class="imgs">
                                <img src="img/blog2.jpg" alt="">
                                <span class="tag">Research Laboratory</span>
                                <a href="blog-details.html" class="hidden-link">go there</a>
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Admin</li>
                                    <li><i class="fa-regular fa-calendar-days"></i> 10 Jan 2023</li>
                                </ul>
                                <h4><a href="blog-details.html">hospital laboratory. modern equipment in research laboratory</a></h4>
                                <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a>
                            </div>
                        </div><!--/.single-blog-inner-->
                    </div>
                    <div class="col-md-4">
                        <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                            <div class="imgs">
                                <img src="img/blog3.jpg" alt="">
                                <span class="tag">Doctors Meeting</span>
                                <a href="blog-details.html" class="hidden-link">go there</a>
                            </div>
                            <div class="cont">
                                <ul class="meta">
                                    <li><i class="fa-regular fa-user"></i> By Admin</li>
                                    <li><i class="fa-regular fa-calendar-days"></i> 10 Jan 2023</li>
                                </ul>
                                <h4><a href="blog-details.html">Doctors and nurses discussing together
                                    at clipboard</a></h4>
                                <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a>
                            </div>
                        </div><!--/.single-blog-inner-->
                    </div>
                </div>
            </div>
        </div>
    </div><!--/.container-->
</section>
<!--blog sec end--> --}}
@endsection
