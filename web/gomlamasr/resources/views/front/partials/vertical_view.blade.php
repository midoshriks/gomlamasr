<div class="row small-gutters">
    @foreach ($inventories as $inventory)
        {{-- @dd($inventory, $inventory->private); --}}
        <div class="col-6 col-md-4">
            <div class="grid_item">
                @php
                    $shop_name = !empty($inventory->merchant['shop_name'])
                        ? ' (' . $inventory->merchant['shop_name'] . ')'
                        : '';
                    echo $inventory->private
                        ? '<span class="product_private"><i class="ti-star" style="float:left"></i></span>'
                        : '';
                @endphp
                @if (!auth()->user())
                    <a
                        href="/{{ Request::segment(1) . '/storehouse/' . $inventory->storehouse . '/' . $inventory->merchant['id'] }}">
                        <span
                            class="product_storehouse">{{ __('Storehouse ' . $inventory->storehouse) . $shop_name }}</span>
                    </a>
                @else
                    <a href="/{{ 'storehouse/' . $inventory->storehouse . '/' . $inventory->merchant['id'] }}">
                        <span
                            class="product_storehouse">{{ __('Storehouse ' . $inventory->storehouse) . $shop_name }}</span>
                    </a>
                @endif
                {{-- @dd($inventory) 20250529 --}}
                <span class="product_type"> {{ $inventory->type_inventory }} </span>
                {{-- <span class="product_type"> {{ $inventory->product->type }} </span> --}}
                <span class="product_add_to_favourite">
                    <a href="javascript:void(0);" destinationurl="{{ url('add_to_favourite/' . $inventory->id) }}"
                        class="add_to_favourite_product"
                        style="@if (session()->has('favourite') && in_array($inventory->id, session()->get('favourite'))) color:red; @endif ;"><i class="ti-heart"
                            style="float:left"></i></a></span>


                <figure class="vertical-product-firgure">
                    <div class="addToCart">
                        <div class="qty-input">
                            <div class="quantity">
                                <button class="qty-count qty-count--minus" data-action="minus" type="button">-</button>
                                <input class="product-qty" data-id="{{ $inventory->id }}" type="number" id="quantity"
                                    step="1" class="form-control" name="quantity" min="1"
                                    max="{{ $inventory->stock }}" value="1" required>
                                <button class="qty-count qty-count--add" data-action="add" type="button">+</button>
                            </div>
                            <div class="add-now add_immediate_product">
                                إضافة الان
                            </div>
                        </div>
                        @if (session('has_store'))
                            @if ($inventory->attributes->count() == 0)
                                <div class="add-to-cart">
                                    <button type="button" class="btn_1 ">
                                        <i class="ti-shopping-cart" style="float:left"></i>{{ __('Add to cart') }}
                                    </button>
                                </div>
                            @else
                                <div class="add-to-cart redirect">
                                    <a class="button btn_1" href="{{ $inventory->new_route }}">
                                        إختيار المواصفات
                                    </a>
                                </div>
                            @endIf
                        @endif
                    </div>
                    <a href="{{ $inventory->new_route }}">
                        <img class="img-fluid lazy" data-src="{{ inventory_image($inventory) }}">
                    </a>
                </figure>

                <div class="price_box">
                    <a href="{{ $inventory->new_route }}">
                        <h3>{{ $inventory->product->name }}</h3>
                    </a>
                </div>
                <div class="price_box">
                    <span class="text-center">{{ __('ProductID') }} : {{ $inventory['InventoryId'] }}</span>
                </div>
                <div class="price_box">{{ __('Cost price') }} :

                    @if ($inventory->offer && $inventory->offer_valid)
                        <span class="new_price">{{ formated_price($inventory->new_price) }}</span>
                        <span
                            class="old_price">{{ formated_price($inventory->price + $inventory->price_product_commission() + $inventory->price_store_commission()) }}</span>
                    @else
                        <span class="new_price">{{ formated_price($inventory->new_price) }}</span>
                    @endif
                </div>
                <div class="price_box" style="margin-bottom: 15px">
                    <span class="text-center">{{ __('Stock') }} : {{ $inventory['stock'] }}</span>
                </div>
                <a id="showProductDetails" style="position: absolute;right: 10px;bottom:0"
                    data-url="{{ route('ajax.productDetails', ['id' => $inventory->id, 'store_slug' => \request()->route('store_slug')]) }}"
                    class="btn btn-sm  tooltip-1 view_details" data-toggle="tooltip" data-placement="left"
                    title="" data-original-title="{{ __('View Details') }}">
                    <i class="fa fa-eye"></i>
                    <span>{{ __('View Details') }}</span>
                </a>
                {{-- <ul>
                        <li><a href="{{url('add_to_favourite/'.$inventory->id)}}" style="@if (session()->has('favourite') && in_array($inventory->id, session()->get('favourite'))) color:red!important @endif" class="tooltip-1 add_to_favourite" data-toggle="tooltip" data-placement="left" title="" data-original-title="Add to favorites"><i class="ti-heart"></i><span>{{__('Add to favorites')}}</span></a></li>
                        <li><a id="add_to_cart_{{$inventory->id}}"  href="{{url('add_to_cart/'.$inventory->id)}}" class="tooltip-1 add_to_cart" data-toggle="tooltip" data-placement="left" title="" data-original-title="Add to cart">
                            <i class="ti-shopping-cart" @if (session()->has('cart') && in_array($inventory->id, session()->get('cart'))) style="color:red" @endif></i> <span >{{__('Add to cart')}}</span></a>
                        </li>
                    </ul> --}}
            </div>
            <!-- /grid_item -->
        </div>
    @endforeach
</div>

@section('scripts')
    <script>
        $(document).ready(function() {
            $(".vertical-product-firgure").hover(function() {
                $(".addToCart").hide();
                $(this).find(".addToCart").show();
                $(this).find(".addToCart .add-to-cart").slideDown();
            });

            $(".vertical-product-firgure .add-to-cart").click(function() {
                if (!$(this).hasClass("redirect")) {
                    $(this).slideUp();
                    $(this).parent().find(".qty-input").css({
                        'display': 'flex'
                    });
                }
            });

            $('.add_immediate_product').click(function() {
                product = $(this).parents('.grid_item');
                quantity = product.find('.product-qty').val();
                max = product.find('.product-qty').attr('max');
                quantity = parseFloat(quantity);


                if (parseFloat(quantity) > parseFloat(max)) {
                    toastr_error('يجب ان تكون الكمية اقل من' + ' ' + max);
                    return false
                }

                product_id = product.find('.product-qty').data('id');
                attributes = new Array();
                object = {};
                object['name'] = 'quantity';
                object['value'] = quantity;
                attributes.push(object)

                url = "{{ url('add_to_cart/inventory') }}/" + product_id;
                $.ajax({
                    type: "post",
                    url: url,
                    data: {
                        _token: "{{ csrf_token() }}",
                        quantity: quantity,
                        attributes: attributes,
                    },
                    success: function(data) {
                        console.log(data);
                        if (data.status == false) {
                            toastr_error(data.message);
                        } else {
                            toastr_success(data.message);
                            update_cart(data.cart);

                            @if (session()->get('view') == 'row')
                                el.css({
                                    "background-color": "red"
                                });
                            @else
                                el.css({
                                    "background-color": "red"
                                });
                            @endif
                        }
                    }
                });
            })
        });

        $('.add_to_favourite_product').on('click', function(e) {
            e.preventDefault();
            el = $(this);
            url = $(this).attr('destinationurl');

            $.ajax({
                type: "post",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(status) {
                    if (status == 200) {
                        el.css({
                            'color': 'red'
                        });
                        toastr_success("{{ __('product added to favourites successfully') }}");
                    } else {
                        el.css({
                            'color': '#004dda'
                        });
                        toastr_success("{{ __('product deleted favourites successfully') }}");
                    }
                }
            });

            return false;
        });
    </script>
@endsection
