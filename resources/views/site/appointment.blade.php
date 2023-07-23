@extends('site.layouts.layout')

@section('title', 'Appointment | Dr. M A Halim Khan')

@section('content')



    <!--header breadcrumb start-->
    <div class="header-breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="inner-bread-cont">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Appointment</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!--/.container-->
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
                            <h5>Assistant Professor of Endocrinology Shaheed Suhrawardy Medical College & Hospital Diabetes,
                                Thyroid & Hormone Specialist</h5>
                            <p>MBBS, BCS (Health) <br>
                                MD - Endocrinology & Metabolism <br>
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
                                <li><a title="Facebook ID" href="https://www.facebook.com/drhalimkhan?mibextid=ZbWKwL"><i
                                            class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a title="Facebook Page"
                                        href="https://www.facebook.com/profile.php?id=100063774326038&mibextid=ZbWKwL"><i
                                            class="fa-brands fa-facebook-f"></i></a></li>
                                {{-- <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li> --}}
                                <li><a title="Youtube" href="https://youtube.com/@dr.m.ahalimkhan2992"><i
                                            class="fa-brands fa-youtube"></i></a></li>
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
                                    <h3>+880 1884693642 , +880 1712560552</h3>
                                    <p>Emergency Cases</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-7 col-lg-8">
                    <div class="left-sidebar-doc-dt">
                        <form action="{{ route('sendAppointmentToMail') }}">
                            @csrf
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <input name="name" type="text" placeholder="Your Full Name*" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <input name="email" type="email" placeholder="Email Address*" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <input name="phone" type="tel" placeholder="Phone Number*" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <input name="date" id="datepicker" placeholder="Preferred Date" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <div class="select-cstm">
                                        <select name="location" class="form-select">
                                            <option>Seelct Location</option>
                                            <option value="Labaid Diagnostic - Malibagh, Dhaka">1. Labaid Diagnostic -
                                                Malibagh, Dhaka</option>
                                            <option value="Farazy Hospital - Banasree, Dhaka">2. Farazy Hospital - Banasree,
                                                Dhaka</option>
                                            <option value="D Akbar Healthcare ltd - Bashundhara RA, Dhaka">3. D Akbar
                                                Healthcare ltd - Bashundhara RA, Dhaka</option>
                                            <option value="Sunetro Diagnostic Centre - Chotobazar, Netrokona">4. Sunetro
                                                Diagnostic Centre - Chotobazar, Netrokona</option>
                                        </select>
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
    </section>

@endsection
