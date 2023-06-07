@extends('site.layouts.layout')

@section('title','Diabetes & Pregnancy | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">Diabetes & Pregnancy</li>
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
                            <img src="{{ asset('img/ser/Diabetes & Pregnancy-pic.png') }}" alt="">
                        </div>
                        <div class="mn-title">
                            <h2>Diabetes & Pregnancy</h2>
                            <p>Diabetes and pregnancy is a topic that relates to the management of diabetes in women who are pregnant or planning to become pregnant. It involves understanding the effects of diabetes on pregnancy, the potential risks involved, and the strategies for effectively managing diabetes during this crucial period. <br> Here are some important points regarding diabetes and pregnancy: <br></p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/treatment.png" alt=""></div>
                                    <h4>Pre-existing diabetes</h4>
                                    <p>Women who have been diagnosed with diabetes before pregnancy, whether it's type 1 or type 2 diabetes, are considered to have pre-existing diabetes. It's important for women with pre-existing diabetes to carefully plan their pregnancy and work closely with their healthcare team to ensure optimal blood sugar control before and during pregnancy.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/support.png" alt=""></div>
                                    <h4>Gestational diabetes</h4>
                                    <p>Gestational diabetes mellitus (GDM) is a type of diabetes that develops during pregnancy. It usually occurs around the 24th to 28th week of gestation and is typically temporary. Women who develop gestational diabetes are at a higher risk of developing type 2 diabetes later in life. Proper management of blood sugar levels during pregnancy is crucial for the health of both the mother and the baby.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/infection.png" alt=""></div>
                                    <h4>Potential risks</h4>
                                    <p>Poorly controlled diabetes during pregnancy can increase the risk of complications for both the mother and the baby. These complications may include preeclampsia, preterm birth, macrosomia (large birth weight), birth defects, stillbirth, and neonatal hypoglycemia.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Preconception care</h4>
                                    <p>For women with pre-existing diabetes who are planning to become pregnant, it is important to seek preconception care. This involves working with healthcare professionals to optimize blood sugar control, adjust medications if necessary, and address any other health concerns that may impact pregnancy.</p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Blood sugar management</h4>
                                    <p>Managing blood sugar levels is crucial during pregnancy. It involves monitoring blood glucose regularly, following a healthy and balanced meal plan, engaging in regular physical activity, taking prescribed medications (such as insulin or oral medications) as directed, and working closely with healthcare professionals to adjust treatment as needed.</p>
                                </div>
                            </li>
                        </ul>
                        <p>Overall, managing diabetes during pregnancy requires a comprehensive approach that includes proper planning, close monitoring, and ongoing collaboration with healthcare professionals. By maintaining optimal blood sugar control, women with diabetes can have successful pregnancies and reduce the risks associated with diabetes for both themselves and their babies.</p>

                    </div>
                </div>
            </div>
        </div>
    </section>

   @endsection
