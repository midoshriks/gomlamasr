<div class="container margin_60_35">
        <div class="main_title">
            <h2>{{$title}}</h2>
        </div>
        <div class="owl-carousel owl-theme products_carousel">
            @foreach($products as $product)
            <div class="item">
                <div class="grid_item">
                    {{-- <span class="ribbon new">{{__('New')}}</span> --}}
                    <figure>
                        <a href="{{route('store_product',['store_slug'=> Request::segment(1), 'slug'=> $product->slug])}}">
                            <img class="owl-lazy" src="{{product_image($product)}}" data-src="{{product_image($product)}}" alt="">
                        </a>
                    </figure>
                    <a href="{{route('store_product', ['store_slug'=> Request::segment(1), 'slug'=>$product->slug])}}">
                        <h3>{{$product->name}}</h3>
                    </a>
                    <div class="price_box">
                        @if($product->offer && $product->offer_valid)
                            <span class="new_price">{{formated_price($product->offer)}}</span>
                            <span class="old_price">{{formated_price($product->price)}}</span>
                        @else
                            <span class="new_price">{{formated_price($product->new_price)}}</span>
                        @endif
                    </div>
                    {{-- <ul>
                        <li><a href="{{url('add_to_favourite/'.$product->id)}}" style="@if(session()->has('favourite')&&in_array($product->id,session()->get('favourite'))) color:red!important @endif" class="tooltip-1 add_to_favourite" data-toggle="tooltip" data-placement="left" title="" data-original-title="Add to favorites"><i class="ti-heart"></i><span>{{__('Add to favorites')}}</span></a></li>
                        <li><a id="add_to_cart_{{$product->id}}"  href="{{url('add_to_cart/'.$product->id)}}" class="tooltip-1 add_to_cart" data-toggle="tooltip" data-placement="left" title="" data-original-title="Add to cart">
                            <i class="ti-shopping-cart" @if(session()->has('cart')&&in_array($product->id,session()->get('cart'))) style="color:red" @endif></i> <span >{{__('Add to cart')}}</span></a>
                        </li>
                    </ul> --}}
                </div>
                <!-- /grid_item -->
            </div>
            @endforeach
        </div>
        <!-- /products_carousel -->
    </div>
