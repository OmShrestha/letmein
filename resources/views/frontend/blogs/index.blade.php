@extends('components.frontend.layouts.master')

@section('pagename')

    @if (empty($category))
        {{__('All')}}
    @else
        {{convertUtf8($category->name)}}
    @endif
    {{__('Blogs')}}
@endsection

@section('meta-keywords', "$bs->blogs_meta_keywords")
@section('meta-description', "$bs->blogs_meta_description")

@section('breadcrumb-title', convertUtf8($bs->blog_title))
@section('breadcrumb-subtitle', convertUtf8($bs->blog_subtitle))
@section('breadcrumb-link', __('Latest Blogs'))

@section('content')
    
    <section class="blog-section2 section-padding cmn-bg">
        <div class="container">
            <div class="section-title text-center mb-60">
                <span class="font-gv fs-1 fw-bold text-dark">Media Updates</span>
                <h2 class="my-4">Recent <span class="text-company fw-bold font-outfit">Blogs & Tips</span></h2>
                <p class="fs-5">Stay informed with the latest beauty tips, skincare trends, and expert advice. Our blogs offer valuable insights to help you achieve glowing skin and hair with the best treatments.</p>
            </div>

            <div class="row g-4">
                @if($blogs->count())
                    @foreach($blogs as $blog)
                        @php 
                            $date = \Carbon\Carbon::parse($blog->created_at->format('Y-m-d'));
                            $formattedDate = $date->format('M d, Y'); 
                        @endphp
                    <div class="col-lg-4 col-md-6">
                        <div class="blog-items3">
                            <div class="thumb rounded-4 position-relative mb-3">
                                <img src="{{ loadImageForBlog($blog->main_image) }}" alt="img" class="rounded-4" />
                                <div class="d-flex gap-1 align-items-center blog-date">
                                    <div class="icon d-center"><i class="fa-solid fa-calendar-days"></i></div>
                                    <span class="cont">{{ $formattedDate }}</span>
                                </div>
                            </div>

                            <div class="content">
                                <h3 class="mb-3"><a href="{{ route('universal.route', $blog->slug) }}" class="black">{{ $blog->title }}</a></h3>
                                <div class="admin-area d-flex align-items-center gap-xl-4 gap-3 mb-xl-3 mb-3 border-bottom">
                                    <div class="d-flex align-items-center gap-1 fs-eight pra">
                                        <i class="fa-solid fa-user n900-clr"></i>
                                        Admin
                                    </div>

                                    <div class="d-flex align-items-center gap-1 fs-eight pra">
                                        <i class="fa-regular fa-folder-open n900-clr"></i>
                                        Category
                                    </div>
                                </div>

                                <a href="{{ route('universal.route', $blog->slug) }}" class="common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 gap-2 fs18 fw-semibold black overflow-hidden bg-color rounded100">
                                    Read More <i class="fa fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach

                @else
                    <div class="alert alert-info">
                        No blog posts found{{ request('search') ? ' for "' . e(request('search')) . '"' : '' }}.
                    </div>
                @endif


            </div>
        </div>
    </section>

@endsection