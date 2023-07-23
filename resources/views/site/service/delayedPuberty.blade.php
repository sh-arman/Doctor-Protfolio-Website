@extends('site.layouts.layout')

@section('title', 'Delayed puberty | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">Delayed puberty</li>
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
                            <h2>Delayed puberty</h2>
                            <p>
                                Delayed puberty, also known as delayed sexual maturation, is a condition in which the onset
                                of puberty is significantly later than the normal age range. Puberty is the process of
                                physical and sexual maturation that leads to the development of secondary sexual
                                characteristics and the ability to reproduce.
                                In girls, delayed puberty is typically defined as the absence of breast development by the
                                age of 13, while in boys, it is the absence of testicular enlargement by the age of 14.
                                However, the timing of puberty can vary widely among individuals, and a slight delay does
                                not necessarily indicate a medical problem.

                            </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">

                            <li class="col">
                                <h4>Some common signs and symptoms of delayed puberty may include: </h4>
                                <ul>
                                    <br>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">1.</small> Lack of breast
                                        development in
                                        girls by age 13.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">2.</small> Lack of testicular
                                        enlargement or growth of facial and pubic hair in boys by age 14.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">3.</small> Slower growth and
                                        shorter
                                        stature compared to peers.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">4.</small> Delayed growth spurt
                                        and
                                        skeletal maturation.
                                    </li>
                                </ul>
                            </li>


                            <li class="col">
                                <h4>Causes of delayed puberty: </h4>
                                <ul>
                                    <br>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">1. Constitutional delay:
                                        </small>
                                        In some cases, delayed puberty is simply a variation of normal growth patterns and
                                        is referred to as constitutional delay. These individuals tend to have a family
                                        history of delayed puberty and typically catch up with their peers in their late
                                        teens.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">2. Chronic illness: </small>
                                        Certain chronic conditions, such as cystic fibrosis, inflammatory bowel disease, or
                                        kidney disease, can delay puberty due to the impact on overall health and hormone
                                        levels.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">3. Hormonal disorders: </small>
                                        Conditions affecting the hypothalamus, pituitary gland, or other endocrine glands
                                        can disrupt the production and release of hormones necessary for puberty. Examples
                                        include hypothalamic-pituitary dysfunction, hypothyroidism, or certain genetic
                                        disorders.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">4. Malnutrition or eating
                                            disorders: </small>
                                        Inadequate nutrition or significant weight loss due to conditions like anorexia
                                        nervosa or severe malnutrition can delay puberty.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">5. Genetic disorders: </small>
                                        Certain genetic conditions, such as Turner syndrome or Klinefelter syndrome, can be
                                        associated with delayed puberty.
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
