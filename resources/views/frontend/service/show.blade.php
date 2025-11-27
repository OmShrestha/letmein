@extends("components.frontend.layouts.master")
@section('pagename', 'All Services')

@section('meta-keywords', "$bs->services_meta_keywords")
@section('meta-description', "$bs->services_meta_description")

@section('breadcrumb-title', convertUtf8($bs->service_title))
@section('breadcrumb-subtitle', convertUtf8($bs->service_subtitle))
@section('breadcrumb-link', __('Our Services'))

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
                        <span class="font-gv fs-1 fw-bold text-dark">{{ $service->scategory->name }}</span>
                    </div>
                    <h1 class="my-4 text-em"><span class="text-company fw-bold font-outfit">{{ $service->title }} </span>Rediscover Yourself</h1>
                    <p class="fs-5">At Let Me In Skin Clinic, we understand that hair loss can be a distressing experience, impacting your confidence and self-esteem. That’s why we offer advanced hair transplant solutions designed to restore not just your hair, but also your confidence.</p>
                    <ul class="fs-5">
                        <li>Permanent and natural-looking results.</li>
                        <li>Minimal downtime and quick recovery.</li>
                        <li>Increased self-confidence and improved appearance.</li>
                    </ul>
                </div>

                <div class="col-lg-6">
                    <img class="w-100" src="{{ asset('images/services/Hair-Transplant.png') }}" alt="About Banner">
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <span class="font-gv fs-1 fw-bold text-dark">Why Choose Us</span>
                    <h2 class="my-4">Why Choose Us <span class="text-company fw-bold font-outfit">for a Hair Transplant?</span></h2>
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

    <section class="section-padding bg4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <span class="font-gv fs-1 fw-bold text-dark">How it Works?</span>
                    <h2 class="my-4">Our <span class="text-company fw-bold font-outfit">Hair Transplant Procedure</span></h2>
                    <p class="fs-5">Our hair transplant procedure uses advanced techniques to ensure natural-looking, long-lasting results, restoring both your hair and confidence.</p>
                    <div class="row align-items-center mt-4">
                        <div class="d-flex col-lg-4 my-3">
                            <div class="card py-3 shadow">
                                <div class="card-body">
                                    <span class="fs-1 font-gv text-dark">Step 1</span>
                                    <h3 class="fs-3 font-outfit my-3">Consultation and Assessment</h3>
                                    <p>Our specialists will conduct a thorough assessment of your scalp and hair health to determine the best approach for your transplant.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex col-lg-4 my-3">
                            <div class="card py-3 shadow">
                                <div class="card-body">
                                    <span class="fs-1 font-gv text-dark">Step 2</span>
                                    <h3 class="fs-3 font-outfit my-3">Advanced Follicular Unit Extraction (FUE)</h3>
                                    <p>We use the Follicular Unit Extraction (FUE) technique, a minimally invasive method that ensures natural results with no visible scarring. Individual hair follicles are carefully extracted from the donor area and implanted in the thinning or balding areas.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex col-lg-4 my-3">
                            <div class="card py-3 shadow">
                                <div class="card-body">
                                    <span class="fs-1 font-gv text-dark">Step 3</span>
                                    <h3 class="fs-3 font-outfit my-3">Post-Procedure Care</h3>
                                    <p>Our team will guide you through the recovery process, providing personalized care tips to ensure the success of your transplant.</p>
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