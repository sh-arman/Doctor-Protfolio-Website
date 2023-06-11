@extends('site.layouts.layout')

@section('title','Diabetes | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">Deiabetes</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div><!--/.container-->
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
                            <h2>Diabetes</h2>
                            <p>Diabetes is a chronic medical condition characterized by high
                                blood sugar levels. It occurs when the body is unable to properly regulate
                                the levels of glucose (sugar) in the bloodstream. Glucose is the main source
                                of energy for the body, and its levels are primarily controlled by a hormone
                                called insulin, which is produced by the pancreas.
                            </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">
                            <li class="col">
                                    <h4>Type 1 diabetes</h4>
                                    <p>
                                        <ul>
                                            <li>
                                                1. Autoimmune Factors: The immune system mistakenly attacks and
                                                destroys the insulin-producing beta cells in the pancreas.
                                            </li>
                                            <li>
                                                2. Genetic Predisposition: Certain genes are associated with an
                                                increased risk of developing type 1 diabetes.
                                            </li>
                                            <li>
                                                3. Environmental Triggers: Viral infections, such as enteroviruses, may
                                                trigger the autoimmune response in individuals with a genetic
                                                predisposition.
                                            </li>

                                        </ul>
                                    </p>
                            </li>
                            <li class="col">
                                    <h4>Type 2 diabetes</h4>
                                    <p>
                                        <ul>
                                            <li>
                                                1. Insulin Resistance: The body's cells become resistant to the effects of
                                                insulin, resulting in elevated blood sugar levels.
                                            </li>
                                            <li>
                                                2. Pancreatic Dysfunction: The pancreas may not produce enough
                                                insulin to overcome insulin resistance.
                                            </li>
                                            <li>
                                                3. Genetic Factors: There is a genetic component to type 2 diabetes, and
                                                having a family history increases the risk.
                                            </li>
                                            <li>
                                                4. Lifestyle Factors: Obesity, physical inactivity, and unhealthy eating
                                                habits contribute to the development of type 2 diabetes.
                                            </li>

                                        </ul>
                                    </p>
                            </li>
                            <li class="col">
                                    <h4>Gestational diabetes</h4>
                                    <p>
                                        <ul>
                                            <li>
                                                1. Hormonal Changes: During pregnancy, the placenta produces
                                                hormones that can interfere with insulin action, leading to insulin
                                                resistance.
                                            </li>
                                            <li>
                                                2. Genetic and Lifestyle Factors: Similar to type 2 diabetes, genetic
                                                susceptibility and pre-pregnancy overweight or obesity increase the
                                                risk of gestational diabetes.
                                            </li>

                                        </ul>
                                    </p>
                            </li>
                        </ul>
                        <h3 class="mt-5">Common symptoms of diabetes</h3>
                        <p>
                            The symptoms of diabetes can vary depending on the type of diabetes and the
                            individual. Here are some common symptoms associated with diabetes:
                        </p>
                        <ul class="d-flex d-sm-flex flex-wrap list-items-serv mt-1 align-items-center">
                            <li>Frequent Urination (Polyuria): Excessive urination occurs as the body tries to
                                eliminate excess sugar through urine.
                            </li>
                            <li>Excessive Thirst (Polydipsia): Increased urination can lead to dehydration,
                                causing persistent thirst.
                            </li>
                            <li>Unexplained Weight Loss: Despite increased appetite and food consumption,
                                weight loss may occur due to the body's inability to properly utilize glucose
                                for energy.
                            </li>
                            <li>Fatigue: Feeling tired and lacking energy is a common symptom of diabetes,
                                as cells may not be receiving sufficient glucose for energy production.
                            </li>
                            <li>Blurred Vision: High blood sugar levels can affect the lens of the eye, leading
                                to blurry or distorted vision.
                            </li>
                            <li>Slow Healing of Wounds: Diabetes can impair the body's ability to heal
                                wounds, making cuts, sores, or infections heal more slowly.
                            </li>
                            <li>Recurrent Infections: High blood sugar levels can weaken the immune
                                system, making individuals with diabetes more prone to infections, such as
                                urinary tract infections, skin infections, and yeast infections.
                            </li>
                            <li>Tingling or Numbness: Prolonged high blood sugar levels can cause nerve
                                damage, resulting in tingling or numbness in the hands and feet (peripheral
                                neuropathy).
                            </li>
                            <li>Increased Hunger (Polyphagia): Some people with diabetes may experience
                                increased appetite, as the body's cells are not receiving sufficient glucose for
                                energy.
                            </li>
                        </ul>
                        <p>
                            It's important to note that the symptoms of type 1 diabetes usually develop quickly and may
                            be more severe, while type 2 diabetes symptoms can develop gradually and may be milder.
                            Additionally, some individuals with type 2 diabetes may not experience any symptoms
                            initially, and the condition may be diagnosed during routine medical check-ups or blood
                            tests. If you are experiencing any of these symptoms or have concerns about diabetes, it is
                            important to consult a healthcare professional for an accurate diagnosis and appropriate
                            management.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
   @endsection
