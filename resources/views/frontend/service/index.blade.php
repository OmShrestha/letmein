@extends("components.frontend.layouts.master")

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
                
                @foreach($services as $service)
        
                    <div class="mb-4 col-lg-4 col-md-6">
                        <div class="overflow-hidden service-item white-bg rounded-4 position-relative">
                            <div class="gap-2 icon-area d-flex align-items-center">
                                <div class="icon d-center">
                                    <img class="w-75 img-scaling" src="{{ loadImageFor($service->icon) }}" alt="{{ $service->title }}" />
                                </div>
                                <h4 class="fs-5 black"><a href="{{ route('universal.route', $service->slug) }}">{{ $service->title }}</a></h4>
                            </div>
                            <p class="pra">{!! sanitizeHtml(is_null($service->summary) ? substr($service->summary, 0, 200) : $service->summary) !!}</p>
                            <div class="overflow-hidden thumb  position-relative">
                                <img src="{{ loadImageFor($service->main_image) }}" alt="Hair Transplant - Featured Image" class="overflow-hidden rounded-4 w-100" />
                            </div>

                            <div class="text-center service-btn-inner">
                                <a href="{{ route('universal.route', $service->slug) }}" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold black white-bg rounded100">
                                    Read More <i class="fa fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                @endforeach

               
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