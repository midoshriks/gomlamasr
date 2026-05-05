<div class="modal-header">
    <h5>{{$product->name}}</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <div class="row small-gutters">
        <div class="col-md-6">
            <div class="prod_info rtl">
                <h1 id="product_name">{{$product->name}}</h1>
                <input type="hidden" id="product_image" value="{{product_image($product)}}">
                <input type="hidden" id="product_id" value="{{$product->id}}">

                <div class="prod_options">
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__("ProductID")}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{$product['ProductID']}}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__("Brand")}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            @if(!empty($product['brand']))
                                {{$product->brand['name']}}
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__("Shop name")}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{$product->merchant['shop_name']}}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__("Serial number")}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{$product->serial_number}}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__('Stock')}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{$product->stock}}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__('Weight')}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{$product->weight}}
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__('Cost price')}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            @if($product->offer && $product->offer_valid)
                                <span class="new_price"
                                      id="price">{{formated_price($product->offer + $product->commissionSubtotal)}}</span>
                                <span
                                    class="old_price">{{formated_price($product->price)}}</span>
                            @else
                                <span class="new_price"> {{formated_price($product->the_price() + $product->store_commission())}}</span>
                            @endif
                        </div>
                    </div>
{{--                    <div class="row">--}}
{{--                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__('Suggested commission')}}</strong></label>--}}
{{--                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">--}}
{{--                            {{formated_price($product->commission)}}--}}
{{--                        </div>--}}
{{--                    </div>--}}
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__('Storehouse')}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            {{__('Storehouse ' .$product->storehouse)}}
                        </div>
                        <span id="storehouse" class="storehouse hide" data-value="{{$product->storehouse}}"></span>
                        <span id="merchant_data" class="merchant_data hide"
                              data-merchant_id="{{$product->merchant['id']}}"
                              data-merchant_shop_name="{{$product->merchant['shop_name']}}"></span>
                    </div>
                    <div class="row">
                        <label
                            class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>{{__('Product Description')}}</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6" id="product_description">
                            {{$product->description}}
                        </div>
                    </div>
                </div>
            </div>

        </div>'
        <div class="col-md-5">
            <figure>
                <a href="{{route('product',$product->slug)}}">
                    <img class="img-fluid lazy" data-src="{{product_image($product)}}" src="{{product_image($product)}}">
                </a>
            </figure>
        </div>
    </div>
</div>
