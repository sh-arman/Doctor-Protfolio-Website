<!DOCTYPE html>
    {{-------------------------------------------------------------------------
    --------------------------------------------------------------------------
       Author: Shajedul Hasan Arman - armanhassan504@gmail.com
    --------------------------------------------------------------------------
       Github: https://github.com/sh-arman
       Linkedin: https://www.linkedin.com/in/armanhassan504
    --------------------------------------------------------------------------- --}}
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html lang="en" class="no-js">
<!--<![endif]-->

<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    {{-- <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"> --}}

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="description" content="Dr MA Halim ">
    <meta name="author" content="Shajedul Hasan Arman | armanhassan504@gmail.com | https://github.com/sh-arman | https://www.linkedin.com/in/armanhassan504">

    <title>@yield('title')</title>
    <!-- Standard Favicon -->
    {{-- <link rel="icon" href="img/fav/favicon-96x96.png"> --}}

    <!-- Touch Icons - iOS and Android 2.1+ -->
    {{-- <link rel="apple-touch-icon" href="img/fav/android-icon-48x48.png">
    <link rel="apple-touch-icon" sizes="72x72" href="img/fav/android-icon-72x72.png" >
    <link rel="apple-touch-icon" sizes="114x114" href="img/fav/apple-icon-114x114.png" > --}}

    <!--bootstrap v5.2.3 -->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/bootstrap.min.css') }}">
    <!--meanmenu-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/meanmenu.css') }}">
    <!--flag css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/flags.css') }}">
    <!--fontawesome v6 css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/fontawesome.all.min.css') }}">
    <!--date picker-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/gijgo.min.css') }}">
    <!--aos-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/aos.css') }}">
    <!--slick slider-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/slick.css') }}">
    <!--magnific popup-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/magnific-popup.css') }}">
    <!--odometer-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/css/odometer-theme-default.css') }}">
    <!--main style-->
    <link rel="stylesheet" type="text/css" href="{{ asset('front/style.css') }}">

    <!--modernizr-->
    <script src="{{ asset('front/js/vendor/modernizr.js') }}"></script>

    <!--[if lt IE 9]>
    <script src="js/html5/respond.min.js"></script>
    <![endif]-->
</head>

<body data-spy="scroll" data-target=".navbar" data-offset="60">
    {{-- <div class="se-pre-con"></div> --}}


    <!-- main nav start -->
    @include('site.layouts.header')
    <!-- /.navbar -->
     <!--popup search box-->
    {{-- <div id="search">
        <button type="button" class="close">×</button>
        <form>
            <input type="search" value="" placeholder="type keyword(s) here" >
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div> --}}
    <!--popup search box-->

    @yield('content')

    <section class="contact-pg-wrap px-120">
        <div class="container">
            <div class="row gy-5">
                <div class="col-md-6">
                    <div class="left0-map-cont">
                        <div class="mapouter h-100">
                            <div class="gmap_canvas h-100">
                                <iframe id="gmap_canvas" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d50475.41419498632!2d90.3988229669363!3d23.74087077695178!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b809fd8d4487%3A0x7c9b3001d76ccc77!2sFarazy%20Hospital%20Ltd.!5e0!3m2!1sen!2sbd!4v1685444588169!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div><!--/.left0-map-cont-->
                </div>
                <div class="col-md-6">
                    <div class="contact-info-right">
                        <h2>Chambers Info</h2>
                        <p>Our Contact Info and we' ll respond as soon as possible</p>
                        <div class="row gy-4 mt-3">
                            <div class="col-lg-6">
                                <a href="https://goo.gl/maps/LPPgVF7wLBu5aJ297" target="_blank">
                                <h4>1.	Farazy Hospital</h4>
                                <p>Address:<strong>Banasree, Dhaka</strong></p>
                                {{-- <p>Email: <a href="mailto:medifay@example.com">medifay@example.com</a></p> --}}
                                <p>Phone: <a href="tel:12356">+880 1766111137</a></p>
                                <p>Visiting Hour: <strong>5.00pm-7.30pm</strong> </p>
                                <p>Closed Days: <strong>Friday and Tuesday</strong> </p>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="https://goo.gl/maps/CrjiYBTKBM7tNAFf6" target="_blank">
                                <h4>2.	Labaid Diagnostic</h4>
                                <p>Address:<strong>House # B65, Chowdhury Para, Malibagh, Dhaka</strong></p>
                                {{-- <p>Email: <a href="mailto:medifay@example.com">medifay@example.com</a></p> --}}
                                <p>Phone: <a href="tel:12356">+880 1766660208</a></p>
                                <p>Visiting Hour: <strong>7.30pm to 10.30pm</strong>  </p>
                                <p>Open Days: <strong>Saturday, Monday & Wednesday</strong> </p>
                            </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="https://goo.gl/maps/vk8MkRpodJqF8WaDA" target="_blank">
                                <h4>3.	D Akbar Healthcare ltd </h4>
                                <p>Address:<strong>Bashundhara RA, House no-50, Road no-2, Block-D, Dhaka.</strong></p>
                                {{-- <p>Email: <a href="mailto:medifay@example.com">medifay@example.com</a></p> --}}
                                <p>Phone: <a href="tel:12356">+88 1300936013</a></p>
                                <p>Visiting Hour: <strong>8.30pm to 10.30pm</strong>  </p>
                                <p>Open Days: <strong>Sunday, Tuesday and Wednesday</strong> </p>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="https://goo.gl/maps/R43CRBT13JbTLJgVA" target="_blank">
                                <h4>4.	Sunetro Diagnostic Centre</h4>
                                <p>Address:<strong>Chotobazar, Netrokona</strong></p>
                                {{-- <p>Email: <a href="mailto:medifay@example.com">medifay@example.com</a></p> --}}
                                <p>Phone: <a href="tel:12356">+88 175603003</a></p>
                                <p>Visiting Hour: <strong>7.30pm to 10.30pm</strong>  </p>
                                <p>Open Days: <strong>Friday</strong> </p>
                                </a>
                            </div>
                        </div>
                    </div><!--/.contact-info-right-->
                </div>
            </div>
        </div><!--/.container-->
    </section>


    <!--footer above info start-->
{{-- <div class="footer-above-sec ">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="inner-ftr-info">
                    <div class="row justify-content-between align-items-center gy-5">
                        <h4 class="text-center text-light">Chambers</h4>
                        <div class="col-md-4 col-xl-4 border-right">
                            <!-- <div class="ftr-info-wrap"> -->
                                <!-- <div class="icon">
                                    <img src="img/icon/map.svg" alt="">
                                </div> -->
                                <div class="cont text-light">
                                    <p>
                                        <!-- <img class="icon" src="img/icon/phone.svg" alt="">  -->
                                        Farazy Hospital <br>
                                        Address: Banasree, Dhaka <br>
                                        Phone: 01766111137 <br>
                                        Visiting Hour: 5.00pm-7.30pm <br>
                                        Closed: Friday and Tuesday
                                    </p>
                                </div>
                            <!-- </div> -->
                        </div>
                        <div class="col-md-4 col-xl-4  border-right">
                            <!-- <div class="ftr-info-wrap"> -->
                                <!-- <div class="icon">
                                    <img src="img/icon/clock.svg" alt="">
                                </div> -->
                                <div class="cont text-light">
                                    <p>
                                        <!-- <img class="icon" src="img/icon/phone.svg" alt="">  -->
                                        Labaid Diagnostic <br>
                                        Address: House # B65, Chowdhury Para, Malibagh, Dhaka <br>
                                        Phone: 01766660208 <br>
                                        Visiting Hour: 7.30pm to 10.30pm (Sat, Mon & Wed)
                                    </p>
                                </div>
                            <!-- </div> -->
                        </div>
                        <div class="col-md-4 col-xl-3">
                            <!-- <div class="ftr-info-wrap"> -->
                            <!-- <div class="icon">
                                <img src="img/icon/phone.svg" alt="">
                            </div> -->
                                <div class="cont text-light">
                                    <p>
                                        <!-- <img class="icon" src="img/icon/phone.svg" alt="">  -->
                                        D Akbar Healthcare ltd  <br>
                                        Address: Bashundhara RA, House no-50, Road no-2, Block-D, Dhaka. <br>
                                        Phone: 01300936013 <br>
                                        Visiting hour: 8.30 pm to 10.30 pm (Sunday, Tuesday and Wednesday)
                                    </p>
                                </div>
                            <!-- </div> -->
                        </div>

                        <div class="col-md-4 col-xl-3">
                            <!-- <div class="ftr-info-wrap"> -->
                            <!-- <div class="icon">
                                <img src="img/icon/phone.svg" alt="">
                            </div> -->
                                <div class="cont text-light">
                                    <p>
                                        <!-- <img class="icon" src="img/icon/phone.svg" alt="">  -->
                                        Sunetro Diagnostic Centre <br>
                                        Address:Chotobazar, Netrokona  <br>
                                        Phone: 0175603003<br>
                                        Visiting time: Friday
                                    </p>
                                </div>
                            <!-- </div> -->
                        </div>
                    </div>
                </div><!--/.inner-ftr-info-->
            </div>
        </div>
    </div><!--/.container-->
</div> --}}
<!--footer above info end-->

    <!--footer main start-->
    @include('site.layouts.footer')
    <!--footer main end-->
    <a href="javascript:" id="return-to-top" ><i class="fa-solid fa-arrow-up"></i></a>

    <!--jquery-->
    <script src="{{ asset('front/js/jquery.js') }}"></script>
    <!--bootstrap bundle v5.2.3-->
    <script src="{{ asset('front/js/vendor/bootstrap.bundle.js') }}"></script>
    <!--meanmenu-->
    <script src="{{ asset('front/js/vendor/jquery.meanmenu.js') }}"></script>
    <!--flag-->
    <script src="{{ asset('front/js/vendor/jquery.flagstrap.min.js') }}"></script>
    <!--aos-->
    <script src="{{ asset('front/js/vendor/aos.js') }}"></script>
    <!--date picker-->
    <script src="{{ asset('front/js/vendor/date-picker.js') }}"></script>
    <!--magnificient-->
    <script src="{{ asset('front/js/vendor/magnific-popup.min.js') }}"></script>
    <!--odometer-->
    <script src="{{ asset('front/js/vendor/odometer.min.js') }}"></script>
    <!--slick-->
    <script src="{{ asset('front/js/vendor/slick.min.js') }}"></script>
    <!--easing js-->
    <script src="{{ asset('front/js/vendor/easing.js') }}"></script>
    <!--main script-->
    <script src="{{ asset('front/js/main.js') }}"></script>

</body>
</html>
