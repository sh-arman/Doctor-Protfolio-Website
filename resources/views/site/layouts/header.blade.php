<header class="header-style-1 position-relative">
    <div class="top_nav_soc">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-xl-8 d-none d-md-inline-block">
                    <div class="left-content-top">
                        <ul>
                            <li>
                                <a href="tel:01884693642"><i class='fa-solid fa-phone'></i> 01884693642,
                                    01712560552</a>
                                <!-- <a href="#"><i class='fa-solid fa-phone'></i> +880 1712560552</a> -->
                            </li>
                            <li>
                                <a href="mailto: dr.mahalimkhan@gmail.com"><i class='fa-solid fa-envelope'></i>
                                    dr.mahalimkhan@gmail.com</a>
                            </li>
                            <li class="d-none d-xl-inline-block">
                                <a href="https://goo.gl/maps/LPPgVF7wLBu5aJ297" target="_blank"><i
                                        class="fa-solid fa-location-dot"></i> Farazy Hospital, Banasree, Dhaka</a>
                            </li>
                        </ul>
                    </div>
                    <!--/.left-content-top-->
                </div>
                <div class="col-md-4 col-xl-4">
                    <div class="right-content-top text-center text-md-end">
                        <ul>
                            <li>
                                <a title="Facebook ID" href="https://www.facebook.com/drhalimkhan?mibextid=ZbWKwL"><i
                                        class='fa-brands fa-facebook-f'></i></a>
                            </li>
                            <li>
                                <a title="Facebook Page"
                                    href="https://www.facebook.com/profile.php?id=100063774326038&mibextid=ZbWKwL"><i
                                        class='fa-brands fa-facebook-f'></i></a>
                            </li>
                            {{-- <li>
                                <a href="#"><i class='fa-brands fa-linkedin-in' ></i></a>
                            </li>
                            <li>
                                <a href="#"><i class='fa-brands fa-twitter' ></i></a>
                            </li> --}}
                            <li>
                                <a title="Youtube" href="https://youtube.com/@dr.m.ahalimkhan2992"><i
                                        class='fa-brands fa-youtube'></i></a>
                            </li>

                            <li>
                                {{-- <div class="option-item  d-xl-inline-block"> --}}
                                    <a href="{{ route('appointment') }}" class="" style="background: white; padding: .5rem 1rem; border-radius: 5px; color: #0463FA; font-weight: bold;">Appointment</a>
                                {{-- </div> --}}
                            </li>

                            {{-- <li>
                                <div id="options"
                                     data-input-name="country2"
                                     data-selected-country="US">
                                </div>
                            </li> --}}
                        </ul>
                    </div>
                    <!--/.right-content-top-->
                </div>
            </div>
        </div>
    </div>
    <div class="navbar-area">
        <div class="main-responsive-nav">
            <div class="container">
                <div class="main-responsive-menu">
                    <div class="logo">
                        <a href="{{ route('home') }}">
                            {{-- <img src="{{ asset('img/logo2.png') }}"  alt="image"> --}}
                            <img style="border-radius: 100%; width: 4rem; height: 4rem;"
                                src="{{ asset('img/doc/logo.jpeg') }}" alt="">
                        </a>
                    </div>
                    <!--/.logo-->
                </div>
            </div>
        </div>
        <div class="main-navbar">
            <div class="container">
                <nav class="navbar navbar-expand-md navbar-light">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img style="border-radius: 100%; width: 4rem; height: 4rem;"
                            src="{{ asset('img/doc/logo.jpeg') }}" alt="image">
                    </a>
                    <a class="nav-link" href="{{ route('home') }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Dr. M A Halim Khan</a>
                    <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto">




                            <li class="nav-item">
                                <a href="{{ route('home') }}" class="nav-link"> Home
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('about') }}" class="nav-link"> About <i
                                        class="fa-solid fa-chevron-down"></i>
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="{{ route('about-bn') }}" class="nav-link">জীবন বৃত্তান্ত</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('endocrineDisorders') }}" class="nav-link ">Endocrine Disorders</a>
                            </li>


                            <li class="nav-item">
                                <a href="{{ route('gallary') }}" class="nav-link">Gallary & Events
                                    <i class="fa-solid fa-chevron-down"></i>
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="{{ route('achievements') }}" class="nav-link">Achievements/Rewards</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('extraCurricularActivity') }}" class="nav-link">International
                                            Activities</a>
                                    </li>

                                </ul>
                            </li>


                            <li class="nav-item">
                                <a href="{{ route('extraCurricularActivity') }}" class="nav-link">Extra-curricular
                                    Activity
                                    <i class="fa-solid fa-chevron-down"></i>
                                </a>


                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="{{ route('extraCurricularActivity') }}" class="nav-link">Write-Up</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('recitation') }}" class="nav-link">Recitation</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('song') }}" class="nav-link">Song</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('seminar') }}" class="nav-link">Interviews</a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('home') }}" class="nav-link ">Lecture</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('seminar') }}" class="nav-link ">Seminar</a>
                            </li>




                        </ul>
                        {{-- <div class="others-options d-flex align-items-center">
                            <div class="option-item  d-xl-inline-block">
                                <a href="{{ route('appointment') }}" class="btn btn-sm">Appointment</a>
                            </div>
                        </div> --}}
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
