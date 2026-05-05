@extends('front.store_layout')

@section('css')
    <link href="{{ url('assets/front/css/product_page.css') }}" rel="stylesheet">
    <link href="{{ url('assets/front/css/checkout.css') }}" rel="stylesheet">
    @include('front.partials.location-css')
@endsection

@section('content')
    <main>
        <div class="container margin_30 rtl">
            <div class="row align-items-center">
                @include('front.partials.areas-dropdown')

                <div class="col-lg-{{ get_user() && get_user()->areas_active ? '9' : '12' }} col-md-12">
                    <div class="top_panel">
                        <div class="container header_panel">
                            <small>{{ __('What are you looking for?') }}</small>
                        </div>
                        <!-- /header_panel -->

                        <div class="container">
                            <div class="search-input">
                                <form action="{{ route('store_search', ['store_slug' => Request::segment(1)]) }}">
                                    <input type="text" placeholder="{{ __('Search here') }}" class="search_products"
                                        name="term"
                                        value="@if (request()->has('term')) {{ request()->term }} @endif" required>
                                    <button type="submit"><i class="ti-search"></i></button>
                                </form>
                            </div>
                        </div>
                        <!-- /related -->
                    </div>
                </div>
            </div>
            <!-- categories -->
            <div class="row">
                @php
                    $filtered = $categories_show->filter(fn($cat) => count($cat->subcategories) > 0);
                @endphp

                @if ($filtered->isEmpty())
                    <div class="col-12 text-center" style="padding: 50px;">
                        <i class="fa fa-folder-open-o" style="font-size: 50px; color: #ccc;"></i>
                        <h4 style="color: #999; margin-top: 15px;">لا توجد أقسام في هذا المتجر</h4>
                    </div>
                @else
                    @foreach ($filtered as $category)
                        <div class="col-12 col-md-3 col-xl-3">
                            <div class="box_general summary">
                                <div class="grid_item">
                                    <figure>
                                        <a
                                            href="{{ route('store_category', ['store_slug' => Request::segment(1), 'slug' => $category->slug]) }}">
                                            <img class="img-fluid lazy" src="{{ category_cover($category) }}"
                                                data-src="{{ category_cover($category) }}" alt="">
                                        </a>
                                    </figure>
                                    <div class="step">
                                        <h3><a href="{{ route('store_category', ['store_slug' => Request::segment(1), 'slug' => $category->slug]) }}"
                                                style="color:white">{{ $category->name }}</a></h3>
                                    </div>
                                </div>
                                <ul class="subcategories">
                                    @foreach ($category->subcategories as $subcategory)
                                        @if ($subcategory->slug)
                                            <li>
                                                <h6>
                                                    <a
                                                        href="{{ route('store_subcategory', ['store_slug' => Request::segment(1), 'slug' => $subcategory->slug]) }}">
                                                        <i class="fa fa-dot-circle-o" aria-hidden="true"></i>
                                                        {{ $subcategory->name }}
                                                    </a>
                                                </h6>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            {{-- <div class="row">
                @foreach ($categories_show as $category)
                    @if (count($category->subcategories) > 0)
                        <div class="col-12 col-md-3 col-xl-3">
                            <div class="box_general summary">
                                <div class="grid_item">
                                    <figure>
                                        <a
                                            href="{{ route('store_category', ['store_slug' => Request::segment(1), 'slug' => $category->slug]) }}">
                                            <img class="img-fluid lazy" src="{{ category_cover($category) }}"
                                                data-src="{{ category_cover($category) }}" alt="">
                                            <img class="img-fluid lazy" src="{{ category_cover($category) }}"
                                                data-src="{{ category_cover($category) }}" alt="">
                                        </a>
                                    </figure>
                                    <div class="step">
                                        <h3><a href="{{ route('store_category', ['store_slug' => Request::segment(1), 'slug' => $category->slug]) }}"
                                                style="color:white">{{ $category->name }}</a></h3>
                                    </div>
                                </div>
                                <ul class="subcategories">
                                    @foreach ($category->subcategories as $subcategory)
                                        <li>
                                            <h6> 
                                                <a href="{{ route('store_subcategory', ['store_slug' => Request::segment(1), 'slug' => $subcategory->slug]) }}">
                                                    <i class="fa fa-dot-circle-o" aria-hidden="true"></i>
                                                    {{ $subcategory->name }}
                                                </a>
                                            </h6>
                                        </li>
                                        
                                    @endforeach
                                </ul>
                            </div>
                            <!-- /grid_item -->
                        </div>
                    @endif
                @endforeach
            </div> --}}

            {{-- <div class="row">
                <div class="container margin_60_35">
                    <div class="row small-gutters categories_grid">
                        <div class="col-sm-12 col-md-12">
                            <div class="row small-gutters mt-md-0 mt-sm-2">
                                @foreach ($categories_show as $category)
                                    <div class="col-sm-4" style="margin-top: 20px;">
                                        <a
                                            href="{{ route('store_category', ['store_slug' => Request::segment(1), 'slug' => $category->slug]) }}">
                                            <img src="{{ category_cover($category) }}"
                                                data-src="{{ category_cover($category) }}" alt=""
                                                class="img-fluid lazy">
                                            <div class="wrapper">
                                                <h2>{{ $category->name }}</h2>
                                                <p>{{ count($category->category_products) }}</p>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!--/categories_grid-->
                </div>
            </div> --}}
        </div>
    </main>
@endsection



@section('scripts')
    @include('front.partials.location-js')
@endsection
