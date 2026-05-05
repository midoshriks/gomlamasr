<div class="modal-header">
    <h5>{{ $inventory->name }}</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <div class="row small-gutters">
        <div class="col-md-6">
            <div class="prod_info rtl">
                <h1 id="product_name">{{ $inventory->name }}</h1>
                <input type="hidden" id="product_image" value="{{ inventory_image($inventory) }}">
                <input type="hidden" id="product_id" value="{{ $inventory->id }}">

                <div class="prod_options">
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('ProductID') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{ $inventory['InventoryId'] }}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Brand') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            @if (!empty($inventory['brand']))
                                {{ $inventory->brand['name'] }}
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Shop name') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{ $inventory->merchant['shop_name'] }}
                        </div>
                    </div>
                    <div class="row">
                        <label
                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Serial number') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{ $inventory->serial_number }}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Stock') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{ $inventory->stock }}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Weight') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{ $inventory->weight }}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Cost price') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            @if ($inventory->offer && $inventory->offer_valid)
                                <span class="new_price">{{ formated_price($inventory->new_price) }}</span>
                                <span
                                    class="old_price">{{ formated_price($inventory->price + $inventory->price_product_commission() + $inventory->price_store_commission()) }}</span>
                            @else
                                <span class="new_price">{{ formated_price($inventory->new_price) }}</span>
                            @endif
                        </div>
                    </div>
                    {{--                    <div class="row"> --}}
                    {{--                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__('Suggested commission')}}</strong></label> --}}
                    {{--                        <div class="col-xl-7 col-lg-7 col-md-6 col-6"> --}}
                    {{--                            {{formated_price($inventory->commission)}} --}}
                    {{--                        </div> --}}
                    {{--                    </div> --}}
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Storehouse') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{ __('Storehouse ' . $inventory->storehouse) }}
                        </div>
                        <span id="storehouse" class="storehouse hide" data-value="{{ $inventory->storehouse }}"></span>
                        <span id="merchant_data" class="merchant_data hide"
                            data-merchant_id="{{ $inventory->merchant['id'] }}"
                            data-merchant_shop_name="{{ $inventory->merchant['shop_name'] }}"></span>
                    </div>
                    <div class="row">
                        <label
                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{ __('Product Description') }}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6" id="product_description">
                            {{ $inventory->product->description }}
                        </div>
                    </div>
                </div>
            </div>

        </div>'
        <div class="col-md-5">
            <figure>
                <a href="{{ $inventory->new_route }}">
                    <img class="img-fluid lazy" data-src="{{ inventory_image($inventory) }}"
                        src="{{ inventory_image($inventory) }}">
                </a>
            </figure>
        </div>
    </div>
</div>
