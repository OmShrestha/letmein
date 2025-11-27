<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
<title>@yield('meta_title', 'Best Skin Care Clinic in Kathmandu - Let Mein')</title>
<meta name="description" content="@yield('meta_description', 'Nepal\'s First Korean Technology Based Skin Care Clinic. We provide Permanent Hair Removal, Anti-Aging Treatment, Scar Removal, Hair Transplant, Tattoo Removal')">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/favicon.png') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/bootstrap.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/all.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/animate.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/magnific-popup.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/meanmenu.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/swiper-bundle.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/nice-select.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/main.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/color.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/letmein.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontend/css/vendor/custom.css') }}" />
@yield('css')