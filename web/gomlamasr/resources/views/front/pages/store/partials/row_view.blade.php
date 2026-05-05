
@foreach($products as $product)
    <div class="row row_item">
        <div class="col-sm-4">
            <figure>
                <a href="{{url('product/'.$product->slug)}}">
                    <img class="img-fluid lazy" data-src="{{product_image($product)}}">
                </a>
            </figure>
        </div>
        <div class="col-sm-8">
            @php
            $shop_name = (!empty($product->merchant['shop_name'])) ? ' ('.$product->merchant['shop_name'].')' : '';
            echo ($product->private) ? '<span class="product_private"><i class="ti-star" style="float:left"></i></span>' : '';
            @endphp
            <span class="product_storehouse">{{__('Storehouse '.$product->storehouse) . $shop_name }}</span>
            {{-- <div class="rating"><i class="icon-star voted"></i><i class="icon-star voted"></i><i class="icon-star voted"></i><i class="icon-star voted"></i><i class="icon-star"></i></div> --}}
            <div class="price_box">
                <a href="{{route('store_product', ['store_slug'=> Request::segment(1), 'slug'=>$product->slug])}}">
                    <h3>{{$product->name}}</h3>
                </a>
            </div>
            <div class="price_box">
                <span class="text-center">{{__('ProductID')}} : {{$product['ProductID']}}</span>
            </div>
            <div class="price_box">{{__('Cost price')}} :
                @if($product->offer && $product->offer_valid)
                    <span class="new_price">{{formated_price($product->offer + $product->commissionSubtotal)}}</span>
                    <span class="old_price">{{formated_price($product->price)}}</span>
                @else
                    <span class="new_price">{{formated_price($product->new_price)}}</span>
                @endif
            </div>
            <!-- <div class="price_box">
                <span class="text-center">{{__('Suggested commission')}} : {{formated_price($product['commission'])}}</span>
            </div> -->
            <div class="price_box" style="margin-bottom: 15px">
                <span class="text-center">{{__('Stock')}} : {{$product['stock']}}</span>
            </div>
            <a id="showProductDetails" style="position: absolute;right: 10px;bottom:0" data-url="{{route('ajax.productDetails',['id'=> $product->id,'store_slug'=> \request()->route('store_slug')])}}" class="btn btn-sm  tooltip-1 view_details" data-toggle="tooltip" data-placement="left" title="" data-original-title="{{__('View Details')}}">
                <i class="fa fa-eye"></i>
                <span>{{__('View Details')}}</span>
            </a>
            {{-- <ul>
                <li><a id="add_to_cart_{{$product->id}}" style="cursor: pointer;@if(session()->has('cart')&&in_array($product->id,session()->get('cart'))) background-color:red!important @endif"  href="{{url('add_to_cart/'.$product->id)}}" class="btn_1 add_to_cart">{{__('Add to cart')}}</a></li>
                <li><a style="cursor:pointer;" href="{{url('add_to_favourite/'.$product->id)}}" class="btn_1 gray tooltip-1 add_to_favourite" data-toggle="tooltip" data-placement="top" title="Add to favorites">
                    <i class="ti-heart"@if(session()->has('favourite')&&in_array($product->id,session()->get('favourite'))) style="color:red" @endif></i><span>{{__('Add to favorites')}}</span></a>
                </li>
            </ul> --}}
        </div>
    </div>
@endforeach


@section('scripts')
	<script>
		$('.add_to_favourite_product').on('click',function(e){
            e.preventDefault();
            el=$(this);
            url=$(this).attr('destinationurl');

            $.ajax({
                type:"post",
                url:url,
                data:{_token:"{{csrf_token()}}"},
                success:function(status)
                {
                    if(status==200)
                    {
                        el.css({'color':'red'});
                        toastr_success("{{__('product added to favourites successfully')}}");
                    }
                    else{
                        el.css({'color':'#004dda'});
                        toastr_success("{{__('product deleted favourites successfully')}}");
                    }
                }
            });

            return false;
        });

	</script>
@endsection
