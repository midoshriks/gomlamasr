<div class="container margin_60_35">
    <div class="main_title">
        <h2>{{ $title }}</h2>
    </div>
    <div class="owl-carousel owl-theme products_carousel">
        @foreach ($inventories as $inventory)
            <div class="item">
                <div class="grid_item">
                    {{-- <span class="ribbon new">{{__('New')}}</span> --}}
                    <figure>
                        <a href="{{ $inventory->new_route }}">
                            <img class="owl-lazy" src="{{ inventory_image($inventory) }}"
                                data-src="{{ inventory_image($inventory) }}" alt="">
                        </a>
                    </figure>
                    <a href="{{ $inventory->new_route }}">
                        <h3>{{ $inventory->product->name }}</h3>
                    </a>
                    <div class="price_box">
                        @if ($inventory->offer && $inventory->offer_valid)
                            <span
                                class="new_price">{{ formated_price($inventory->offer + $inventory->commissionSubtotal) }}</span>
                            <span class="old_price">{{ formated_price($inventory->price) }}</span>
                        @else
                            <span class="new_price">{{ formated_price($inventory->new_price) }}</span>
                        @endif
                    </div>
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
    <!-- /products_carousel -->
</div>
