
<script>

function update_cart(cart) {
        $("#globalCartItemCount").html(cart).removeClass('d-none');
    }

    $(document).ready(function() {
        var QtyInput = (function() {
            var $qtyInputs = $(".qty-input");

            if (!$qtyInputs.length) {
                return;
            }



            $(".product-qty").change(function() {
                var $this = $(this);
                var $minusBtn = $this.siblings(".qty-count--minus");
                var $addBtn = $this.siblings(".qty-count--add");
                var qty = parseInt($this.val());
                var qtyMin = parseInt($this.attr("min"));
                var qtyMax = parseInt($this.attr("max"));

                if (isNaN(qty) || qty <= qtyMin) {
                    $this.val(qtyMin);
                    $minusBtn.attr("disabled", true);
                } else {
                    $minusBtn.attr("disabled", false);

                    if (qty >= qtyMax) {
                        $this.val(qtyMax);
                        $addBtn.attr('disabled', true);
                    } else {
                        $this.val(qty);
                        $addBtn.attr('disabled', false);
                    }
                }
            });

            $(".qty-count").click(function() {
                var operator = this.dataset.action;
                var $this = $(this);
                var $input = $this.siblings(".product-qty");
                var qty = parseInt($input.val());
                var qtyMin = parseInt($input.attr("min"));
                var qtyMax = parseInt($input.attr("max"));

                if (operator == "add") {
                    qty += 1;
                    if (qty >= qtyMin + 1) {
                        $this.siblings(".qty-count--minus").attr("disabled", false);
                    }

                    if (qty >= qtyMax) {
                        $this.attr("disabled", true);
                    }
                } else {
                    qty = qty <= qtyMin ? qtyMin : (qty -= 1);

                    if (qty == qtyMin) {
                        $this.attr("disabled", true);
                    }

                    if (qty < qtyMax) {
                        $this.siblings(".qty-count--add").attr("disabled", false);
                    }
                }

                $input.val(qty);
            });
        })();

        $('.selectOption').change(function() {
            max_stock = -1;
            $(".selectOption").each(function() {
                $stock = $(this).find(":selected").data('stock');
                console.log($stock);
                if ($stock < max_stock || max_stock == -1) {
                    max_stock = $stock;
                }
            })
            $('#quantity').attr('max', max_stock);
        })

    });
    
    $(document).ready(function(){

        //toastrs

        toastr.options = {
                "debug": false,
                "positionClass": "toast-bottom-left",
                "onclick": null,
                "fadeIn": 300,
                "fadeOut": 1000,
                "timeOut": 5000,
                "extendedTimeOut": 1000
            }

        @if(Session::has('success'))
                toastr.success('{{ Session::get("success") }}','{{ trans("Success") }}');
        @endif

        @if(Session::has('failed')||session()->has('errors'))
            toastr.error('{{ Session::get("failed") }}','{{ trans("Failed") }}');
        @endif

        //add to cart

        $('.add_to_cart').click(function(){

            el=$(this);
            url=$(this).attr('href');
            $.ajax({
                type:"post",
                url:url,
                data:{_token:"{{csrf_token()}}"},
                success:function(data)
                {
                    if(data==403)
                    {
                        toastr_error("{{__('product already in cart')}}");
                    }
                    else if(data==500)
                    {
                        toastr_error("{{__('product not available in stock')}}");
                    }
                    else{
                        @if(session()->get('view')=="row")
                            el.css("background-color","red");
                        @else
                            el.css("color","red");
                        @endif
                        toastr_success("{{__('product added to cart successfully')}}");
                        change_cart();
                    }
                }
            });



            return false;

        });

        //delete from cart

        $(document).on('click','.delete_cart_item',function(e){
            e.preventDefault();
            el=$(this);
            url=$(this).attr('href');
            id=$(this).attr('href').split('/')[4];
            $.ajax({
                type:"post",
                url:url,
                data:{_token:"{{csrf_token()}}"},
                success:function(data)
                {
                    console.log('ahmed');
                    $("#globalCartItemCount").html(data[0]);
                    toastr_success("{{__('product deleted from cart successfully')}}");
                    $('.cart_item_'+id).remove();
                    if(data[0]==0)
                    {
                        $('.checkout-btn').hide();
                        count_head=$('thead tr th').length;
                        $('.cart-list tbody').append(`<tr>
                                        <td colspan="`+count_head+`" class="text-center">{{__('Cart empty')}}</td>
                                    </tr>`);
                    }
                    else{
                        $('.checkout-btn').show();
                    }
                    $('#header_count_cart').text(data[0]);
                    $('.header_total_cart').text(data[1]);
                    @if(session()->get('view')=="row")
                        $('#add_to_cart_'+id).css("background-color","blue");
                    @else
                        $('#add_to_cart_'+id).css("color","black");
                    @endif

                    if(location.href=="{{route('checkout')}}")
                    {
                        calculate_checkout();
                    }
                    // $('#add_to_cart_'+id).css({"color":"black"});
                }
            });

        });


        //add to favourite

        $('.add_to_favourite').click(function(){

            el=$(this);
            url=$(this).attr('href');
            $.ajax({
                type:"post",
                url:url,
                data:{_token:"{{csrf_token()}}"},
                success:function(status)
                {
                    if(status==200)
                    {
                        el.find('.ti-heart').css({'color':'red'});
                        toastr_success("{{__('product added to favourites successfully')}}");
                    }
                    else{
                        el.find('.ti-heart').css({'color':'black'});
                        toastr_success("{{__('product deleted favourites successfully')}}");
                    }
                }
            });

            return false;

        });



        //filters

        @if(request()->has('categories'))
           @foreach(request()->categories as $category)
                $('.category_filter input[value={{$category}}]').attr('checked',true);
           @endforeach
        @endif
        @if(request()->has('brands'))
            @foreach(request()->brands as $brand)
                $('.brand_filter input[value={{$brand}}]').attr('checked',true);
            @endforeach
        @endif
        @if(request()->has('prices'))
            @foreach(request()->prices as $price)
                $('.price_filter input[value={{$price}}]').attr('checked',true);
            @endforeach
        @endif

        //reset filters
        $('.reset_filter').click(function(){
           $('#filter_form input[type=checkbox]').attr('checked',false);
           $('#filter_form').submit();
        });


        $('.search_products').autocomplete({
            // minChars: 1,
            source: function(request, response) {
                $.ajax({
                    type: 'get',
                    dataType: 'json',
                    url: "{{route('ajax.search')}}",
                    data: {request},
                    success: function(data) {
                        console.log(data.length);
                        response( $.map( data, function( item ) {
                            return {label:item.name,value:item.name}
                        }));
                    }
                });
            },
        });

    });

    // $(window).on('load',function(){
    //     $('.preloader').hide();
    //     $('.loader').hide();
    // });

    // $(document).ajaxStart(function() {
    //     $('.preloader').show();
    //     $('.loader').show();
    // });

    // $(document).ajaxStop(function() {
    //     $('.preloader').hide();
    //     $('.loader').hide();
    // });

    function toastr_success(message)
    {
        toastr.success(message,'{{ __("Success") }}');
    }

    function toastr_error(message)
    {
        toastr.error(message,'{{ __("Failed") }}');
    }

    function change_cart()
    {
        $.ajax({
            url:"{{url('getCartHtml')}}",
            success:function(html)
            {
                $('.dropdown-cart').html(html);
            }
        });
    }

    function formated_price(price)
    {
        price=parseFloat(price);

        price=price.toFixed(2);

        @if(app()->getLocale()=='ar')

           var id= ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
            return price.replace(/[0-9]/g, function(w){
                return id[+w]
            })+' جنيه';

        @else
            return price+' £';
        @endif

    }



    // function delete_cart_item(el,id)
    // {
    //     $.ajax({
    //         type:"post",
    //         url:'{{url("delete_cart_item/")}}'+'/'+id,
    //         data:{_token:"{{csrf_token()}}"},
    //         success:function(total_cart)
    //         {
    //             toastr_success("{{__('product deleted from cart successfully')}}");
    //             $(el).parent().remove();
    //             $('#header_total_cart').text(total_cart);
    //             // change_cart();
    //         }
    //     });

    // }

    $.ajaxSetup({    // token for ajax request
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function(){
        $(document).on('click','#showProductDetails',function (){
            event.preventDefault();
            var url = $(this).data('url');
            $('.modal').modal('show');
            $.ajax({
                url: url,
                beforeSend:function(){
                    $('.modal-content').html('<h1 class="text-center">{{__("Loading")}}...</h1>');
                },
                success:function(html)
                {
                    $('.modal-content').html(html.data);
                }
            });


        })
    })

</script>
