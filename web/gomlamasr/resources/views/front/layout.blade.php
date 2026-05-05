<!DOCTYPE html>
<html lang="en">

<head>
    @if (session('has_store'))
        @include('front.pages.store.head')
    @else
        @include('front.partials.head')
    @endif
    @yield('meta')
    @yield('css')

    @if (auth()->check())
        <script src="//code.tidio.co/2n37tqcqynkrd27ciosvnwhgsoqfznch.js" async></script>
    @endif

</head>

<!-- preloader -->

{{-- <div class="preloader">
	</div>
	<div class="loader"></div> --}}

<!-- preloader /-->

<body>

    <div id="page">
        @if (session('has_store'))
            @include('front.pages.store.header')
            <!-- /header -->

            @include('front.partials.validation_errors')

            @yield('content')
            <!-- /main -->

            @include('front.pages.store.footer')
        @else
            @include('front.partials.header')
            <!-- /header -->

            @include('front.partials.validation_errors')
            @yield('content')
            <!-- /main -->

            @include('front.partials.footer')
        @endif

        <!--/footer-->
    </div>
    <!-- page -->

    <div id="toTop"></div><!-- Back to top button -->

    <!-- COMMON SCRIPTS -->
    <script src="{{ url('assets/front/js/common_scripts.min.js') }}"></script>
    <script src="{{ url('assets/front/js/main.js') }}"></script>

    <!-- toastr -->
    <script src="{{ url('assets/js/toastr.min.js') }}"></script>

    <!-- SPECIFIC SCRIPTS -->
    <script src="{{ url('assets/front/js/modernizr.js') }}"></script>
    <script src="{{ url('assets/front/js/video_header.min.js') }}"></script>
    <script src="{{ url('assets/js/jquery.validate.js') }}"></script>
    @if (app()->getLocale() == 'ar')
        <script src="{{ url('assets/js/messages_ar.js') }}"></script>
    @endif

    <script src="http://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/bootstrap.tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>


    <script>
        // Video Header
        HeaderVideo.init({
            container: $('.header-video'),
            header: $('.header-video--media'),
            videoTrigger: $("#video-trigger"),
            autoPlayVideo: true
        });
    </script>
    <script src="{{ url('assets/front/js/isotope.min.js') }}"></script>
    <script>
        // Isotope filter
        $(window).on('load', function() {
            var $container = $('.isotope-wrapper');
            $container.isotope({
                itemSelector: '.isotope-item',
                layoutMode: 'masonry'
            });
        });
        $('.isotope_filter').on('click', 'a', 'change', function() {
            var selector = $(this).attr('data-filter');
            $('.isotope-wrapper').isotope({
                filter: selector
            });
        });


        function convertToEnglishNumbers(input) {
            // Replace Arabic (٠١٢٣٤٥٦٧٨٩) and Persian (۰۱۲۳۴۵۶۷۸۹) digits with English (0–9)
            input.value = input.value
                .replace(/[٠١٢٣٤٥٦٧٨٩]/g, d => d.charCodeAt(0) - 1632) // Arabic
                .replace(/[۰۱۲۳۴۵۶۷۸۹]/g, d => d.charCodeAt(0) - 1776) // Persian
                .replace(/[^0-9]/g, ''); // Remove anything not a digit
        }
    </script>

    @yield('scripts')
    @stack('scripts')
    @include('front.partials.app_js')
    @include('front.pages.checkout.modal')
</body>

</html>
