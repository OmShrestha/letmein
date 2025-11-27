<!-- Header Section Start -->
<header id="header-sticky" class="header-1 header-style2">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main style-2">
                <div class="header-left">
                    <div class="logo">
                        <a href="{{ route('homepage') }}" class="header-logo">
                            <img width="180px" src="{{ asset('images/logo.png') }}" alt="Logo" />
                        </a>
                    </div>
                </div>
                <div class="header-right d-flex justify-content-end align-items-center">
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    <li><a href="{{ route('about') }}">About Us</a></li>
                                    <li>
                                        <a href="javascript:;">Treatments <i class="fas fa-angle-down"></i></a>
                                        <ul class="submenu service-menu">
                                            @foreach($menu_services as $service)
                                            <li><a href="{{ route('universal.route', $service->slug) }}"><img class="me-2" width="25px" src="{{ loadImageFor($service->icon) }}" alt="Hair Transplant - Icon">{{$service->title}}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li><a href="{{ route('blogs') }}">Blogs & Tips</a></li>
                                    <li><a href="{{ route('faqs') }}">FAQs</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <div class="my-auto header__hamburger d-xl-none">
                        <div class="sidebar__toggle">
                            <img src="{{ asset('img/icon/menu.png') }}" alt="icon" />
                        </div>
                    </div>
                </div>

                <div class="header-btn d-xl-block d-none">
                    <a href="{{ route('appointment') }}" class="gap-2 overflow-hidden common-btn box-style first-box d-inline-flex justify-content-center align-items-center gap-xxl-2 fs18 fw-semibold white blackbg rounded100">
                        Book an Appointment <i class="fa fa-long-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>