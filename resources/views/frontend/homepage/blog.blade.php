<section class="blog-section2 section-padding cmn-bg">
    <div class="container">
        <div class="section-title text-center mb-60">
            <span class="font-gv fs-1 fw-bold text-dark">Media Updates</span>
            <h2 class="my-4">Recent <span class="text-company fw-bold font-outfit">Blogs & Tips</span></h2>
            <p class="fs-5">Stay informed with the latest beauty tips, skincare trends, and expert advice. Our blogs offer valuable insights to help you achieve glowing skin and hair with the best treatments.</p>
        </div>

        <div class="row g-4">
            @foreach($blogs as $blog)
             @php 
                $date = \Carbon\Carbon::parse($blog->created_at->format('Y-m-d'));
                $formattedDate = $date->format('M d, Y'); 
             @endphp
            <div class="col-lg-4 col-md-6">
                <div class="blog-items3">
                    <div class="thumb rounded-4 position-relative mb-3 fixed-thumb">
                        <img src="{{ loadImageForBlog($blog->main_image) }}" loading="lazy" alt="img" class="rounded-4" />
                        <div class="d-flex gap-1 align-items-center blog-date">
                            <div class="icon d-center"><i class="fa-solid fa-calendar-days"></i></div>
                            <span class="cont">{{ $formattedDate }}</span>
                        </div>
                    </div>

                    <div class="content">
                        <h3 class="mb-3"><a href="{{ route('universal.route', ['slug' => $blog->slug]) }}" class="black"> {{ $blog->title }}</a></h3>
                        <div class="admin-area d-flex align-items-center gap-xl-4 gap-3 mb-xl-3 mb-3 border-bottom">
                            <div class="d-flex align-items-center gap-1 fs-eight pra">
                                <i class="fa-solid fa-user n900-clr"></i>
                                Admin
                            </div>

                            <div class="d-flex align-items-center gap-1 fs-eight pra">
                                <i class="fa-regular fa-folder-open n900-clr"></i>
                                {{ $blog->bcategory?->name }}
                            </div>
                        </div>

                        <a href="{{ route('universal.route', ['slug' => $blog->slug]) }}" class="common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 gap-2 fs18 fw-semibold black overflow-hidden bg-color rounded100">
                            Read More <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            <div class="text-center col-lg-12">
                <a class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold white blackbg rounded100" href="{{ route('blogs') }}">View All Blogs <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>