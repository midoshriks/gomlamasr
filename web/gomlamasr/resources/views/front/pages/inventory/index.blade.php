    @extends('front.layout')

    @section('title')
        {{ $inventory->product->name }}
    @endsection

    @section('css')
        <link href="{{ url('assets/front/css/product_page.css') }}" rel="stylesheet">


        @php

            // dd($inventory->storehouse);

            if (app()->getLocale() == 'ar') {
                $lang = 'ar_AR';
            } else {
                $lang = 'en_US';
            }

        @endphp

        <div id="fb-root"></div>

        <script async defer crossorigin="anonymous"
            src="https://connect.facebook.net/{{ $lang }}/sdk.js#xfbml=1&version=v8.0&appId=299625434647975&autoLogAppEvents=1"
            nonce="3kLrCTS3"></script>
    @endsection





    @section('content')
        <main>

            <div class="container margin_30">

                <div class="row">

                    <div class="col-lg-12">

                        <div class="breadcrumbs">

                            <ul>

                                <li><a
                                        href="{{ route('store.main', ['store_slug' => Request::segment(1)]) }}">{{ __('Home') }}</a>
                                </li>

                                <li><a
                                        href="{{ route('store_category', ['store_slug' => Request::segment(1), 'slug' => $inventory->product['category']['slug']]) }}">{{ $inventory->product['category']['name'] }}</a>
                                </li>

                                <li><a
                                        href="{{ route('store_subcategory', ['store_slug' => Request::segment(1), 'slug' => $inventory->product['subcategory']['slug']]) }}">{{ $inventory->product['subcategory']['name'] }}</a>
                                </li>

                                <li>{{ $inventory->name }}</li>

                            </ul>

                        </div>

                    </div>



                    <div class="col-lg-6 magnific-gallery">

                        @if (!empty($inventory['video']) && $inventory['video_active'])
                            <div class="row">
                                <video width="100%" height="200px" preload="none" style="position: unset!important"
                                    controls>
                                    <source src="{{ url('uploads/inventories/' . $inventory['video']) }}" type="video/mp4">
                                </video>
                            </div>
                            <br>
                        @elseif (!empty($inventory['product']['video']) && $inventory['product']['video_active'])
                            <div class="row">
                                <video width="100%" height="200px" preload="none" style="position: unset!important"
                                    controls>
                                    <source src="{{ url('uploads/products/' . $inventory['product']['video']) }}" type="video/mp4">
                                </video>
                            </div>
                            <br>
                        @endif
                        <style>
                            .product-image .slick-track {
                                /* min-width: 100%; */
                                /* transform: translate3d(0, 0, 0) !important; */
                            }
                        </style>
                        {{-- @20241211 --}}
                        <div class="row">
                            <div class='container'>
                                <style>
                                    .slick-prev:before,
                                    .slick-next:before {
                                        color: gray;
                                    }
                                </style>
                                <div class="col-12">
                                    <!-- product images -->
                                    <div class="product-image">
                                        @if (count($inventory->images))
                                            @foreach ($inventory->images as $image)
                                                <div>
                                                    <a href="{{ url('uploads/inventories/' . $image->name) }}"
                                                        title="{{ $inventory->name }}" data-effect="mfp-zoom-in"><img
                                                            style="max-width: 100%; width:100%"
                                                            src="{{ url('uploads/inventories/' . $image->name) }}"
                                                            alt="" class="img-fluid"></a>
                                                </div>
                                            @endforeach
                                        @elseif (count($inventory->product->images))
                                            @foreach ($inventory->product->images as $image)
                                                <div>
                                                    <a href="{{ url('uploads/products/' . $image->name) }}"
                                                        title="{{ $inventory->name }}" data-effect="mfp-zoom-in"><img
                                                            style="max-width: 100%; width:100%"
                                                            src="{{ url('uploads/products/' . $image->name) }}"
                                                            alt="" class="img-fluid"></a>
                                                </div>
                                            @endforeach
                                        @else
                                            <div>
                                                <a href="{{ url('assets/front/img/no-image.jpg') }}"
                                                    title="{{ $inventory->name }}" data-effect="mfp-zoom-in"><img
                                                        style="max-width: 100%; width:100%"
                                                        src="{{ url('assets/front/img/no-image.jpg') }}" alt=""
                                                        class="img-fluid"></a>
                                            </div>
                                        @endIf
                                    </div>

                                </div>
                            </div>
                        </div>
                        {{-- endEdit@20241211 --}}
                    </div>

                    <div class="col-md-6" id="sidebar_fixed">



                        <!-- /page_header -->

                        <div class="prod_info rtl">


                            <h1>{{ $inventory->product->name }}</h1>



                            <div class="prod_options">

                                {{-- @20250430 --}}
                                @if ($inventory->offer_end_date)
                                    <div class="row">
                                        <label
                                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Show time') }}</strong></label>
                                        <div class="product-card col-xl-5 col-lg-5 col-md-6 col-6 mt-4">
                                            <label class="offer-end "
                                                data-end-date="{{ \Carbon\Carbon::parse($inventory->offer_end_date)->format('Y-m-d H:i:s') }}"></label>
                                            <div class="countdown"></div>
                                        </div>
                                    </div>
                                @endif
                                {{-- @20250430 --}}

                                <div class="row">

                                    <label
                                        class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('ProductID') }}</strong></label>

                                    <div class="col-xl-4 col-lg-5 col-md-6 col-6">{{ $inventory->InventoryId }}</div>

                                </div>

                                <div class="row">

                                    <label
                                        class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Price') }}</strong></label>

                                    <div class="col-xl-4 col-lg-5 col-md-6 col-6">
                                        @if ($inventory->offer && $inventory->offer_valid)
                                            <span class="new_price">{{ formated_price($inventory->new_price) }}</span>

                                            <span
                                                class="old_price">{{ formated_price($inventory->price + $inventory->price_product_commission() + $inventory->price_store_commission()) }}
                                            </span>
                                        @else
                                            <span class="new_price">{{ formated_price($inventory->new_price) }}</span>
                                        @endif

                                    </div>

                                </div>
                                @if ($inventory->offer && $inventory->offer_valid)
                                    <div class="row">

                                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>أقصى عدد قطلع أثناء
                                                العرض</strong></label>

                                        <div class="col-xl-4 col-lg-5 col-md-6 col-6">
                                            {{ $inventory->offer_limit }}
                                        </div>
                                    </div>
                                @endif

                                <div class="row">

                                    <label
                                        class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Stock') }}</strong></label>

                                    <div class="col-xl-4 col-lg-5 col-md-6 col-6">{{ $inventory->stock }}</div>

                                </div>

                                <div class="row">

                                    <label
                                        class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Brand') }}</strong></label>

                                    <div class="col-xl-4 col-lg-5 col-md-6 col-6">

                                        @if (!empty($inventory->product['brand']))
                                            {{ $inventory->product['brand']['name'] }}
                                        @endif

                                    </div>

                                </div>



                                @if ($inventory->serial_number)
                                    <div class="row">

                                        <label
                                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Serial number') }}</strong></label>

                                        <div class="col-xl-4 col-lg-5 col-md-6 col-6">{{ $inventory->serial_number }}</div>

                                    </div>
                                @endif

                                @if ($inventory->weight)
                                    <div class="row">

                                        <label
                                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Weight') }}</strong></label>

                                        <div class="col-xl-4 col-lg-5 col-md-6 col-6">{{ $inventory->weight }}</div>

                                    </div>
                                @endif

                                @if ($inventory->width)
                                    <div class="row">

                                        <label
                                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Width') }}</strong></label>

                                        <div class="col-xl-4 col-lg-5 col-md-6 col-6">{{ $inventory->width }}</div>

                                    </div>
                                @endif

                                @if ($inventory->length)
                                    <div class="row">

                                        <label
                                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Length') }}</strong></label>

                                        <div class="col-xl-4 col-lg-5 col-md-6 col-6">{{ $inventory->length }}</div>

                                    </div>
                                @endif

                                @if ($inventory->height)
                                    <div class="row">

                                        <label
                                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Height') }}</strong></label>

                                        <div class="col-xl-4 col-lg-5 col-md-6 col-6">{{ $inventory->height }}</div>

                                    </div>
                                @endif

                                <div class="row">

                                    <div class="col-xl-5 col-lg-5 col-md-6 col-6">

                                        <label class="" data-toggle="tooltip" data-placement="top"
                                            title="Tooltip on top">

                                            <strong> {{ $inventory->merchant['shop_name'] }} </strong>

                                        </label>

                                    </div>

                                    <div class="col-xl-5 col-lg-5 col-md-6 col-6">

                                        <label class="storehouse storehouse_{{ $inventory->storehouse }}"
                                            data-toggle="tooltip" data-placement="top" title="Tooltip on top">

                                            <strong>{{ __('Storehouse ' . $inventory->storehouse) }}</strong>

                                        </label>

                                        <span id="storehouse" class="storehouse d-none"
                                            data-value="{{ $inventory->storehouse }}"></span>

                                        <span id="merchant_data" class="merchant_data d-none"
                                            data-merchant_id="{{ $inventory->merchant['id'] }}"
                                            data-merchant_shop_name="{{ $inventory->merchant['shop_name'] }}"></span>



                                    </div>

                                </div>



                            </div>



                            <div class="row">

                                <div class="col-md-12 bg_gray">

                                    <form id="product_form">

                                        <div class="row">

                                            <div class="col-md-12 step" style="margin:0px">

                                                <h3>{{ __('Add product') }}</h3>

                                            </div>

                                        </div>

                                        <div class="row">
                                            @foreach ($inventory->attributes as $key => $attribute)
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label>{{ $attribute->name }}</label>
                                                        <select class="form-control selectOption"
                                                            name="select_{{ $attribute->id }}"
                                                            id="select_{{ $attribute->id }}"
                                                            attribute_name="{{ $attribute->name }}" required>
                                                            @foreach ($attribute->attribute_inventory_options($attribute->attribute_inventory_id, true) as $option)
                                                                <option value="{{ $option->id }}"
                                                                    option_name="{{ $option->name }}"
                                                                    data-stock="{{ $option->pivot->stock }}">
                                                                    {{ $option->name }}.
                                                                    ({{ __('Stock') . ' ' . $option->pivot->stock }})
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>




                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="qty-input">
                                                    <div class="form-group">
                                                        <label>{{ __('Quantity') }}</label>
                                                    </div>
                                                    <div class="form-group">
                                                        <button class="qty-count qty-count--minus" data-action="minus" disabled
                                                            type="button">-</button>
                                                        <input class="product-qty" type="number" id="quantity"
                                                            step="1" class="form-control" name="quantity"
                                                            min="1" max="{{ $inventory->stock }}" value="1"
                                                            required>
                                                        <button class="qty-count qty-count--add" data-action="add"
                                                            type="button">+</button>
                                                    </div>
                                                    <div class="form-group addBigTocart">
                                                        <button type="button" class="btn_1"
                                                            onclick="add_new_product()">
                                                            <i class="ti-shopping-cart"
                                                                style="float:left"></i>{{ __('Add to cart') }}
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>




                                    </form>

                                </div>

                            </div>



                        </div>



                        <br>



                        <!-- /product_actions -->

                        <div class="tabs_product rtl">

                            <div class="container">

                                <ul class="nav nav-tabs" role="tablist">

                                    <li class="nav-item">

                                        <a id="tab-A" href="#pane-A" class="nav-link active" data-toggle="tab"
                                            role="tab">{{ __('Product Description') }}</a>

                                    </li>

                                </ul>

                            </div>

                        </div>

                        <!-- /tabs_product -->

                        <div class="tab_content_wrapper rtl">

                            <div class="container">

                                <div class="tab-content" role="tablist">

                                    <div id="pane-A" class="card tab-pane fade active show" role="tabpanel"
                                        aria-labelledby="tab-A">

                                        <div class="card-header" role="tab" id="heading-A">

                                            <h5 class="mb-0">

                                                <a class="collapsed" data-toggle="collapse" href="#collapse-A"
                                                    aria-expanded="false" aria-controls="collapse-A">

                                                    {{ __('Product Description') }}

                                                </a>

                                            </h5>

                                        </div>

                                        <div id="collapse-A" class="collapse" role="tabpanel"
                                            aria-labelledby="heading-A">

                                            <div class="card-body">

                                                <div class="row justify-content-between">

                                                    <div class="col-lg-12">

                                                        <p>{{ $inventory->product->description }}</p>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- /tab-content -->

                            </div>

                            <!-- /container -->

                        </div>

                        <!-- /tab_content_wrapper -->

                    </div>

                </div>

                <!-- /row -->

            </div>

            @if (count($related_inventories))
                <!-- /container -->

                @include('front.partials.owel_inventory_section', [
                    'title' => __('Related products'),
                    'inventories' => $related_inventories,
                ])

                <!-- /container -->
            @endif





        </main>
    @endsection


    @section('scripts')
        <script src="{{ url('assets/front/js/carousel_with_thumbs.js') }}"></script>
        @if (session('has_store'))
            @include('front.pages.store.inventory.product_js')
        @else
            @include('front.pages.inventory.product_js')
        @endIf
        <script src="{{ url('assets/front/js/sticky_sidebar.min.js') }}"></script>

        <script>
            // Sticky sidebar

            $('#sidebar_fixed').theiaStickySidebar({
                minWidth: 991,
                updateSidebarHeight: false,
                additionalMarginTop: 90
            });
        </script>

        <script>
            document.querySelectorAll('.product-card').forEach(card => {
                const endDateStr = card.querySelector('.offer-end').dataset.endDate;
                const countdownElem = card.querySelector('.countdown');

                const today = new Date();
                const endDate = new Date(endDateStr);

                // نحذف الوقت ونحسب الفرق بالأيام
                today.setHours(0, 0, 0, 0);
                endDate.setHours(0, 0, 0, 0);

                const diffTime = endDate - today;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                if (diffDays > 0) {
                    countdownElem.textContent = `متبقي ${diffDays} يوم`;
                } else if (diffDays === 0) {
                    countdownElem.textContent = "ينتهي اليوم!";
                } else {
                    countdownElem.textContent = "انتهى العرض";
                }
            });
        </script>
    @endsection
