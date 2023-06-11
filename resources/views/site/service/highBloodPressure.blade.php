@extends('site.layouts.layout')

@section('title','উচ্চ রক্ত চাপ/ High blood pressure| Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">উচ্চ রক্ত চাপ/ High blood pressure</li>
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
                            <h2>উচ্চ রক্ত চাপ/ High blood pressure</h2>
                            <p>High	blood	pressure,	also	known	as	hypertension,	is	a
                                medical	condition	characterized	by	elevated	blood	pressure	levels	consistently
                                exceeding	the	normal	range.	Blood	pressure	is	the	force	exerted	by	the	blood
                                against	the	walls	of	the	arteries	as	the	heart	pumps	it	throughout	the	body.	It	is
                                measured	using	two	numbers:	systolic	pressure	over	diastolic	pressure.
                                Here	are	some	key	points	regarding	high	blood	pressure:
                            </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">
                            <li class="col">
                                    <h4>Blood	Pressure	Numbers:</h4>
                                    <p>	Blood	pressure	readings	are expressed	as	two
                                        numbers,	such	as	120/80	mmHg.	The	top	number	(systolic	pressure)
                                        represents	the	pressure	when	the	heart	contracts	and	pumps	blood,	while
                                        the	bottom	number	(diastolic	pressure)	represents	the	pressure	when	the
                                        heart	is	at	rest	between	beats.	Normal	blood	pressure	is	generally	considered
                                        to	be	around	or	below	120/80	mmHg.
                                    </p>
                            </li>
                            <li class="col">
                                    <h4>Hypertension	Categories:</h4>
                                    <p>	Hypertension	is	categorized	into	different	stages
                                        based	on	the	blood	pressure	readings.	The	American	Heart	Association
                                        defines	the	following	categories:
                                    </p>
                                    <ul>
                                        <li>
                                            <p>
                                                <h5>1. Elevated </h5>
                                                Systolic	pressure	between	120-129	mmHg	and	diastolic
                                                pressure	below	80	mmHg.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <h5>2. Stage	1	hypertension </h5>
                                                Systolic	pressure	between	130-139	mmHg	or
                                                diastolic	pressure	between	80-89	mmHg.
                                            </p>
                                        </li>
                                        <li>
                                            <p>
                                                <h5>3. Stage	2	hypertension</h5>
                                                Systolic	pressure	of	140	mmHg	or	higher	or
                                                diastolic	pressure	of	90	mmHg	or	higher.
                                            </p>
                                        </li>
                                    </ul>
                            </li>
                            <li class="col">
                                <h4>Causes	and	Risk	Factors: </h4>
                                <p>	High	blood	pressure	can	have	various	causes	and
                                    risk	factors,	including:
                                </p>
                                <ul>
                                    <li>
                                        <p>
                                            <h5>1. Lifestyle	factors </h5>
                                            Poor	diet,	excessive	salt	intake,	lack	of	physical
                                            activity,	obesity,	excessive	alcohol	consumption,	and	tobacco	use.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <h5>2. Age </h5>
                                            The	risk	of	developing	high	blood	pressure	increases	with	age.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <h5>3. Family	history</h5>
                                            Having	a	family	history	of	high	blood	pressure	can
                                            increase	the	risk.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <h5>4. Chronic	conditions</h5>
                                            Certain	medical	conditions	like	diabetes,	kidney
                                            disease,	and	sleep	apnea	can	contribute	to	hypertension.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <h5>5. Stress</h5>
                                            Chronic	stress	can	impact	blood	pressure	levels.
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            <h5>6. Genetics</h5>
                                            Some	individuals	may	have	a	genetic	predisposition	to	hypertension.
                                        </p>
                                    </li>
                                </ul>
                        </li>
                        </ul>
                        <h4>Treatment	and	Management:</h4>
                        <p>Lifestyle	modifications	are	often
                            recommended	as	the	first line	of	treatment	for	hypertension.	These	may
                            include	adopting	a	balanced	diet	(such	as	the	DASH	diet),	reducing	sodium
                            intake,	engaging	in	regular	physical	activity,	maintaining	a	healthy	weight,
                            managing	stress,	limiting	alcohol	consumption,	and	quitting	smoking.	In
                            some	cases,	medication	may	be	prescribed	to	control	blood	pressure,
                            depending	on	the	severity	and	underlying	health	conditions.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
   @endsection
