@extends('site.layouts.layout')

@section('title','Hormone & Bodyache | Dr. M A Halim Khan')

@section('content')


    <div class="header-breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="inner-bread-cont">
                        <h2>Treatment</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"> Hormone & Bodyache</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="service-details-pg ">
        <div class="container">
            <div class="row gy-5">
                <div class="col px-5">
                    <div class="right-details-srv">
                        <div class="mn-img">
                            <img src="img/service-dt1.jpg" alt="">
                        </div>
                        <div class="mn-title">
                            <h2>Hormone & Bodyache</h2>
                            <p>
                                Hormones play a significant role in regulating various bodily functions, including pain perception and the body's response to pain. Hormonal imbalances can sometimes contribute to body aches and discomfort. <br>
                                Here are some key points regarding hormones and body aches: <br>
                            </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/treatment.png" alt=""></div>
                                    <h4>Estrogen and Progesterone</h4>
                                    <p>Estrogen and progesterone are two primary female hormones that fluctuate throughout the menstrual cycle. Changes in hormone levels, particularly during certain phases of the cycle or during menopause, can impact pain perception and sensitivity.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/support.png" alt=""></div>
                                    <h4>Menstrual Pain</h4>
                                    <p>Many women experience menstrual cramps or dysmenorrhea during their periods. These cramps are caused by uterine contractions triggered by hormonal changes. Prostaglandins, hormone-like substances, play a role in these contractions and can contribute to the pain experienced.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/infection.png" alt=""></div>
                                    <h4>Musculoskeletal Pain</h4>
                                    <p>Hormonal imbalances, such as low estrogen levels, can affect the musculoskeletal system and lead to joint pain, muscle aches, and stiffness. These symptoms are commonly reported during menopause when estrogen levels decline.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Fibromyalgia</h4>
                                    <p>
                                        Fibromyalgia is a chronic pain disorder characterized by widespread musculoskeletal pain, fatigue, and tender points. Hormonal imbalances, particularly alterations in the stress hormone cortisol and the brain's neurotransmitters, may contribute to the development or exacerbation of fibromyalgia symptoms.
                                    </p>
                                </div>
                            </li>
                        </ul>
                        <p>
                            It is important to note that while hormonal imbalances can contribute to body aches, other factors such as underlying medical conditions, lifestyle factors, stress, and physical activity levels can also play a role. If you are experiencing persistent or severe body aches, it is advisable to consult with a healthcare professional for a comprehensive evaluation and appropriate management strategies.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

   @endsection
