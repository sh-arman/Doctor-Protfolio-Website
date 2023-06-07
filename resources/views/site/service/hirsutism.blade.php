@extends('site.layouts.layout')

@section('title','hirsutism | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">hirsutism</li>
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
                            <h2>hirsutism</h2>
                            <p>Hirsutism refers to the excessive growth of dark, coarse hair in areas where hair growth is typically more prominent in males. In women, hirsutism usually occurs in a pattern similar to that of male hair growth, such as the face (chin, upper lip), chest, back, and abdomen. It is often a symptom associated with hormonal imbalances, particularly an increase in androgen hormones, such as testosterone.</p>
                        </div>
                        <p>
                            Hirsutism is commonly caused by an excessive production or increased sensitivity to androgen hormones. Conditions such as polycystic ovary syndrome (PCOS), adrenal gland disorders, certain medications, and hereditary factors can contribute to hirsutism. In some cases, the exact cause may not be identified.
                        </p>

                        <p>
                            It's important to note that the treatment approach for hirsutism should be individualized based on the underlying cause and the patient's specific needs. Consulting with a healthcare professional experienced in managing hirsutism can help determine the most appropriate treatment plan.
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--service details end-->

   @endsection
