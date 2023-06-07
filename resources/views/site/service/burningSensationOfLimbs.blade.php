@extends('site.layouts.layout')

@section('title','Burning Sensation of Limbs | Dr. M A Halim Khan')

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
                                <li class="breadcrumb-item active" aria-current="page"> Burning Sensation of Limbs</li>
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
                            <img src="img/service-dt1.jpg" alt="">
                        </div>
                        <div class="mn-title">
                            <h2>Burning Sensation of Limbs</h2>
                            <p>
                                A burning sensation in the limbs, also known as paresthesia, refers to an abnormal sensation of heat, tingling, or discomfort in the arms, legs, hands, or feet. This sensation can vary in intensity and duration and may occur spontaneously or be triggered by certain factors. Here are some possible causes of burning sensation in the limbs:
                            </p>
                        </div>
                        <ul class="service-lists row row-cols-1 row-cols-lg-2 g-3 mt-3">
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/treatment.png" alt=""></div>
                                    <h4>Nerve Damage or Compression</h4>
                                    <p>
                                        Nerve damage or compression, such as from conditions like peripheral neuropathy, carpal tunnel syndrome, or a pinched nerve, can lead to burning sensations in the limbs. These conditions can result from factors like diabetes, repetitive motion, injuries, or anatomical abnormalities.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/support.png" alt=""></div>
                                    <h4>Circulation Problems</h4>
                                    <p>
                                        Reduced blood flow to the limbs, as seen in conditions like peripheral artery disease or Raynaud's disease, can cause a burning sensation. These conditions may be accompanied by other symptoms like numbness, coldness, or color changes in the affected area.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/infection.png" alt=""></div>
                                    <h4>Inflammatory Conditions</h4>
                                    <p>
                                        Inflammatory disorders like rheumatoid arthritis, lupus, or vasculitis can cause inflammation in the joints and tissues, leading to a burning sensation in the limbs.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Medications</h4>
                                    <p>
                                        Certain medications, such as those used to treat chemotherapy-induced peripheral neuropathy or antiretroviral drugs for HIV, may have side effects that include burning sensations in the limbs.
                                    </p>
                                </div>
                            </li>
                            <li class="col">
                                <div class="inner">
                                    <div class="icon"><img src="img/icon/calendar.png" alt=""></div>
                                    <h4>Other Cause</h4>
                                    <p>
                                        Other potential causes include conditions like fibromyalgia, multiple sclerosis, hypothyroidism, certain infections (such as Lyme disease or shingles), exposure to toxins, or even anxiety and stress.
                                    </p>
                                </div>
                            </li>
                        </ul>
                        <p>
                            It's important to consult with a healthcare professional if you are experiencing persistent or concerning burning sensations in your limbs. They can evaluate your symptoms, medical history, and perform any necessary tests to determine the underlying cause and recommend appropriate treatment options.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

   @endsection
