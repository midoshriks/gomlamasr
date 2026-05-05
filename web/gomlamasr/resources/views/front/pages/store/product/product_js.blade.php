<script>
$(document).ready(function(){

});


var current_storehouse = '';
var merchant_id = 0;
var merchant_shop_name = '';

function add_new_product()
{
    //validate new product
    $('#product_form').validate({
        errorPlacement: function (error, element) {
            if(element.attr("type") == "radio")
            {
                error.insertBefore($(element).parent().parent());
            }
            else{
                error.insertAfter($(element));
            }
            console.log('$(element)' , $(element));
        }
    });

    // if(current_storehouse != '' && current_storehouse != $('#storehouse').data().value){
    //     toastr_error("{{__('All items in the basket must be from a main or private store')}}");
    //     return false;
    // }

    // if(current_storehouse == 'private' && merchant_id != '' && merchant_id != $('.merchant_data').data("merchantid")){
    //     toastr_error("{{__('The invoice must be completed from a special store: ') }}" + merchant_shop_name);
    //     return false;
    // }
    // merchant_id = $('#merchant_data').data("merchant_id");
    // merchant_shop_name = $('#merchant_data').data("merchant_shop_name");

    // console.log('merchant_id' , merchant_id , merchant_shop_name);
    // console.log('$(#add_product_form)' , $('#add_product_form'));

    valid=$('#product_form').valid();
    if(!valid)
    {
        return false;
    }

    current_storehouse = $('#storehouse').data().value;

    el=$(this);
    url= "{{ url('add_to_cart/'.$product->id) }}";
    $.ajax({
        type:"post",
        url:url,
        data:{
            _token : "{{csrf_token()}}",
            quantity:$("#quantity").val(),
            attributes : $('form').serializeArray(),
        },
        success:function(data)
        {
            console.log(data);
            if(data.status==false){
                toastr_error(data.message);
            }else{
                toastr_success(data.message);
                update_cart(data.cart);

                @if(session()->get('view')=="row")
                    el.css({"background-color":"red"});
                @else
                    el.css({"background-color":"red"});
                @endif
            }
        }
    });

}

function update_cart(cart){
    //  console.log('lllll' , cart);
    $("#globalCartItemCount").html(cart).removeClass('d-none');
}

</script>
