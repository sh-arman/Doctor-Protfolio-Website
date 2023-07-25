<!DOCTYPE html>
{{-- -----------------------------------------------------------------------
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
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="description" content="Dr MA Halim ">
    <meta name="author"
        content="Shajedul Hasan Arman | armanhassan504@gmail.com | https://github.com/sh-arman | https://www.linkedin.com/in/armanhassan504">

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



    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v17.0"
        nonce="QDRMpsCu"></script>
    <!--modernizr-->
    <script src="{{ asset('front/js/vendor/modernizr.js') }}"></script>

    <!--[if lt IE 9]>
    <script src="js/html5/respond.min.js"></script>
    <![endif]-->
</head>

<body data-spy="scroll" data-target=".navbar" data-offset="60">
    {{-- <div class="se-pre-con"></div> --}}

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



    @include('site.layouts.footer')




    <a href="javascript:" id="return-to-top"><i class="fa-solid fa-arrow-up"></i></a>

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
