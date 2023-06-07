@extends('site.layouts.layout')

@section('title','Postmenopausal Syndrome | Dr. M A Halim Khan')

@section('content')


    <!--header breadcrumb start-->
    <div class="header-breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="inner-bread-cont">
                        <h2>Treatment</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Postmenopausal Syndrome</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div><!--/.container-->
    </div>
    <!--header breadcrumb end-->

    <!--service details start-->
    <section class="service-details-pg ">
        <div class="container">
            <div class="row gy-5">
                <div class="col px-5">
                    <div class="right-details-srv">
                        <div class="mn-img">
                            <img src="img/service-dt1.jpg" alt="">
                        </div>
                        <div class="mn-title">
                            <h2>Postmenopausal Syndrome</h2>
                            <p>
                                Postmenopausal syndrome, also known as postmenopause, refers to a range of symptoms experienced by women after they have gone through menopause. During menopause, the ovaries stop producing estrogen and progesterone, leading to hormonal changes that can result in various symptoms. These symptoms can include hot flashes, night sweats, vaginal dryness, mood swings, sleep disturbances, reduced libido, urinary problems, weight gain, and changes in skin and hair. The duration and severity of symptoms can vary among women, and they may last for a few months to several years. Postmenopausal syndrome is managed through various approaches, including hormone replacement therapy (HRT) or non-hormonal medications to address specific symptoms, as well as lifestyle changes such as exercise, a healthy diet, stress management, and regular check-ups. Each woman's experience is unique, and individualized care is important to address specific symptoms and concerns associated with postmenopausal syndrome.
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--service details end-->

   @endsection
