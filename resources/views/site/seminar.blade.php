@extends('site.layouts.layout')

@section('title', 'Seminar | Dr. M A Halim Khan')

@section('content')

    <section class="portfolio-sec px-80">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-title text-center mb-50">
                        <h3 class="d-flex align-items-center justify-content-center "><span class="tb d-flex"><span
                                    data-aos="fade-left"></span><span data-aos="fade-right"></span></span> Our Portfolio</h3>
                        <h2>Seminer of Dr. M A Halim Khan</h2>
                    </div>
                </div>

            </div>

            {{-- ============================================ --}}

            <div class="row align-items-center mt-4 mb-4">

                <div class="col-md-6 mt-4">
                    <div class="video">
                        <div class="video-box">
                            <div class="fb-video">
                                <iframe
                                    src="https://www.facebook.com/plugins/video.php?href=https%3A%2F%2Fwww.facebook.com%2FCordcellBangladesh%2Fvideos%2F4524219157703377&width=600&show_text=false&height=338&appId"
                                    width="600" height="338" style="border:none;overflow:hidden" scrolling="no"
                                    frameborder="0" allowfullscreen="true"
                                    allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                                    allowFullScreen="true"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="sec-title appt-title">
                        <h3>Dr. M A Halim Khan</h3>
                        <h2>
                            world Daibetic day awareness session
                            Speaker Dr M A Halim Kan
                            assistant professor
                            Shaheed sharwardi medical college and hospital
                        </h2>
                        {{-- <a href="doctor-appointment.html" class="btn">See More</a> --}}
                    </div>
                </div>
            </div>

        </div>
    </section>


@endsection
