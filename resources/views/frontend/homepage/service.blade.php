<!-- Service Section Start -->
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
                            <img class="w-75 img-scaling" src="{{ loadImageFor($service->icon) }}" loading="lazy" alt="Hair Transplant - Icon" />
                        </div>
                        <h4 class="fs-5 black"><a href="{{ route('services.single', $service->slug) }}">{{ $service->title }}</a></h4>
                    </div>
                    <p class="pra">{{ Str::limit($service->summary, 200, '...') }}</p>
                    <div class="overflow-hidden thumb  position-relative fixed-thumb">
                        <img src="{{ loadImageFor($service->main_image) }}" alt="Hair Transplant - Featured Image" class="overflow-hidden rounded-4 w-100" />
                    </div>

                    <div class="text-center service-btn-inner">
                        <a href="{{ route('universal.route', ['slug' => $service->slug]) }}" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold black white-bg rounded100">
                            Read More <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            @endforeach

           <div class="text-center col-lg-12">
                <a class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold white blackbg rounded100" href="{{ route('services') }}">View All Services <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
<!-- Service Section End -->