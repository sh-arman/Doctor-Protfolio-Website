@extends('site.layouts.layout')

@section('title','About | Dr. M A Halim Khan')

@section('content')



    <!--header breadcrumb start-->
    <div class="header-breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="inner-bread-cont">
                        <h2>Doctor Details</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Doctor details</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div><!--/.container-->
    </div>
    <!--header breadcrumb end-->

    <!--doctor details pg start-->
    <section class="doctor-details-pg ">
        <div class="container">
            <div class="row">
                <div class="col-md-5 col-lg-4">
                    <div class="left-sidebar-doc-dt">
                        <div class="imgs">
                            <img src="{{ asset('img/doc/pic11.jpeg') }}" alt="">
                        </div>
                        <div class="d-nm">
                            <h3>Dr. M A Halim Khan</h3>
                            <h5>Assistant Professor of Endocrinology Shaheed Suhrawardy Medical College & Hospital Diabetes, Thyroid & Hormone Specialist</h5>
                            <p>MBBS, BCS (Health)  <br>
                                MD - Endocrinology & Metabolism  <br>
                                Trained on Advanced Endocrinology (Singapore) <br>
                                Trained on Advanced Diabetology (Boston, USA) <br>
                                </p>
                        </div>
                        <div class="d-nm">
                            <h3>Personal Info</h3>
                            <p>Phone: + (880) 1712560552<br>
                                E-mail: dr.mahalimkhan@gmail.com</p>
                        </div>
                        <div class="d-social">
                            <h3>Follow Me Social</h3>
                            <ul class="social">
                                <li><a title="Facebook ID" href="https://www.facebook.com/drhalimkhan?mibextid=ZbWKwL"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a title="Facebook Page" href="https://www.facebook.com/profile.php?id=100063774326038&mibextid=ZbWKwL"><i class="fa-brands fa-facebook-f"></i></a></li>
                                {{-- <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li> --}}
                                <li><a title="Youtube" href="https://youtube.com/@dr.m.ahalimkhan2992"><i class="fa-brands fa-youtube"></i></a></li>
                                {{-- <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li> --}}
                            </ul>
                        </div>
                        <div class="d-emr">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="icon">
                                        <img src="img/icon/support-white.png" alt="">
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h3>+880 1766111137 , +880 1712560552</h3>
                                    <p>Emergency Cases</p>
                                </div>
                            </div>
                        </div>
                    </div><!--/.left-sidebar-doc-dt-->
                </div>
                <div class="col-md-7 col-lg-8">
                    <div class="right-content-dDetails">
                        <h2>About Dr. M A Halim Khan</h2>
                        <p>An esteemed and highly experienced endocrinologist with a vast wealth of knowledge in the field of endocrinology. With extensive expertise in the management and treatment of various endocrine disorders, including diabetes, thyroid disorders, and hormone-related conditions, Dr. Khan stands out as a leading authority in his field. His particular focus lies in the diagnosis and management of thyroid diseases, encompassing thyroid nodules, goiters, and thyroid cancer. Additionally, he possesses comprehensive proficiency in the treatment of diabetes, offering tailored care to patients that encompasses insulin therapy, lifestyle modifications, and nutritional counseling. Dr. Khan's patient-centered approach is renowned for its compassion and dedication. </p>
                        <p>He takes the time to actively listen to his patients' concerns, ensuring a thorough understanding of their condition and presenting them with clear explanations of their treatment options. Collaborating closely with his patients, he develops personalized treatment plans that best align with their unique needs and supports them in attaining their health goals. As a result, Dr. Khan has earned a stellar reputation as one of the foremost endocrinologists in his field, recognized for his unwavering commitment to his patients' well-being.</p>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h2>Education</h2>
                                <div class="table-responsive">
                                    <table>
                                        <thead>
                                            <tr>
                                                <td>Year</td>
                                                <td>Degree</td>
                                                <td>Institue</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>2003</td>
                                                <td>MBBS </td>
                                                <td>Mymensingh Medical College </td>
                                            </tr>
                                            <tr>
                                                <td>2016</td>
                                                <td>BCS Health (Endocrinology & Metabolism) </td>
                                                <td>BSMMU </td>
                                            </tr>
                                            {{-- <tr>
                                                <td>2022</td>
                                                <td>B.Med.MB</td>
                                                <td>Medical University USA</td>
                                            </tr> --}}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12 mt-2">
                                <h2>Experienced Training</h2>
                                <div class="table-responsive">
                                    <table>
                                        <thead>
                                            <tr>
                                                {{-- <td>Year</td> --}}
                                                <td>Department</td>
                                                <td>Hospital</td>
                                                <td>Country</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                {{-- <td>2014</td> --}}
                                                <td>Advanced Endocrinology</td>
                                                <td>MAYO Clinic.</td>
                                                <td>Singapore</td>
                                            </tr>
                                            <tr>
                                                {{-- <td>2018</td> --}}
                                                <td>Advanced Diabetology</td>
                                                <td>Boston University</td>
                                                <td>USA</td>
                                            </tr>
                                            {{-- <tr>
                                                <td>2022</td>
                                                <td>B.Med.MB</td>
                                                <td>Medical University USA</td>
                                            </tr> --}}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row gy-5">

                            <div class="col-lg-12">
                                <h2>Membership</h2>
                                <ul class="list-bullet-icon">
                                    <li>Member of American Diabetes Association (ADA)</li>
                                    <li>Member of American Association of Clinical Endocrinology (AACE)</li>
                                    <li>Executive Committee member of Association of Clinical Endocrinologist & Diabetologist of Bangladesh (ACEDB)</li>
                                    <li>Information, communication & Public Relations Secretary of ACEDB</li>
                                    <li>Member of Bangladesh Endocrine Society (BES)</li>
                                </ul>
                            </div>

                            <div class="col-lg-12 mt-2">
                                <h2>Speaker</h2>
                                <ul class="list-bullet-icon">
                                    <li>Speaker of govt. NCD programme of Bangladesh at tertiary care hospitals</li>
                                    <li>Used to speak at national & international seminars</li>
                                    <p>Media link: Regular @ National Electronic & print medias as a guest to talk about health-related issues</p>
                                </ul>
                            </div>

                            <div class="col-lg-12">
                                <h2>Skills of Doctor</h2>
                                <div class="single-progress">
                                    <label class="d-flex justify-content-between">
                                        <span>Patient Satisfaction</span>
                                        <span>99%</span>
                                    </label>
                                    <div class="progress">
                                        <div class="progress-bar" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000" data-aos-anchor-placement="top bottom" role="progressbar" aria-label="Basic example" style="width: 99%" aria-valuenow="99" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div><!--/.single-progress-->
                                <div class="single-progress">
                                    <label class="d-flex justify-content-between">
                                        <span>Medic Success</span>
                                        <span>95%</span>
                                    </label>
                                    <div class="progress st2">
                                        <div class="progress-bar" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000" data-aos-anchor-placement="top bottom" role="progressbar" aria-label="Basic example" style="width: 95%" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div><!--/.single-progress-->
                                <div class="single-progress">
                                    <label class="d-flex justify-content-between">
                                        <span>Patient Referral</span>
                                        <span>70%</span>
                                    </label>
                                    <div class="progress st3">
                                        <div class="progress-bar" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000" data-aos-anchor-placement="top bottom" role="progressbar" aria-label="Basic example" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div><!--/.single-progress-->
                            </div>
                        </div>
                    </div>
                    {{-- <div class="appnt-schdules-doc">
                        <h2>Appointment Schedules: </h2>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <td>Day</td>
                                        <td>Time</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td class="h-15" colspan="3"></td></tr>
                                    <tr>
                                        <td>
                                            SUN
                                        </td>
                                        <td>11:30AM- 02:30PM</td>
                                        <td>
                                            <a href="#" class="btn st3">Now Appointment</a>
                                        </td>
                                    </tr>
                                    <tr><td class="h-15" colspan="3"></td></tr>
                                    <tr>
                                        <td>
                                            THU
                                        </td>
                                        <td>12:00PM- 05:30PM</td>
                                        <td>
                                            <a href="#" class="btn st3">Now Appointment</a>
                                        </td>
                                    </tr>
                                    <tr><td class="h-15" colspan="3"></td></tr>
                                    <tr>
                                        <td>
                                            SUN
                                        </td>
                                        <td>02:00PM- 07:00PM</td>
                                        <td>
                                            <a href="#" class="btn st3">Now Appointment</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div><!--/.container-->
    </section>
    <!--doctor details pg end-->

  @endsection
