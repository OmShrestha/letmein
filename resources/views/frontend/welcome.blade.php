@extends("components.frontend.layouts.master")


@section('css')
    
    <style>
        .header-1.header-style2 {
            position: absolute;
        }
        header.header-style2 div.logo img {
            filter: contrast(0) brightness(10);
        } header.header-style2.sticky div.logo img {
            filter: none !important;
        }
        header.header-style2 div.sidebar__toggle img {
            filter: contrast(0) brightness(10);
        } header.header-style2.sticky div.sidebar__toggle img {
            filter: none !important;
        }

        header .header-main .main-menu ul li a {
            color: var(--white);
        } header.sticky .header-main .main-menu ul li a {
            color: var(--black);
        }
    </style>

@endsection

@section('content')

    @include('frontend.homepage.hero')
    @include('frontend.homepage.service')
    @include('frontend.homepage.about')
    @include('frontend.homepage.textslide')
    @include('frontend.homepage.choose')
    @include('frontend.homepage.blog')

@endsection