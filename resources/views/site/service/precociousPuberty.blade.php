@extends('site.layouts.layout')

@section('title', 'Precocious puberty | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page">Precocious puberty</li>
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
                            <h2>Precocious puberty</h2>
                            <p>
                                Precocious puberty is a condition in which the onset of puberty occurs earlier than the
                                normal age range. Puberty is the process of physical and sexual maturation that leads to the
                                development of secondary sexual characteristics and the ability to reproduce.
                                In girls, precocious puberty is typically defined as the onset of puberty before the age of
                                8, while in boys, it is before the age of 9. Normal puberty usually begins between the ages
                                of 8 and 13 in girls and between 9 and 14 in boys.

                            </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">

                            <li class="col">
                                <h4>Signs and symptoms of precocious puberty may include: </h4>
                                <ul>
                                    <br>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">1. Breast development:</small>
                                        Girls may experience the development of breast buds, which are the initial stages of
                                        breast growth.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">2. Growth of pubic and underarm
                                            hair: </small>
                                        Both girls and boys may notice the growth of pubic and underarm hair.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">3. Rapid growth: </small>
                                        Children with precocious puberty may experience a growth spurt and reach adult
                                        height at an earlier age.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">4. Acne: </small>
                                        The development of acne or oily skin may occur earlier than expected.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">5. Body odor: </small>
                                        Increased sweating and body odor may develop earlier.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">6. Menstruation: </small>
                                        In girls, the first menstrual period (menarche) may occur at an earlier age.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">7. Deepening of voice: </small>
                                        Boys may experience a deepening of the voice.
                                    </li>
                                </ul>
                            </li>


                            <li class="col">
                                <p>
                                    Precocious puberty can have physical, emotional, and social implications for affected
                                    children. It is important to identify the underlying cause and manage the condition
                                    appropriately. The causes of precocious puberty can vary and may include:
                                </p>
                                <ul>
                                    <br>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">1. Idiopathic central precocious
                                            puberty:</small>
                                        This is the most common form and occurs without an identifiable cause.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">2. Central nervous system
                                            abnormalities:</small>
                                        Brain tumors, infections, or other abnormalities in the brain can lead to early
                                        activation of the hormonal signals that trigger puberty.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">3. Hormonal imbalances:</small>
                                        Certain conditions, such as congenital adrenal hyperplasia or hypothyroidism, can
                                        disrupt the normal hormonal balance and cause early puberty.
                                    </li>
                                    <li>
                                        <small class="text-black" style="font-weight: bold">4. Exposure to external
                                            hormones: </small>
                                        In rare cases, exposure to external sources of hormones, such as hormone-containing
                                        medications or creams, can trigger precocious puberty.
                                    </li>
                                </ul>
                                <p>
                                    If precocious puberty is suspected, a healthcare professional will conduct a thorough
                                    evaluation, which may include physical examination, hormone level testing, and imaging
                                    studies (such as brain MRI) to determine the underlying cause. Treatment options for
                                    precocious puberty depend on the cause and may include medication to suppress the
                                    hormones responsible for early puberty or surgery to remove tumors or other
                                    abnormalities if present.
                                </p>
                            </li>

                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
