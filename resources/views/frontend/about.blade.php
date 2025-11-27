@extends("components.frontend.layouts.master")

@section('content')

    <img class="w-100" src="{{ asset('images/bg/about.jpg') }}" alt="About Banner">
    <section class="about-section fix space-top section-padding bg-light">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-center mb-5">
                <div class="col-lg-12 text-center">
                    <span class="font-gv fs-1 fw-bold text-dark">Welcome to Let Me In Skin Clinic</span>
                    <h1 class="my-4">Nepal's <span class="text-company fw-bold font-outfit">Premier Destinations</span> for <span class="text-company fw-bold font-outfit">Advanced Skincare</span></h1>
                    <p class="fs-5">At <span class="fw-bold">Let Me In Skin Clinic,</span> we are dedicated to providing the most advanced skincare and hair restoration solutions in Nepal. As a premier destination for skin health and beauty, our clinic is built on a foundation of expertise, trust, and results-driven care.</p>
                </div>
            </div>

            <div class="row g-4 justify-content-between align-items-center mb-5">
                <div class="col-lg-6">
                    <img class="w-100" src="{{ asset('images/gallery/5.jpg') }}" alt="img" class="about-img" />
                </div>
                
                <div class="col-lg-6">
                    <img class="w-100" src="{{ asset('images/gallery/3.jpg') }}" alt="img" class="about-img" />
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="care-counter-wrap bg-company">
                        <div class="row g-4 justify-content-between align-items-center">
                            <div class="col-lg-5">
                                <div class="care-counter-text">
                                    <h3 class="fs-2 text-light fw_700 mb-4">Delivering Authentic Care with Advanced Technology</h3>
                                    <p class="text-light">Our commitment to excellence is reflected in our use of state-of-the-art equipment and high-quality consumables, all directly imported from Korea, ensuring that our clients receive only the most authentic and effective treatments.</p>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="care-counter">
                                    <div class="counter-items box-style first-box wow fadeIn" data-wow-delay="0.4s">
                                        <div class="content">
                                            <h2 class="text-white"><span class="count">7</span>+</h2>
                                            <p class="white">Years</p>
                                        </div>
                                    </div>

                                    <div class="counter-items box-style first-box wow fadeIn" data-wow-delay="0.5s">
                                        <div class="content">
                                            <h2 class="text-white"><span class="count">2</span></h2>
                                            <p class="white">Branches</p>
                                        </div>
                                    </div>

                                    <div class="counter-items box-style first-box wow fadeIn" data-wow-delay="0.6s">
                                        <div class="content">
                                            <h2 class="text-white"><span class="count">50</span>k+</h2>
                                            <p class="white">Clients</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg2">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-center">
                <div class="col-lg-12 text-center">
                    <span class="font-gv fs-1 fw-bold text-dark">Our Mission and Vision</span>
                    <h2 class="black my-4">Rooted <span class="text-company fw-bold font-outfit">in Excellence</span>, Driven <span class="text-company fw-bold font-outfit">by Innovation</span></h2>
                    <p class="fs-5">Founded in 2017 by visionary Ma Dong Soo, with a mission to bring world-class Korean aesthetic dermatology treatments to Nepal, Let Me In Skin Clinic stands as one of Nepal’s premier destinations for advanced skincare.</p>
                    <div class="row mt-5 justify-content-center">
                        <div class="d-flex col-lg-5">
                            <div class="card shadow rounded bg-transparent py-4">
                                <div class="card-body">
                                    <h3 class="fs-2 font-gv mb-3">Our Mission</h3>
                                    <p class="fs-5">To empower every client with confidence through customized skin and hair treatments that enhance natural beauty and well-being.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex col-lg-5">
                            <div class="card shadow rounded bg-transparent py-4">
                                <div class="card-body">
                                    <h3 class="fs-2 font-gv mb-3">Our Vision</h3>
                                    <p class="fs-5">To be the most trusted and sought-after skincare and aesthetic clinic in Nepal, known for innovation, professionalism, and exceptional client care.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="team-section3 fix section-padding bg-light">
        <div class="container">
            <div class="section-title text-center mb-60">
                <span class="font-gv fs-1 fw-bold text-dark">Professionals Onboard</span>
                <h2 class="black my-4">Meet <span class="fw-bold text-company font-outfit">Our Doctors</span></h2>
                <p class="fs-5">At Let Me In, we pride ourselves on offering an extensive range of <span class="fw-bold">cutting-edge skin treatments</span>, supported by a <span class="fw-bold">team of highly skilled doctors, experienced nursing staff, and expert beauticians.<span class="fw-bold"></p>
            </div>

            <div class="team-wrapper3">
                <div class="row justify-content-between">
                    <div class="col-lg-3 col-md-6 text-center">
                        <div class="card shadow h-100">
                            <div class="card-body">
                                <img class="w-100 mb-4" src="{{ asset('images/doctors/bandana.png') }}" alt="Dr. Bandana Jha - Photo" />
                                <div class="team-content align-items-end">
                                    <h3>Dr. Bandana Jha</h3>
                                    <p class="small fw-bold">MBBS, MD, Dermatologist</p><hr>
                                    <p class="mt-3">With years of experience in dermatology, Dr. Bandana Jha is dedicated to providing personalized skin and hair care treatments. She specializes in advanced skincare procedures and is passionate about helping clients achieve healthy, radiant skin.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 text-center">
                        <div class="card shadow h-100">
                            <div class="card-body">
                                <img class="w-100 mb-4" src="{{ asset('images/doctors/roshina.png') }}" alt="Dr. Roshina Paudel - Photo" />
                                <div class="team-content align-items-end">
                                    <h3>Dr. Roshina Paudel</h3>
                                    <p class="small fw-bold">MBBS, MD, Dermatologist</p><hr>
                                    <p class="mt-3">Dr. Roshina Paudel is a highly skilled dermatologist known for her expertise in treating complex skin conditions. Her patient-centered approach and proficiency in modern dermatological treatments ensure optimal outcomes for all her clients.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 text-center">
                        <div class="card shadow h-100">
                            <div class="card-body">
                                <img class="w-100 mb-4" src="{{ asset('images/doctors/kiran.png') }}" alt="Dr. Kiran Sanjel - Photo" />
                                <div class="team-content align-items-end">
                                    <h3>Dr. Kiran Sanjel</h3>
                                    <p class="small fw-bold">MBBS, MD, Dermatologist</p><hr>
                                    <p class="mt-3">Dr. Kiran Sanjel is committed to delivering high-quality dermatological care with a focus on innovation and precision. She has extensive experience in acne, scar, and anti-aging treatments, making her a trusted name in skin health.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 text-center">
                        <div class="card shadow h-100">
                            <div class="card-body">
                                <img class="w-100 mb-4" src="{{ asset('images/doctors/rosy.png') }}" alt="Dr. Rosy Sharma - Photo" />
                                <div class="team-content align-items-end">
                                    <h3>Dr. Rosy Sharma</h3>
                                    <p class="small fw-bold">MBBS, MD, Gynaecologist & Obstetrician</p><hr>
                                    <p class="mt-3">As an experienced gynaecologist and obstetrician, Dr. Rosy Sharma plays a crucial role in women’s health. Her compassionate approach and vast knowledge in her field ensure a safe and comfortable experience for her patients.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection