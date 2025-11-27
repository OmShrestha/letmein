@extends('components.frontend.layouts.master')

@section('pagename', 'All Services')

@section('meta-keywords', "$bs->services_meta_keywords")
@section('meta-description', "$bs->services_meta_description")

@section('breadcrumb-title', convertUtf8($bs->service_title))
@section('breadcrumb-subtitle', convertUtf8($bs->service_subtitle))
@section('breadcrumb-link', __('Our Services'))

@section('content')

    <section class="services-section bg2 fix section-padding">
        <div class="container">
            <div class="text-center section-title mb-60">
                <span class="font-gv fs-1 fw-bold text-dark">Our Featured Services</span>
                <h2 class="my-4 black">
                    Comprehensive Care <br class="d-lg-flex d-none">for Your <span class="text-company fw-bold font-outfit">Beauty Needs</span>
                </h2>
                <p class="fs-5">Our top priority is to provide the <span class="fw-bold">best Korean skincare services</span> to our customers with advanced Korean Technology.</p>
            </div>
            
            <div class="row">
                <div class="mb-4 col-lg-4 col-md-6">
                    <div class="overflow-hidden service-item white-bg rounded-4 position-relative">
                        <div class="gap-2 icon-area d-flex align-items-center">
                            <div class="icon d-center">
                                <img class="w-75 img-scaling" src="{{ asset('images/icons/hair-transplant.png') }}" alt="Hair Transplant - Icon" />
                            </div>
                            <h4 class="fs-5 black"><a href="{{ route('services.hairTransplant') }}">Hair Transplant</a></h4>
                        </div>
                        <p class="pra">We understand that hair loss can be a distressing experience, impacting your confidence and self-esteem.</p>
                        <div class="overflow-hidden thumb  position-relative">
                            <img src="{{ asset('images/services/Hair-Transplant.jpg') }}" alt="Hair Transplant - Featured Image" class="overflow-hidden rounded-4 w-100" />
                        </div>

                        <div class="text-center service-btn-inner">
                            <a href="{{ route('services.hairTransplant') }}" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold black white-bg rounded100">
                                Read More <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mb-4 col-lg-4 col-md-6">
                    <div class="overflow-hidden service-item white-bg rounded-4 position-relative">
                        <div class="gap-2 icon-area d-flex align-items-center">
                            <div class="icon d-center">
                                <img class="w-75 img-scaling" src="{{ asset('images/icons/hair-removal-treatment.png') }}" alt="Hair Removal Treatment - Icon" />
                            </div>
                            <h4 class="fs-5 black"><a href="{{ route('services.hairRemoval') }}">Hair Removal Treatment</a></h4>
                        </div>
                        <p class="pra">Reduces unwanted hair growth through methods like laser hair removal or intense pulsed light (IPL), providing long-lasting smooth skin.</p>
                        <div class="overflow-hidden thumb  position-relative">
                            <img src="{{ asset('images/services/Hair-Removal.png') }}" alt="Hair Removal Treatment - Featured Image" class="overflow-hidden rounded-4 w-100" />
                        </div>

                        <div class="text-center service-btn-inner">
                            <a href="{{ route('services.hairRemoval') }}" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold black white-bg rounded100">
                                Read More <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mb-4 col-lg-4 col-md-6">
                    <div class="overflow-hidden service-item white-bg rounded-4 position-relative">
                        <div class="gap-2 icon-area d-flex align-items-center">
                            <div class="icon d-center">
                                <img class="w-75 img-scaling" src="{{ asset('images/icons/facials.png') }}" alt="Facials - Icon" />
                            </div>
                            <h4 class="fs-5 black"><a href="javascript:;">Facials</a></h4>
                        </div>
                        <p class="pra">Customized skincare treatments that cleanse, exfoliate, and nourish the skin, improving complexion and addressing specific skin concerns.</p>
                        <div class="overflow-hidden thumb  position-relative">
                            <img class="w-100" src="{{ asset('images/services/Facials.png') }}" alt="Facials - Featured Image" class="overflow-hidden rounded-4 w-100" />
                        </div>

                        <div class="text-center service-btn-inner">
                            <a href="javascript:;" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold black white-bg rounded100">
                                Read More <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mb-4 col-lg-4 col-md-6">
                    <div class="overflow-hidden service-item white-bg rounded-4 position-relative">
                        <div class="gap-2 icon-area d-flex align-items-center">
                            <div class="icon d-center">
                                <img class="w-75 img-scaling" src="{{ asset('images/icons/anti-aging-treatment.png') }}" alt="Anti-Aging Treatment - Icon" />
                            </div>
                            <h4 class="fs-5 black"><a href="javascript:;">Anti-Aging Treatment</a></h4>
                        </div>
                        <p class="pra">Includes procedures like dermal fillers, and skin tightening to reduce wrinkles, fine lines, and sagging skin, restoring youthful appearance.</p>
                        <div class="overflow-hidden thumb  position-relative">
                            <img src="{{ asset('images/services/Anti-Aging.png') }}" alt="Anti-Aging Treatment - Featured Image" class="overflow-hidden rounded-4 w-100" />
                        </div>

                        <div class="text-center service-btn-inner">
                            <a href="javascript:;" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold black white-bg rounded100">
                                Read More <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mb-4 col-lg-4 col-md-6">
                    <div class="overflow-hidden service-item white-bg rounded-4 position-relative">
                        <div class="gap-2 icon-area d-flex align-items-center">
                            <div class="icon d-center">
                                <img class="w-75 img-scaling" src="{{ asset('images/icons/scar-treatment.png') }}" alt="Scar Treatment - Icon" />
                            </div>
                            <h4 class="fs-5 black"><a href="javascript:;">Scar Treatment</a></h4>
                        </div>
                        <p class="pra">Reduces unwanted hair growth through methods like laser hair removal or intense pulsed light (IPL), providing long-lasting smooth skin.</p>
                        <div class="overflow-hidden thumb  position-relative">
                            <img src="{{ asset('images/services/Scar-Treatment.png') }}" alt="Scar Treatment - Featured Image" class="overflow-hidden rounded-4 w-100" />
                        </div>

                        <div class="text-center service-btn-inner">
                            <a href="javascript:;" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold black white-bg rounded100">
                                Read More <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mb-4 col-lg-4 col-md-6">
                    <div class="overflow-hidden service-item white-bg rounded-4 position-relative">
                        <div class="gap-2 icon-area d-flex align-items-center">
                            <div class="icon d-center">
                                <img class="w-75 img-scaling" src="{{ asset('images/icons/hair-restoration-treatment.png') }}" alt="Hair Restoration Treatment - Icon" />
                            </div>
                            <h4 class="fs-5 black"><a href="javascript:;">Hair Restoration Treatment</a></h4>
                        </div>
                        <p class="pra">Customized skincare treatments that cleanse, exfoliate, and nourish the skin, improving complexion and addressing specific skin concerns.</p>
                        <div class="overflow-hidden thumb  position-relative">
                            <img class="w-100" src="{{ asset('images/services/Hair-Restoration.png') }}" alt="Hair Restoration Treatment - Featured Image" class="overflow-hidden rounded-4 w-100" />
                        </div>

                        <div class="text-center service-btn-inner">
                            <a href="javascript:;" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold black white-bg rounded100">
                                Read More <i class="fa fa-arrow-right"></i>
                            </a>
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
