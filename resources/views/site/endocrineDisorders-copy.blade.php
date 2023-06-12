@extends('site.layouts.layout')

@section('title','Endocrine Disorders| Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">Endocrine Disorders</li>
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
                <div class="col-md-5 col-lg-4">
                    <div class="left-sidebar-srv">
                        <ul class="nv">
                            <li><a href="#Diabetes">Diabetes <i class="fa-solid fa-angles-right"></i></a></li>
                            <li><a href="#Hypothyroidism">Hypothyroidism <i class="fa-solid fa-angles-right"></i></a></li>
                            <li><a href="#">Diabetes & Pregnancy <i class="fa-solid fa-angles-right"></i></a></li>
                            <li><a href="#">Polycystic ovary syndrome <i class="fa-solid fa-angles-right"></i></a></li>
                            <li><a href="#">Hirsutism <i class="fa-solid fa-angles-right"></i></a></li>
                            <li><a href="#">Postmenopausal Syndrome <i class="fa-solid fa-angles-right"></i></a></li>
                        </ul>
                    </div>
                </div>
                {{--  --}}
                <div class="col-md-7 col-lg-8" id="Diabetes">
                    <div class="right-details-srv" id="Diabetes">
                        <div class="mn-title">
                            <h2>Diabetes</h2>
                            <p>Diabetes is a chronic medical condition characterized by high
                                levels of blood glucose, commonly known as blood sugar. It occurs when
                                the body either does not produce enough insulin or does not effectively use
                                the insulin it produces. Insulin is a hormone produced by the pancreas that
                                helps regulate blood sugar levels and allows cells to absorb and use
                                glucose as an energy source.
                                There are three main types of diabetes: <br>
                                • Type 1 diabetes: <br>
                                • Type 2 diabetes: <br>
                                • Gestational diabetes <br>
                                • Specific types of diabetes due to other causes e.g monogenic
                                diabetes syndrome (such as neonatal diabetes and maturity-onset
                                diabetes of the young), diseases of the exocrine pancreas (such as
                                cystic fibrosis and pancreatitis), drug or chemical-include diabetes.
                                Common symptoms of diabetes include increased thirst, frequent urination,
                                unexplained weight loss, increased hunger, fatigue, blurred vision, slowhealing wounds, and recurring infections. However, some individuals with
                                type 2 diabetes may not experience noticeable symptoms initially.
                            </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">
                            <li class="col">
                                    <h4>Diabetic	Neuropathy:</h4>
                                    <p>	People	with	diabetes	may	develop	peripheral
                                        neuropathy,	including	a	burning	sensation	in	the	hands	and	feet.	High
                                        blood	sugar	levels	and	poor	blood	sugar	control	can	damage	the	nerves
                                        over	time,	leading	to	symptoms	like	burning,	tingling,	and	numbness.
                                    </p>
                            </li>
                        </ul>
                    </div>
                </div>
                {{--  --}}
                <div class="col-md-7 col-lg-8" id="Hypothyroidism">
                    <div class="right-details-srv" id="Hypothyroidism">
                        <div class="mn-title">
                            <h2>Hypothyroidism</h2>
                            <p>Hypothyroidism refers to an underactive thyroid gland,
                                which means the thyroid does not produce enough thyroid hormones to
                                meet the body's needs. The thyroid gland plays a crucial role in regulating
                                metabolism and various bodily functions. When hypothyroidism occurs
                                during pregnancy, it can have significant effects on both the mother and
                                the developing baby.
                                During pregnancy, hormonal changes can impact thyroid function. The
                                thyroid hormone is essential for the baby's brain development, particularly
                                during the first trimester. Therefore, it is crucial to maintain adequate
                                thyroid hormone levels throughout pregnancy.
                                It is important for pregnant women with hypothyroidism to work closely
                                with their healthcare providers to ensure proper monitoring and
                                management of their thyroid function. By maintaining adequate thyroid
                                hormone levels, the risks associated with hypothyroidism during pregnancy
                                can be minimized, promoting a healthy pregnancy and optimal
                                development for the baby.
                            </p>
                        </div>
                        {{-- <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">
                            <li class="col">
                                    <h4>Diabetic	Neuropathy:</h4>
                                    <p>	People	with	diabetes	may	develop	peripheral
                                        neuropathy,	including	a	burning	sensation	in	the	hands	and	feet.	High
                                        blood	sugar	levels	and	poor	blood	sugar	control	can	damage	the	nerves
                                        over	time,	leading	to	symptoms	like	burning,	tingling,	and	numbness.
                                    </p>
                            </li>
                        </ul> --}}
                    </div>
                </div>
            </div>
        <div>
    </section>
   @endsection
