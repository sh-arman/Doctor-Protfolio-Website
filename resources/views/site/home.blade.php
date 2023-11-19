@extends('site.layouts.layout')

@section('title', 'Home | Dr. M A Halim Khan')


@section('content')


    <section class="hero-banner-v2">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="hero-content-inner-v2">
                        <h1>Dr. M A Halim Khan </h1>
                        <p>
                            MBBS, BCS (Health) <br>
                            MD - Endocrinology & Metabolism <br>
                            Trained on Advanced Endocrinology (Singapore) <br>
                            Trained on Advanced Diabetology (Boston, USA) <br>
                            Diabetes, Thyroid & Hormone Specialist <br>
                            Associate Professor & Head of the Department of Endocrinology <br> Shaheed Suhrawardy Medical College & Hospital <br>

                        </p>
                        <a href="{{ route('about') }}" class="btn v2">Read More</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="right-img-banner-v2">
                        <img data-aos="flip-down" src="{{ asset('img/doc/pic29-1.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-sec-medifest v2 position-relative">
        <div class="left-img-about-v2 d-flex justify-content-center align-items-center">
            <img src="{{ asset('img/doc/pic10.jpeg') }}" alt="">
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12 col-lg-6 ms-auto">
                    <div class="about-right-content-v2">
                        <div class="sec-title">
                            <h3 class="d-flex align-items-center"><span class="tb d-flex"><span
                                        data-aos="fade-left"></span><span data-aos="fade-right"></span></span> About Dr. M A
                                Halim Khan </h3>
                            <h2>Diabetes, Thyroid & Hormone Specialist <br> Associate Professor & Head of the Department of Endocrinology <br>
                                Shaheed Suhrawardy Medical College & Hospital <br>
                                </h2>
                            <p>
                                Dr. M A Halim Khan is an esteemed and highly experienced Endocrinologist with a vast wealth
                                of knowledge in the field of Endocrinology. With extensive expertise in the management and
                                treatment of various endocrine disorders, including diabetes, thyroid disorders, and
                                hormone-related conditions, Dr. Khan stands out as a leading authority in his field.
                            </p>
                            <a href="{{ route('about') }}" class="btn">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section class="our-service-v3-sec px-120">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-center mb-50">
                        <h3 class="d-flex align-items-center justify-content-center text-white"><span
                                class="tb clr3 d-flex"><span data-aos="fade-left"></span><span
                                    data-aos="fade-right"></span></span> Dr. M A Halim Khan</h3>
                        <h2 class="text-white">Special Treatments</h2>
                    </div>
                </div>
                <div class="col-12">
                    <div class="row g-4">

                        <div class="col-md-3">
                            <a href=" {{ route('diabetes') }}">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/diabetics.jpeg') }}" alt="">
                                    </div>
                                    <h3>Diabetes</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('thyroidHormoneProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/Thyroid-Problems.jpeg') }}" alt="">
                                    </div>
                                    <h3>Thyroid hormone problems</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('hormonalProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/hormon imbalance.jpeg') }}" alt="">
                                    </div>
                                    <h3>Hormonal problems</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('menstrualAndBreastProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/menstrual and breast problem.png') }}" alt="">
                                    </div>
                                    <h3> Menstrual and breast problems </h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('infertilityDueToHormonalProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/infertility problem.jpeg') }}" alt="">
                                    </div>
                                    <h3> Infertility due to hormonal problems </h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('overweightAndObese') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/obesity.jpeg') }}" alt="">
                                    </div>
                                    <h3>Overweight and obese</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('cholesterolAndFatProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/Cholesterol and fat problems-pic.jpg') }}"
                                            alt="">
                                    </div>
                                    <h3>Cholesterol and fat problems</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('extraShortForAge') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/short stature.webp') }}" alt="">
                                    </div>
                                    <h3>Extra short stature for age</h3>
                                </div>
                            </a>
                        </div>


                    </div>
                </div>

                <div class="collapsiblebox">See More</div>

                <div class="col-12 conbox">
                    <div class="row g-4">

                        <div class="col-md-3">
                            <a href=" {{ route('largeMaleBreasts') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/large breast for man.jpeg') }}" alt="">
                                    </div>
                                    <h3>Large male breasts</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('excessivePhysicalWeakness') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/physical and mental restlessness.jpeg') }}"
                                            alt="">
                                    </div>
                                    <h3>Excessive physical weakness</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('calciumProblemInTheBody') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/calcium problem.jpeg') }}" alt="">
                                    </div>
                                    <h3>Calcium problem in the body</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('lossOfMemory') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/memori loss.jpeg') }}" alt="">
                                    </div>
                                    <h3>Loss of memory</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('highBloodPressure') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/high blood pressure.jpeg') }}" alt="">
                                    </div>
                                    <h3>High blood pressure</h3>
                                </div>
                            </a>
                        </div>


                        <div class="col-md-3">
                            <a href=" {{ route('adolescentProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/adolescent problem.jpeg') }}" alt="">
                                    </div>
                                    <h3>Adolescent problems</h3>
                                </div>
                            </a>
                        </div>


                        <div class="col-md-3">
                            <a href=" {{ route('maleTesticularProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/male testicular problem.webp') }}" alt="">
                                    </div>
                                    <h3>Male testicular problems</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('maleAndFemaleSexIssues') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/male and female sex issue.jpeg') }}" alt="">
                                    </div>
                                    <h3>Male and female sex issues</h3>
                                </div>
                            </a>
                        </div>


                        <div class="col-md-3">
                            <a href=" {{ route('preventionOfBoneLoss') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/bone loss_back pain.jpeg') }}" alt="">
                                    </div>
                                    <h3>Prevention of bone loss / back pain / body pain</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('hormonalPsychologicalProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/hormonal psychological problem.jpeg') }}"
                                            alt="">
                                    </div>
                                    <h3>Hormonal psychological problems</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('adrenalProblems') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/pituinary brain problem.jpeg') }}" alt="">
                                    </div>
                                    <h3>Adrenal/pituitary/brain problems</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('suddenWeightGainLoss') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/sudden weighr loss.webp') }}" alt="">
                                    </div>
                                    <h3>Sudden weight gain/loss</h3>
                                </div>
                            </a>
                        </div>


                        <div class="col-md-3">
                            <a href=" {{ route('physicalAndMentalRestlessness') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/exxecisve weekness.jpeg') }}" alt="">
                                    </div>
                                    <h3>Physical and mental restlessness</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('deficiencyAndExcessOfSaltInTheBody') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/obisity and colestralar.jpeg') }}" alt="">
                                    </div>
                                    <h3>Deficiency and excess of salt in the body</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('burningHandsFeet') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/burning hand feet.jpeg') }}" alt="">
                                    </div>
                                    <h3>Burning hands/feet</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('polycysticOvarySyndrome') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/Polycystic ovary syndrome (PCOS).jpeg') }}"
                                            alt="">
                                    </div>
                                    <h3>Polycystic ovary syndrome (PCOS)</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('excessiveFacialHairInWomen') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/facialhair.jpeg') }}" alt="">
                                    </div>
                                    <h3>Excessive facial hair in Women</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('highCholesterolProblem') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/cholesterol.jpeg') }}" alt="">
                                    </div>
                                    <h3>High cholesterol problem</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('precociousPuberty') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/precocious puberty.jpeg') }}" alt="">
                                    </div>
                                    <h3>Precocious puberty</h3>
                                </div>
                            </a>
                        </div>

                        <div class="col-md-3">
                            <a href=" {{ route('delayedPuberty') }} ">
                                <div class="service-inner-v2" data-aos="zoom-in">
                                    <div class="imgs">
                                        <img src="{{ asset('img/ser/delayed puberty.avif') }}" alt="">
                                    </div>
                                    <h3>Delayed puberty</h3>
                                </div>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="appointment-sec-v2 px-120 overflow-hidden" id="appointment">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 ms-auto">
                    <div class="hero-apply-appointment-wrap v2">
                        <div class="sec-title">
                            <h3 class="d-flex align-items-center"><span class="tb clr2 d-flex"><span
                                        data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Appointment
                            </h3>
                            <h2>Apply For Treatments</h2>
                        </div>
                        <form action="{{ route('sendAppointmentToMail') }}">
                            @csrf
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <input name="name" type="text" placeholder="Your Full Name*"
                                        class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <input name="email" type="email" placeholder="Email Address*"
                                        class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <input name="phone" type="tel" placeholder="Phone Number*"
                                        class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <input name="date" id="datepicker" placeholder="Preferred Date"
                                        class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <div class="select-cstm">
                                        <select name="location" class="form-select" id="open-serv-id">
                                            <option>Seelct Location</option>
                                            <option value="Labaid Diagnostic - Malibagh, Dhaka">1. Labaid Diagnostic -
                                                Malibagh, Dhaka</option>
                                            <option value="Farazy Hospital - Banasree, Dhaka">2. Farazy Hospital -
                                                Banasree, Dhaka</option>
                                            <option value="D Akbar Healthcare ltd - Bashundhara RA, Dhaka">3. D Akbar
                                                Healthcare ltd - Bashundhara RA, Dhaka</option>
                                            <option value="Sunetro Diagnostic Centre - Chotobazar, Netrokona">4. Sunetro
                                                Diagnostic Centre - Chotobazar, Netrokona</option>
                                        </select>
                                        <label for="open-serv-id"><i class="fa fa-chevron-down"></i></label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <textarea name="msg" class="form-control" placeholder="Message" rows="3"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn v2">Send Request</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="left-img-appt-dm d-none d-lg-inline-block">
            <img src="{{ asset('img/doc/pic31.jpeg') }}" data-aos="fade-up" data-aos-duration="300" alt="">
        </div>
    </div>


    <div class="appointment-ftr-sec">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-md-6">
                    <div class="sec-title appt-title">
                        <h3>Latest Events of</h3>
                        <h2>Dr. M A Halim Khan</h2>
                        <p>you can make quickly schedule an appointment with Dr. M A Halim Khan at a nearby chamber, you can
                            easily do so within minutes by make an appointment. Simply choose a Chamber and time time that
                            suits you best, and make appointment for yourself.</p>
                        <a href="{{ route('gallary') }}" class="btn">See More</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="video">
                        <div class="video-box">
                            <a href="https://www.youtube.com/watch?v=sCma3bSqlvY">
                                <img class="video-img" src="{{ asset('img/doc/pic15.jpeg') }}" alt="">
                                <span class="video-play d-inline-flex  justify-content-center align-items-center">
                                    <i class="fa fa-play"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="faq-sec px-80">
        <div class="container">
            <div class="row">
                <div class="col-md-6 ms-auto">
                    <div class="sec-title mb-4 pb-2">
                        <h3 class="d-flex align-items-center "><span class="tb d-flex"><span
                                    data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Common
                            Questions</h3>
                        <h2>Frequently Asked Questions</h2>
                    </div>
                    <div class="accordion" id="Gen_accordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    What is hormone?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Hormones are the chemical substances that are produced by different glands in the
                                        body and are carried to various organs through blood.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Are hormone diseases treatable/curable?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Most of them, yes. We need to understand why the hormone level is high or low by
                                        different tests mainly blood tests. In most the cases treatment is much simple than
                                        it is thought.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Do I need to take medication for whole life if I have wrong hormone?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>This depends on the exact diagnosis. If this is due to deficiency of a hormone and we
                                        are replacing the deficient hormone then in most of the cases the answer is yes.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    Are hormone problems genetic?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                                data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Well, not as a routine. Some of the problems in the field of Endocrinology has
                                        connection with genes no doubt.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFour">
                                    Who is at risk of developing Thyroid disease?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                                data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Family history of thyroid is the main risk factor. If you have a family history and
                                        you have symptoms suggestive of under- or overactive thyroid, it is worth seeing
                                        your doctor for a physical examination and blood test.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseFour">
                                    Is Goitre and Cancer same?
                                </button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                                data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>No, certainly not. Thyroid cancer is not common. A big thyroid gland for whatever the
                                        reason is called goitre.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSeven">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseFour">
                                    If I have thyroid problem, is my baby at risk?
                                </button>
                            </h2>
                            <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
                                data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Baby in mother’s womb needs good thyroid balance of the mother, thyroid hormone
                                        problem is a common cause of miscarriage.
                                        Also for growth of the baby depends on mother’s thyroid balance. It is very rare to
                                        have thyroid problem in the baby for mother’s thyroid issue, so there is nothing
                                        much to worry from that point.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingEight">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseFour">
                                    Is there a treatment for short stature? Why an adult cannot grow taller?
                                </button>
                            </h2>
                            <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight"
                                data-bs-parent="#Gen_accordion">
                                <div class="accordion-body">
                                    <p>Yes, there is treatment for short stature. Initially good balanced diet with
                                        exercise, thyroid function screening and treatment of chronic diseases are tried
                                        with regular growth monitoring.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/.accordion-->
                </div>
                <div class="col-md-6 ms-auto">
                    <img src="{{ asset('img/doc/pic12.jpeg') }}" alt="">
                    <img src="{{ asset('img/doc/pic16.jpeg') }}" alt="">
                </div>

            </div>
    </section>

    <section class="blog-sec px-120">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-center mb-50">
                        <h3 class="d-flex align-items-center justify-content-center "><span class="tb d-flex"><span
                                    data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Dr. M A Halim
                        </h3>
                        <h2>Publications & Journals</h2>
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
                                    {{-- <h5>
                                        Confirm A Unique Guideline For Quick Revision & Correct Answer of
                                        MD/MS/MPhil/Diploma MCQs
                                    </h5> --}}
                                    {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="300">
                                <div class="imgs">
                                    <img src="{{ asset('img/publication/ছন্দময়-ডায়াবেটিস.webp') }}" alt="">
                                    {{-- <a href="blog-details.html" class="hidden-link">go there</a> --}}
                                </div>
                                <div class="cont">

                                    <h5>
                                        ছন্দময় ডায়াবেটিস - ডা. এম. এ হালিম খান
                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="300">
                                <div class="imgs">
                                    <img src="{{ asset('img/publication/ছন্দে-ছন্দে-পুষ্টি-জ্ঞান.png') }}" alt="">
                                    {{-- <a href="blog-details.html" class="hidden-link">go there</a> --}}
                                </div>
                                <div class="cont">

                                    <h5>
                                        ছন্দে ছন্দে পুষ্টি জ্ঞান
                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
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

                                    <h5>
                                        রমজানে ডায়েবেটিস রোগীর করণীয়
                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                                <div class="imgs">
                                    <img src="img/publication/diabetics.jpg" alt="">
                                </div>
                                <div class="cont">

                                    <h5>
                                        ডায়বেটিস নিয়ন্ত্রণের চাবি কাঠি
                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
                                    {{-- <a href="blog-details.html" class="readM">Read More <i class="fa-solid fa-long-arrow-right"></i></a> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                                <div class="imgs">
                                    <img src="{{ asset('img/publication/journal-1.png') }}" alt="">
                                    <a href="{{ asset('img/publication/journal-1.pdf') }}" class="hidden-link">go
                                        there</a>
                                </div>
                                <div class="cont">

                                    <h5>
                                        Sensitivity, Specificity, and Predictive values Measurement of Serum Thyroglobulin
                                        Considering Urinary Idone Status as Gold Standard.

                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                                <div class="imgs">
                                    <img src="{{ asset('img/publication/journal-2.png') }}" alt="">
                                    <a href="{{ asset('img/publication/journal-2.pdf') }}" class="hidden-link">go
                                        there</a>
                                </div>
                                <div class="cont">

                                    <h5>
                                        Determination of Serum Thyroglobulin Concentration insimple Diffuse Goiter
                                        Patient with Know Iodine Stutus.
                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                                <div class="imgs">
                                    <img src="{{ asset('img/publication/journal-3.png') }}" alt="">
                                    <a href="{{ asset('img/publication/journal-3.pdf') }}" class="hidden-link">go
                                        there</a>
                                </div>
                                <div class="cont">

                                    <h5>
                                        Frequency of Thyroid Dysfunction In Newly Detected Adult Patients With Type W Diabetes Mellitus Attending A Tertiary Care Hospital of Bangladesh.
                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                                <div class="imgs">
                                    <img src="{{ asset('img/publication/journal-4.png') }}" alt="">
                                    <a href="{{ asset('img/publication/journal-4.pdf') }}" class="hidden-link">go
                                        there</a>
                                </div>
                                <div class="cont">

                                    <h5>
                                        Comparison of Thyroglobulin Levels among Different Ages, Gender and Grade of Goiter
                                        in Patients with Simple Diffuse Goiter.
                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="single-blog-inner" data-aos="fade-in" data-aos-delay="500">
                                <div class="imgs">
                                    <img src="{{ asset('img/publication/journal-5.png') }}" alt="">
                                    <a href="{{ asset('img/publication/journal-5.pdf') }}" class="hidden-link">go
                                        there</a>
                                </div>
                                <div class="cont">

                                    <h5>
                                        Comparison of thyroid Functional Status among Different Level of Glycaemic Status
                                    </h5>
                                    <ul class="meta">
                                        <li><i class="fa-regular fa-user"></i> By Dr. M A Halim</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        var coll = document.getElementsByClassName("collapsiblebox");
        var i;

        for (i = 0; i < coll.length; i++) {
            coll[i].addEventListener("click", function() {
                this.innerHTML = 'See More';
                this.classList.toggle("active");
                var conbox = this.nextElementSibling;
                if (conbox.style.maxHeight) {
                    conbox.style.maxHeight = null;
                } else {
                    this.innerHTML = 'See Less';
                    conbox.style.maxHeight = conbox.scrollHeight + "px";
                }
            });
        }
    </script>

@endsection
