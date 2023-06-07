@extends('site.layouts.layout')

@section('title','Hypothyroidism & Pregnancy | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">Hypothyroidism & Pregnancy</li>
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
                            <img src="{{ asset('img/ser/hypothyroidism-in-pregnancy.jpg') }}" alt="">
                        </div>
                        <div class="mn-title">
                            <h2>Hypothyroidism & Pregnancy</h2>
                            <p>Hypothyroidism refers to an underactive thyroid gland, which means the thyroid does not produce enough thyroid hormones to meet the body's needs. The thyroid gland plays a crucial role in regulating metabolism and various bodily functions. When hypothyroidism occurs during pregnancy, it can have significant effects on both the mother and the developing baby.
                                During pregnancy, hormonal changes can impact thyroid function. The thyroid hormone is essential for the baby's brain development, particularly during the first trimester. Therefore, it is crucial to maintain adequate thyroid hormone levels throughout pregnancy.
                                </p>
                        </div>
                        <p>It is important for pregnant women with hypothyroidism to work closely with their healthcare providers to ensure proper monitoring and management of their thyroid function. By maintaining adequate thyroid hormone levels, the risks associated with hypothyroidism during pregnancy can be minimized, promoting a healthy pregnancy and optimal development for the baby.</p>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--service details end-->

   @endsection
