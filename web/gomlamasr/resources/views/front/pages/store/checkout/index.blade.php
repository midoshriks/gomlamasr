@extends('front.store_layout')
@section('title')
    {{ __('Checkout') }}
@endsection
@section('css')
    <link href="{{ url('assets/front/css/cart.css') }}" rel="stylesheet">
    <link href="{{ url('assets/front/css/checkout.css') }}" rel="stylesheet">
    <link href="{{ url('assets/front/css/product_page.css') }}" rel="stylesheet">
@endsection
@section('content')
    <main class="bg_gray">
        <div class="container margin_30">
            <div class="page_header">
                <div class="breadcrumbs">
                    <ul>
                        <li><a
                                href="{{ route('store.main', ['store_slug' => Request::segment(1)]) }}">{{ __('Home') }}</a>
                        </li>
                        <li>{{ __('Cart') }}</li>
                    </ul>
                </div>
                <h1>{{ __('Checkout') }}</h1>
            </div>

            <form action="{{ route('store_checkout.submit', ['store_slug' => Request::segment(1)]) }}" method="POST"
                id="checkout_form">
                @csrf
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th width="30%">{{ __('Product') }}</th>
                                <th width="30%">{{ __('Description') }}</th>
                                <th width="10%">{{ __('Price') }}</th>
                                <th width="10%">{{ __('Quantity') }}</th>
                                <th width="10%">{{ __('Total') }}</th>
                                <th width="10%"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($inventories) > 0)
                                @foreach ($cart_products as $key => $cart_product)
                                    @php
                                        $inventory = $inventories
                                            ->filter(fn($item) => $item->id == $cart_product['id'])
                                            ->first();
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="thumb_cart">
                                                @if ($cart_product['image'])
                                                    <img class="img-fluid lazy" data-src="{{ $cart_product['image'] }}"
                                                        src="{{ $cart_product['image'] }}">
                                                @endif

                                            </div>
                                            <span class="item_cart">{{ $cart_product['name'] }}</span>
                                            <input type="hidden" name="product[{{ $key }}][product_id]"
                                                value="{{ $inventory->id }}">
                                            <input hidden class="product_weight"
                                                data-single-weight="{{ $cart_product['weight'] }}"
                                                value="{{ $cart_product['weight'] * $cart_product['quantity'] }}">
                                                <input type="hidden" name="product[{{ $key }}][max_quantity]" class="maxQty"
                                                    value="{{ $cart_product['max_quantity'] }}">
                                        </td>
                                        <td>
                                            <ul>
                                                @if (count($inventory->attributes) > 0)
                                                    @foreach ($inventory->attributes as $i => $attribute)
                                                        <li>
                                                            {{ $attribute->name }}:
                                                            @foreach ($attribute->attribute_inventory_options($attribute->attribute_inventory_id) as $option)
                                                                @if (@$option->id == @$cart_product['attributes'][$i]['value'])
                                                                    {{ $option->name }}
                                                                    <input type="hidden"
                                                                        name="product[{{ $key }}][option][]"
                                                                        value="{{ $option->attribute_inventory_option_id }}">
                                                                @endif
                                                            @endforeach
                                                        </li>
                                                    @endforeach
                                                @endif
                                            </ul>
                                        </td>
                                        <td>
                                            {{ formated_price($cart_product['price']) }}
                                            <span class="price" style="display:none">{{ $cart_product['price'] }}</span>
                                        </td>
                                        <td>
                                            <div class="quantity-wrapper d-flex align-items-center">
                                                <button type="button" class="btn btn-sm btn-light qty-minus"
                                                    data-key="{{ $key }}">-</button>
                                                <input type="number" min="1"
                                                    class="form-control text-center quantity-input" readonly style="background-color: #ffffff !important;"
                                                    name="product[{{ $key }}][quantity]"
                                                    value="{{ $cart_product['quantity'] }}" style="width:70px;">
                                                <button type="button" class="btn btn-sm btn-light qty-plus"
                                                    data-key="{{ $key }}">+</button>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="line-total">{{ formated_price($cart_product['price'] * $cart_product['quantity']) }}</span>
                                        </td>
                                        <td>
                                            <i class="fa fa-trash delete_product" data-id="{{ $key }}"
                                                style="color:red;cursor:pointer"></i>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="empty_cart">
                                    <td colspan="6" class="text-center">{{ __('Cart empty') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="row checkout_row">
                    <div class="col-lg-6 col-md-6">
                        <div class="step last">
                            <h3>{{ __('Customer info') }}</h3>
                            <div class="box_general summary">
                                <div class="tab-pane fade show active rtl">
                                    <p class="text-info">في حالة الشراء من قبل يرجى كتابة رقم الهاتف المسجل لدينا </p>
                                    <div class="form-group">
                                        <input type="text" id="get_customer" class="form-control"
                                            placeholder="{{ __('Phone') }}" inputmode="numeric"
                                            oninput="convertToEnglishNumbers(this)">
                                        <span class="loading" style="display: none">
                                            <i class="fa fa-solid fa-spinner"
                                                style="animation: fa-spin 2s infinite linear"></i>
                                        </span>
                                        <span class="notfound text-danger" style="display: none">هذا الرقم غير مسجل</span>
                                        <span class="notfound text-success" style="display: none"></span>
                                        <input type="hidden" id="selected_city_id">
                                    </div>
                                </div>
                            </div>

                            <p>
                                <button class="btn btn-primary open-form" type="button" data-toggle="collapse"
                                    data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">أول
                                    تجربة شراء مع جملة مصر</button>
                            </p>
                            <div class="collapse" id="collapseExample">
                                <div class="box_general summary">
                                    <div class="tab-pane fade show active rtl">
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="{{ __('Name') }}"
                                                name="name" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="{{ __('Phone') }}"
                                                name="phone" inputmode="numeric"
                                                oninput="convertToEnglishNumbers(this)" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control"
                                                placeholder="{{ __('Alternative Phone') }}" name="phone_2" required
                                                inputmode="numeric" oninput="convertToEnglishNumbers(this)">
                                        </div>
                                        <div class="form-group">
                                            <select name="state_id" class="form-control select2" id="state" required>
                                                <option disabled selected value="">{{ __('Select state') }}</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <select name="city_id" class="form-control select2" id="city" required>
                                                <option disabled selected value="">{{ __('Select state first') }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="{{ __('Street') }}"
                                                name="street" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="{{ __('House') }}"
                                                name="home" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="{{ __('Flat') }}"
                                                name="flat" required>
                                        </div>
                                        <div class="form-group">
                                            <textarea name="note" id="note" cols="30" rows="5" placeholder="{{ __('notes') }}"
                                                class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6">
                        <div class="step last">
                            <h3>{{ __('Order summary') }}</h3>
                            <div class="box_general summary">
                                <ul>
                                    <li class="clearfix"><em><strong>{{ __('Subtotal') }}</strong></em> <span
                                            id="subtotal"></span></li>
                                    <li class="clearfix"><em><strong>{{ __('Shipping') }}</strong></em> <span
                                            class="shipping">{{ formated_price(0) }}</span></li>
                                    <li class="clearfix"><em><strong>{{ __('Overweight Total Price') }}</strong></em>
                                        <span class="overweight_total_price">{{ formated_price(0) }}</span></li>
                                    <input type="number" style="display:none" class="shipping_calculate"
                                        value="0">
                                </ul>
                                <div class="total clearfix"><span id="total_text">{{ __('Total') }}</span> <span
                                        id="total"></span></div>
                                <input type="submit" class="btn_1 full-width checkout-btn"
                                    value="{{ __('Confirm Order') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
@endsection

@section('scripts')
    @include('front.pages.store.checkout.checkout_js')
@endsection
