@extends('site.layouts.layout')

@section('title', 'High cholesterol problem | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">High cholesterol problem</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!--/.container-->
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
                            <h2>High cholesterol problem</h2>
                            <p>
                                High cholesterol refers to elevated levels of cholesterol in the blood. Cholesterol is a
                                waxy, fat-like substance that is produced by the liver and is also obtained through certain
                                foods. While cholesterol is necessary for the body to function properly, having high levels
                                of certain types of cholesterol can increase the risk of various health problems,
                                particularly cardiovascular diseases.
                                <br>
                                There are two main types of cholesterol:

                            </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">

                            <li class="col">
                                <ul>
                                    <br>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">1. Low-density lipoprotein (LDL)
                                            cholesterol: </small>
                                        Often referred to as "bad" cholesterol, LDL cholesterol carries cholesterol from the
                                        liver to the cells throughout the body. If there is an excess of LDL cholesterol or
                                        if it becomes oxidized, it can build up in the walls of the arteries, forming
                                        plaques that can narrow the arteries and restrict blood flow.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">2. High-density lipoprotein
                                            (HDL) cholesterol: </small>
                                        Known as "good" cholesterol, HDL cholesterol helps remove excess cholesterol from
                                        the bloodstream and carries it back to the liver, where it is broken down and
                                        eliminated from the body. Higher levels of HDL cholesterol are generally associated
                                        with a lower risk of heart disease.
                                    </li>
                                </ul>
                            </li>


                            <li class="col">
                                <ul>
                                    <h4>Factors that contribute to high cholesterol levels include:</h4>
                                    <br>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">1. Unhealthy Diet:</small>
                                        Consuming foods that are high in saturated fats, trans fats, and dietary cholesterol
                                        can raise LDL cholesterol levels. These include fatty meats, full-fat dairy
                                        products, fried foods, and commercially baked goods.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">2. Lack of Physical
                                            Activity:</small>
                                        Regular physical activity helps increase HDL cholesterol levels and improve overall
                                        cardiovascular health. A sedentary lifestyle can contribute to higher cholesterol
                                        levels.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">3. Obesity or Excess Weight:
                                        </small>
                                        Being overweight or obese is associated with higher LDL cholesterol levels and lower
                                        HDL cholesterol levels.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">4. Genetics: </small>
                                        Some people have a genetic predisposition to high cholesterol levels, even with a
                                        healthy lifestyle. This condition is called familial hypercholesterolemia.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">5. Age and Gender: </small>
                                        Cholesterol levels tend to increase with age, and men typically have higher
                                        cholesterol levels than premenopausal women. However, after menopause, women's
                                        cholesterol levels often rise to levels similar to those of men.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">6. Medical Conditions: </small>
                                        Certain medical conditions, such as diabetes, hypothyroidism, and kidney diseases,
                                        can impact cholesterol levels.
                                    </li>
                                </ul>
                            </li>




                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
