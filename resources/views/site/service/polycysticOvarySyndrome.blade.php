@extends('site.layouts.layout')

@section('title','Polycystic ovary syndrome | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">Polycystic ovary syndrome</li>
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
                            <img src="{{ asset('img/ser/Polycystic ovary syndrome-pic.jpg') }}" alt="">
                        </div>
                        <div class="mn-title">
                            <h2>Polycystic ovary syndrome</h2>
                            <p>Polycystic ovary syndrome (PCOS) is a common hormonal disorder that affects women of reproductive age. It is characterized by a combination of symptoms related to hormonal imbalances, ovarian dysfunction, and metabolic abnormalities.
                                Here are some key features and aspects of polycystic ovary syndrome:
                                </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/treatment.png" alt=""></div>
                                    <h4>Hormonal Imbalance</h4>
                                    <p>Women with PCOS often have higher levels of androgens (male hormones) than normal. This hormonal imbalance can disrupt the normal menstrual cycle and lead to irregular or absent periods.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/support.png" alt=""></div>
                                    <h4>Ovarian Dysfunction</h4>
                                    <p>PCOS is characterized by the presence of multiple small cysts on the ovaries. These cysts are actually immature follicles that have not matured enough to release an egg during ovulation.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/infection.png" alt=""></div>
                                    <h4>Symptoms</h4>
                                    <p>The symptoms of PCOS can vary from woman to woman and may include irregular or absent menstrual periods, excessive hair growth (hirsutism), acne, weight gain, insulin resistance, and difficulty in getting pregnant (infertility).</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Insulin Resistance</h4>
                                    <p>Insulin resistance is a common feature of PCOS. It occurs when the body's cells do not respond effectively to insulin, leading to high levels of insulin in the blood. Insulin resistance can contribute to weight gain and difficulties in maintaining normal blood sugar levels.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Metabolic Abnormalities</h4>
                                    <p>
                                        PCOS is associated with an increased risk of metabolic conditions such as type 2 diabetes, high blood pressure, high cholesterol levels, and obesity. Women with PCOS may also have a higher risk of developing cardiovascular diseases later in life.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Metabolic Abnormalities</h4>
                                    <p>
                                        PCOS is associated with an increased risk of metabolic conditions such as type 2 diabetes, high blood pressure, high cholesterol levels, and obesity. Women with PCOS may also have a higher risk of developing cardiovascular diseases later in life.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Diagnosis</h4>
                                    <p>
                                        PCOS is diagnosed based on the presence of specific criteria, including irregular menstrual cycles, clinical signs of hyperandrogenism (excessive hair growth, acne, etc.), and ultrasound findings of polycystic ovaries. Other conditions with similar symptoms and features must be ruled out through comprehensive evaluation.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Management</h4>
                                    <p>The management of PCOS focuses on addressing individual symptoms and reducing the risk of long-term complications. It may involve lifestyle modifications such as regular exercise, a balanced diet, and weight management. Medications may be prescribed to regulate menstrual cycles, control androgen levels, and improve insulin sensitivity. For women trying to conceive, fertility treatments may be recommended.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Long-term Health</h4>
                                    <p>
                                        Women with PCOS should be aware of the potential long-term health risks associated with the condition. Regular health screenings, including blood sugar monitoring, lipid profile, and blood pressure checks, are important to detect and manage any metabolic abnormalities or cardiovascular risks.
                                    </p>
                                </div>
                            </li>
                        </ul>
                        <p>
                            PCOS is a complex condition that requires individualized care and management. Consulting with a healthcare professional experienced in treating PCOS is crucial for accurate diagnosis, symptom management, and optimizing overall health and fertility outcomes.
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--service details end-->

   @endsection
