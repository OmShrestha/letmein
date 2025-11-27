<!DOCTYPE html>
<html lang="en">
    <head>
        @include('frontend.layouts.templates.head')
        <!-- Google Analytics snippet added by Site Kit -->
<script src="https://www.googletagmanager.com/gtag/js?id=GT-MJBKPZHN" id="google_gtagjs-js" async></script>
<script id="google_gtagjs-js-after">
window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}
gtag("set","linker",{"domains":["letmein.com.np"]});
gtag("js", new Date());
gtag("set", "developer_id.dZTNiMT", true);
gtag("config", "GT-MJBKPZHN", {"googlesitekit_post_type":"page"});
 window._googlesitekit = window._googlesitekit || {}; window._googlesitekit.throttledEvents = []; window._googlesitekit.gtagEvent = (name, data) => { var key = JSON.stringify( { name, data } ); if ( !! window._googlesitekit.throttledEvents[ key ] ) { return; } window._googlesitekit.throttledEvents[ key ] = true; setTimeout( () => { delete window._googlesitekit.throttledEvents[ key ]; }, 5 ); gtag( "event", name, { ...data, event_source: "site-kit" } ); };
</script>
    </head>

    <body class="body-bg">
        @include('frontend.layouts.templates.preloader')
        @include('frontend.layouts.templates.offcanvas')
        @include('frontend.layouts.templates.header')
        @yield('content')
        @include('frontend.layouts.templates.footer')
        @include('frontend.layouts.templates.scripts')
    </body>
</html>