@extends("components.frontend.layouts.master")

@section('css')
    
    <style>
        section.about-section ul {
            margin-top: 15px;
        } section.about-section ul li {
            list-style-type: disc;
            margin-left: 25px;
        }
    </style>

@endsection

@section('content')
    
    <section class="about-section fix space-top section-padding bg2">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-center mb-5">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <img width="75px" class="img-scaling" src="{{ asset('images/icons/hair-transplant.png') }}" alt="Hair Transplant - Icon" />
                        <span class="font-gv fs-1 fw-bold text-dark">Hair Removal Treatment</span>
                    </div>
                    <h1 class="my-4 text-em"><span class="text-company fw-bold font-outfit">Smooth, Silky Skin</span> Made Simple</h1>
                    <p class="fs-5 fw-bold mb-3">Are you tired of constant shaving, painful waxing, or messy hair removal creams?</p>
                    <p class="fs-5">At Let Me In, we offer advanced hair reduction treatments that provide long-lasting results, saving you time and effort while leaving your skin smooth and hair-free. Here’s an overview of the treatments we offer and why Let me in is your best choice for hair reduction.</p>
                </div>

                <div class="col-lg-6">
                    <img class="w-100" src="https://letmein.com.np/wp-content/uploads/2024/09/laser-epilation-hair-removal-therapy-scaled-1-1024x683.avif" alt="About Banner">
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        <span class="font-gv fs-1 fw-bold text-dark">Treatment Options</span>
                        <h2 class="my-4">Achieve <span class="text-company fw-bold font-outfit">Smooth, Hair-Free Skin</span></h2>
                        <p class="fs-5">Let Me In offers advanced, painless hair removal treatments tailored to your needs, ensuring smooth, hair-free skin with lasting results.</p>
                    </div>

                    <div class="row mt-4">
                        <div class="d-flex col-lg-6 my-3">
                            <div class="card py-3 shadow">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-lg-4 mb-lg-0 mb-3">
                                            <img class="img-fluid" src="https://img.freepik.com/free-photo/female-doctor-doing-laser-epilation-skin-arms_114579-4307.jpg" alt="Expertise You Can Trust - Icon">
                                        </div>

                                        <div class="col-lg-8">
                                            <h3 class="fs-3 font-outfit mb-3">Diode hair reduction</h3>
                                            <p>This technique employs a diode laser, which emits a concentrated beam of light specifically designed to target hair follicles without damaging the surrounding skin. The light energy is absorbed by the pigment in the hair follicles, converting to heat and effectively destroying them to inhibit future hair growth.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex col-lg-6 my-3">
                            <div class="card py-3 shadow">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-lg-4 mb-lg-0 mb-3">
                                            <img class="img-fluid" src="https://img.freepik.com/free-photo/female-doctor-doing-laser-epilation-skin-arms_114579-4307.jpg" alt="Expertise You Can Trust - Icon">
                                        </div>

                                        <div class="col-lg-8">
                                            <h3 class="fs-3 font-outfit mb-3">Clarity hair reduction</h3>
                                            <p>This technique utilizes dual wavelengths (755 nm Alexandrite and 1064 nm Nd) to target hair follicles with precision. The laser emits light energy absorbed by the pigment in the hair follicles, converting to heat and effectively destroying them to inhibit future hair growth without damaging the surrounding skin.</p>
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

    <section class="section-padding bg4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <span class="font-gv fs-1 fw-bold text-dark">Why Choose Us</span>
                    <h2 class="my-4">Why Choose Us <span class="text-company fw-bold font-outfit">for a Hair Removal Treatment?</span></h2>
                    <p class="fs-5">From initial consultation to post-treatment care, we prioritize your comfort and safety. Our modern facilities are designed to provide a relaxing and stress-free experience.</p>
                    <div class="row mt-4">
                        <div class="d-flex col-lg-4 my-3">
                            <div class="card py-3 shadow">
                                <div class="card-body">
                                    <img class="img-scaling" width="120px" src="{{ asset('images/icons/expertise.png') }}" alt="Expertise You Can Trust - Icon">
                                    <h3 class="fs-3 font-outfit my-3">Expertise You Can Trust</h3>
                                    <p>Our hair transplant procedures are led by experienced dermatologists who specialize in advanced hair restoration techniques. With years of training and hands-on experience, our team ensures precision, safety, and natural-looking results.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex col-lg-4 my-3">
                            <div class="card py-3 shadow">
                                <div class="card-body">
                                    <img class="img-scaling" width="120px" src="{{ asset('images/icons/technology.png') }}" alt="State-of-the-Art Technology - Icon">
                                    <h3 class="fs-3 font-outfit my-3">State-of-the-Art Technology</h3>
                                    <p>We use the latest Korean technologies and equipment for hair transplantation, ensuring minimally invasive procedures, faster recovery, and optimal results.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex col-lg-4 my-3">
                            <div class="card py-3 shadow">
                                <div class="card-body">
                                    <img class="img-scaling" width="120px" src="{{ asset('images/icons/custom-treatment.png') }}" alt="Customized Treatment Plans - Icon">
                                    <h3 class="fs-3 font-outfit my-3">Customized Treatment Plans</h3>
                                    <p>We believe in personalized care. During your consultation, our specialists will evaluate your hair loss pattern, scalp condition, and goals to design a treatment plan tailored to your needs.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-lg-0 mb-5">
                    <span class="font-gv fs-1 fw-bold text-dark">Get Started</span>
                    <h2 class="my-4">Start Your <span class="text-company fw-bold font-outfit">Skin Care Journey Today</span></h2>
                    <p class="fs-5 mb-3">Regain your confidence with our world-class solutions and experience the transformative power of advanced Korean aesthetics. <strong>Contact Us Today to schedule your consultation and take the first step toward a fuller, healthier lifestyle.</strong></p>
                    <div class="cta">
                        <a href="javascript:;" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold white blackbg rounded100">
                            Book an Appointment <i class="fa fa-arrow-right"></i>
                        </a>
                        <span class="mx-3">or</span>
                        <a class="text-company fs-5" href="javascript:;"><i class="fa fa-phone me-2"></i>Call Us</a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <img class="img-fluid" src="{{ asset('images/gallery/1.jpg') }}" alt="">
                </div>
            </div>
        </div>
    </section>

@endsection