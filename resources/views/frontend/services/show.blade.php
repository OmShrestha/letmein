@extends('components.frontend.layouts.master')

@section('pagename')
    {{convertUtf8($service->title)}}
@endsection

@section('meta-keywords', "$service->meta_keywords")
@section('meta-description', "$service->meta_description")

@section('breadcrumb-title', convertUtf8($bs->blog_details_title))
@section('breadcrumb-subtitle', strlen($service->title) > 30 ? mb_substr($service->title, 0, 30, 'utf-8') . '...' : $service->title)
@section('breadcrumb-link', __('Service Detail'))

@section('styles')
    <style>
        .content-body p {
            line-height: 2;
            margin-bottom: 0 !important;
        }

        .content-body a {
            color: var(--color-primary);
            text-decoration: underline;
        }

        .content-body ol li {
            list-style-type: decimal;
            margin-bottom: 5px;
        }

        .content-body ul li {
            list-style-type: disc;
            margin-bottom: 5px;
        }
    </style>
@endsection

@section('content')

    <section class="about-section fix space-top section-padding bg2">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-center mb-5">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <img width="75px" class="img-scaling" src="{{ loadImageFor($service->icon) }}" alt="Hair Transplant - Icon" />
                        <span class="font-gv fs-1 fw-bold text-dark">{{ $service->scategory->name }}</span>
                    </div>
                    <h1 class="my-4 text-em"><span class="text-company fw-bold font-outfit">{{ $service->title }} </span></h1>
                    {{$service->summary}}
                </div>

                <div class="col-lg-6">
                    <img class="w-100" src="{{ loadImageFor($service->main_image) }}" alt="About Banner">
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                {!! $service->content !!}
                </div>   
            </div>
        </div>
    </section>

    @if($service->faqs && $service->faqs->count())
    <section class="faq-section space-bottom fix section-padding">
        <div class="container">
            <div class="row g-4 justify-content-between align-items-end">
                <div class="col-lg-12">
                    <div class="section-title text-center mb-4">
                        <span class="font-gv fs-1 fw-bold text-dark">Support</span>
                        <h2 class="black my-4">Frequently <span class="text-company fw-bold font-outfit">Asked Questions</span></h2>
                        <p class="fs-5">Find answers to your most common skincare and treatment questions. Our FAQ section provides helpful insights to guide you through our services and ensure a seamless experience at Let Me In.</p>
                    </div>

                            <div class="accordion border-0 d-flex flex-column gap-xxl-4 gap-3" id="faqAccordion">
                            @foreach($service->faqs as $index => $faq)
                            <div class="accordion-item white-bg">
                                    <div class="accordion-header" id="headingOne">
                                        <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $index }}">
                                        {{ $faq->question }}
                                        </button>
                                        <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading{{ $index }}" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p>{!! nl2br(e($faq->answer)) !!}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>   
                </div>
            </div>
        </div>
    </section>
    @endif

    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-lg-0 mb-5">
                    <span class="font-gv fs-1 fw-bold text-dark">Get Started</span>
                    <h2 class="my-4">Start Your <span class="text-company fw-bold font-outfit">Skin Care Journey Today</span></h2>
                    <p class="fs-5 mb-3">Regain your confidence with our world-class solutions and experience the transformative power of advanced Korean aesthetics. <strong>Contact Us Today to schedule your consultation and take the first step toward a fuller, healthier lifestyle.</strong></p>
                    <div class="cta">
                        <a href="{{ route('appointment') }}" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold white blackbg rounded100">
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

@section('scripts')

@endsection
