@extends("components.frontend.layouts.master")
@section('meta_title', $blog->meta_title ?? $blog->title)
@section('meta_description', $blog->meta_description ?? Str::limit(strip_tags($blog->content), 150))
@section('content')
    @php 
        $date = \Carbon\Carbon::parse($blog->created_at->format('Y-m-d'));
        $formattedDate = $date->format('M d, Y'); 
    @endphp
    <section class="blog-details-section section-padding">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="blog-details-wraping">
                        <div class="mb-xxl-4 mb-4">
                            <h2 class="black mb-xxl-4 mb-3">{{ $blog->title }}</h2>
                            <div class="admin-area d-flex align-items-center gap-xl-4 gap-3 mb-xl-3 mb-2">
                                <div class="d-flex align-items-center gap-1 fs-eight pra">
                                    <i class="fa-solid fa-calendar-days p2-clr"></i>
                                    {{ Carbon\Carbon::now()->format('M d, Y') }}
                                </div>

                                <div class="d-flex align-items-center gap-1 fs-eight pra">
                                    <i class="fa-solid fa-user p2-clr"></i>
                                    By admin
                                </div>

                                <div class="d-flex align-items-center gap-1 fs-eight pra">
                                    <i class="fa-regular fa-folder-open p2-clr"></i>
                                    {{ $blog->bcategory?->name }}
                                </div>
                            </div>

                            <p class="pra">{{ $blog->excerpt }}</p>
                        </div>

                        <div class="thumb w-100 rounded-4 mb-4">
                            <img src="{{ loadImageForBlog($blog->main_image) }}" alt="img" class="w-100 rounded-4" />
                        </div>

                        <div class="blog-dynamic-content mb-4">
                            {!! $blog->content !!}
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="blog-details-right">

                        <div class="details-common search-box">
                            <h5 class="black d-flex align-items-center gap-2 mb-4 fw_700">Blog Search</h5>
                            <form action="{{ route('blogs') }}" method="GET">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." />
                            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </form>
                        </div>

                        

                        <div class="details-common category-blog">
                            <h5 class="black d-flex align-items-center gap-2 mb-4 fw_700">Blog Category</h5>
                            <ul class="cates">
                               @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('blogs.category',$category->slug) }}" class="d-flex align-items-center justify-content-between fs-five black">
                                        {{  $category->name }} 
                                    </a>
                                </li>
                            @endforeach
                            </ul>
                        </div>

                        <div class="details-common search-box">
                            <h5 class="black d-flex align-items-center gap-2 mb-4 fw_700 visible-slowly-right"><img src="{{ asset('') }}img/element/cate-badge.png" alt="ele" /> Recent post</h5>
                            <div class="blog-latest">
                                @foreach($latest_blogs as $latest_blog)
                                <div class="blog-latest-item wow fadeInUp" data-wow-delay="0.4s">
                                    <div class="thumb">
                                        <img src="{{ loadImageForBlog($latest_blog->main_image) }}" alt="icon" />
                                    </div>
                                    <div class="content">
                                        <div class="d-flex black align-items-center gap-2 small mb-1"><i class="fa-regular fa-folder-open p2-clr"></i> {{ $latest_blog->bcategory?->name }}</div>
                                        <a href="{{ route('universal.route',$blog->slug) }}" class="black">{{ $latest_blog->title }}</a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection