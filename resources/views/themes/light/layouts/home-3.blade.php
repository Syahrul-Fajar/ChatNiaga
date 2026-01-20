<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <title>@lang(basicControl()->site_title) | @if(isset($pageSeo['page_title']))
                @lang($pageSeo['page_title'])
            @else
                @yield('title')
            @endif
        </title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include($theme.'partials.seo')
        <!-- Favicons -->
        <link href="{{ getFile(basicControl()->favicon_driver, basicControl()->favicon) }}" rel="icon">
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
              rel="stylesheet">

        <link rel="stylesheet" href="{{ asset($themeTrue . 'css/bootstrap.css') }}"/>
        <!-- bootstrap-link-end -->

        <!-- Template Main CSS File -->
        <link rel="stylesheet" href="{{ asset($themeTrue . 'css/style.css') }}"/>
        <link rel="stylesheet" href="{{ asset($themeTrue . 'css/custom.css') }}"/>
        <link rel="stylesheet" href="{{ asset($themeTrue . 'css/nice-select.css') }}"/>

        @stack('css-lib')
        <!-- Facebook Pixel Code -->
        @include($theme.'partials.fbPixelCode')
    </head>

    <body>
        <div class="page-wrapper">
            <!-- preloader -->
            <div class="loader-wrap">
                <div class="preloader">
                    <div id="handle-preloader" class="handle-preloader">
                        <div class="animation-preloader">
                            <div class="preloader-image">
                                <img src="{{ asset($themeTrue.'img/preloader/preloader.gif') }}" alt="preloader">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- preloader end -->

            <header class="main-header header-style-three">
                @include($theme.'partials.offer_alert')
                @include($theme.'partials.header3')
            </header>
            @include($theme.'partials.breadcrumb')
            @yield('content')
            @include($theme.'partials.footer')
        </div>

        <!-- Scroll to top end -->
        <div class="prgoress_indicator">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
            <i class="fa-duotone fa-arrow-up"></i>
        </div>
        <!-- Scroll to top end -->

        <!-- product quick view Modal -->
        <div id="search-popup-two" class="search-popup-two">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="login-container">
                            <div class="close-search theme-btn"><span class="fal fa-times"></span></div>
                            <div class="cart-single cart-single-1" id="quick_product_cart_view">
                                <!--product details show here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('plugins')

        <script src="{{ asset($themeTrue.'js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/global/js/notiflix-aio-3.2.6.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/bootstrap.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/fancybox.umd.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/select2.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/jquery.nice-select.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/appear.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/wow.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/owl.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/TweenMax.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/odometer.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/swiper.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/jquery.ajaxchimp.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/parallax-scroll.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/jarallax.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/jquery.paroller.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/flatpickr-min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/socialSharing.js') }}"></script>
        <script src="{{ asset($themeTrue.'js/script.js') }}"></script>
        @stack('js-lib')
        @stack('script')


        <script>
            //product quick view Modal show
            if($('#search-popup-two').length){
                //Show Popup
                $(document).on('click', '.search-btn', function() {
                    $('#search-popup-two').addClass('popup-visible');
                });
                $(document).keydown(function(e){
                    if(e.keyCode === 27) {
                        $('#search-popup-two').removeClass('popup-visible');
                    }
                });
                //Hide Popup
                $('.close-search,.search-popup-two .overlay-layer').on('click', function() {
                    $('#search-popup-two').removeClass('popup-visible');
                });
            }

        </script>

        @if (session()->has('success'))
            <script>
                Notiflix.Notify.success("@lang(session('success'))");
            </script>
        @endif

        @if (session()->has('error'))
            <script>
                Notiflix.Notify.failure("@lang(session('error'))");
            </script>
        @endif

        @if (session()->has('warning'))
            <script>
                Notiflix.Notify.warning("@lang(session('warning'))");
            </script>
        @endif
    </body>
</html>
