    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="{{ $meta_description }}">
    <meta name="author" content="Ansonika">
    <title>{{ $meta_title }} @yield('title')</title>

    <!-- Favicons-->
    <link rel="icon" type="image/png" href="{{ url('imgs/logo.png') }}" />
    <link rel="shortcut icon" href="img/favicon.ico" type="{{ url('imgs/logo.png') }}">
    <link rel="apple-touch-icon" type="image/x-icon" href="{{ url('imgs/logo.png') }}">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="{{ url('imgs/logo.png') }}">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="{{ url('imgs/logo.png') }}">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="{{ url('imgs/logo.png') }}">


    <!-- GOOGLE WEB FONT -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900&display=swap" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="{{ asset('assets/front/css/bootstrap.custom.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/bootstrap.tagsinput/0.8.0/bootstrap-tagsinput.css" rel="stylesheet" />

    <link href="{{ asset('assets/front/css/style.css') }}" rel="stylesheet">
    <!-- toastr CSS -->
    <link href="{{ asset('assets/css/toastr.min.css') }}" rel="stylesheet">
    <!-- SPECIFIC CSS -->
    <link href="{{ asset('assets/front/css/home_1.css') }}" rel="stylesheet">
    <!-- YOUR CUSTOM CSS -->
    <link href="{{ asset('assets/front/css/custom.css') }}" rel="stylesheet">
    <!-- Font awesome CSS -->
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet">


    {{-- slick css --}}
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />

    @if (app()->getLocale() == 'ar')
        <link href="{{ asset('assets/front/css/rtl.css') }}" rel="stylesheet">
    @endif

    <style>
        @media (max-width: 767px) {
            .table.cart-list td:nth-of-type(1):before {
                content: "{{ __('Product') }}";
            }

            .table.cart-list td:nth-of-type(2):before {
                content: "{{ __('Description') }}";
            }

            .table.cart-list td:nth-of-type(3):before {
                content: "{{ __('Price') }}";
            }

            .table.cart-list td:nth-of-type(4):before {
                content: "{{ __('Available Stock') }}";
            }

            .table.cart-list td:nth-of-type(5):before {
                content: "{{ __('Delete') }}";
            }
        }

        .owl-carousel .owl-item img.owl-lazy {
            max-height: 400px;
            object-fit: cover;
        }

        .share-anchor {
            cursor: pointer;
        }

        .share span a i:before {
            font-size: 20px !important;
        }

        #share-span {
            position: absolute;
            bottom: 5px;
        }

        .news-ticker {
            z-index: 99999;
            background: #172134;
            color: #fff;
            overflow: hidden;
            position: relative;
            height: 120px;
            line-height: 120px;
        }



        .new-banner {
            background: #eee !important;
            color: #fff;
            overflow: hidden;
            position: relative;
            height: 120px !important;
            line-height: 120px;
        }

        .new-banner .grid_item {
            height: 120px;
        }


        .new-banner img {
            display: inline-block;
            width: 100%;
            height: 100%;
        }


        .news-ticker {
            background: #172134;
            color: #fff;
            overflow: hidden;
            position: relative;
            height: 50px;
            line-height: 50px;
        }

        .news-ticker ul {
            display: flex;
            /* زيادة المدة إلى 30 ثانية */
            animation: scroll 30s linear infinite;
            list-style-type: none;
            white-space: nowrap;
        }

        .news-ticker li {
            padding: 0 50px;
            display: inline;
        }


        @keyframes scroll {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .vertical-product-firgure {
            position: relative;
        }

        .vertical-product-firgure .add-to-cart,
        .vertical-product-firgure .qty-input {
            display: none;
            position: absolute;
            background: black;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            /* opacity: 0.7; */
            height: 40px;
            line-height: 40px;
            color: #fff;
            font-size: 20px;
        }

        .vertical-product-firgure .qty-input {
            background: #004dda;
        }

        .vertical-product-firgure .qty-input .add-now {
            flex: 1;
        }

        .vertical-product-firgure .qty-input .add-now:hover {
            background-color: #FFC107;
        }


        .vertical-product-firgure .add-to-cart .btn_1 {
            /* background: transparent; */
            width: 100%;
        }

        .vertical-product-firgure .add-to-cart .btn_1:hover {
            color: #fff !important;
        }


        .qty-input {
            color: #000;
            background: #fff;
            display: flex;
            align-items: center;
            overflow: hidden;
            border-radius: 4px;
            box-shadow: 0 1em 1em -0.9em rgba(0, 0, 0, 0.7);
        }

        .qty-input .product-qty,
        .qty-input .qty-count {
            background: transparent;
            color: inherit;
            font-weight: bold;
            font-size: inherit;
            border: none;
            display: inline-block;
            min-width: 0;
            height: 2.5rem;
            line-height: 1;
        }

        .qty-input .product-qty:focus,
        .qty-input .qty-count:focus {
            outline: none;
        }

        .qty-input .product-qty {
            width: 50px;
            min-width: 0;
            display: inline-block;
            text-align: center;
            -webkit-appearance: textfield;
            -moz-appearance: textfield;
            appearance: textfield;
            appearance: textfield;
            border: 1px solid #e2e2e2;
            border-top: none;
            border-bottom: none;
        }

        .qty-input .product-qty::-webkit-outer-spin-button,
        .qty-input .product-qty::-webkit-inner-spin-button {
            -webkit-appearance: none;
            appearance: none;
            margin: 0;
        }

        .qty-input .qty-count {
            padding: 0;
            cursor: pointer;
            width: 2.5rem;
            font-size: 1.25em;
            text-indent: -100px;
            overflow: hidden;
            position: relative;
        }

        .qty-input .qty-count:before,
        .qty-input .qty-count:after {
            content: "";
            height: 2px;
            width: 10px;
            position: absolute;
            display: block;
            background: #000;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            margin: auto;
        }

        .qty-input .qty-count--minus {
            border-right: 1px solid #e2e2e2;
        }

        .qty-input .qty-count--add {
            border-left: 1px solid #e2e2e2;
        }

        .qty-input .qty-count--add:after {
            transform: rotate(90deg);
        }

        .qty-input .qty-count:disabled {
            color: #ccc;
            background: #f2f2f2;
            cursor: not-allowed;
            border-color: transparent;
        }

        .qty-input .qty-count:disabled:before,
        .qty-input .qty-count:disabled:after {
            background: #ccc;
        }

        .addBigTocart {
            flex: 1;
        }

        .addBigTocart button {
            width: 100%;
        }

        label.storehouse {

            background: #6f49e0;

            padding: 0px 8px;

            border-radius: 8px;

            color: white;

            font-size: 15px;

        }



        label.storehouse.storehouse_private {

            background: #5398ed;

        }

        @media (max-width: 767px) {
            .vertical-product-firgure .add-to-cart {
                display: block;
            }

            .vertical-product-firgure .add-to-cart,
            .vertical-product-firgure .qty-input {
                font-size: inherit;
            }

            .qty-input .qty-count {
                width: 1.25rem;
            }

            .qty-input .product-qty {
                width: inherit;
            }
        }


        .search-input button[type='submit'] {
            right: initial;
        }

        .pagination {
            display: initial;
        }

        .header__utility a {
            display: initial;
        }
    </style>
