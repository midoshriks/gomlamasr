<script>
  $(document).ready(function(){
    $('#city').on('select2:select',function(e){

      id=$(this).val();

      $.ajax({
          url:"{{url('get_cities')}}"+'/'+id,
          success:function(data){
            $('#shipping').val(data.price);
            $(document).ajaxStop(function(){
              $('#city').val(id).trigger('change');
            });
          }
      });
  });
  
  $('#city').select2({width:'100%'});  

  $('#state').change(function(){
        state_id=$(this).val();
        $.ajax({
            url:"{{url('get_cities')}}"+'/'+state_id,
            success:function(data)
            {
                var html="";
                html+=`<option selected disabled>{{__('Select city')}}</option>`;
                for(i=0;i<data.length;i++)
                {
                    html+=`<option value="`+data[i].id+`">`+data[i].name+`</option>`;

                }
                $('#city').html(html);
            }
        });
  }); 
        
  $('#status').select2({width:"100%"});
  $('#status').val('{{$order->status}}').trigger('change');
  $('#state').select2({width:"100%"});
  $('#state').val('{{$order->customer->state_id}}').trigger('change');
  $('#brand').select2({width:"100%"});
  $('#brand').val('{{$order->user->brand}}').trigger('change');
  $(document).ajaxStop(function(){
    $('#city').val('{{$order->customer->city_id}}').trigger('change');
  });

  $('#product_quantity').keyup(function(){
     qty=$(this).val();
     subtotal=$('#product_price').val()*qty;
     total_commission=$('#product_commission').val()*qty;

     $('#product_subtotal').val(subtotal);
     $('#product_total_commission').val(total_commission);
  });

  $('#product_commission').keyup(function(){
    commission=$(this).val();
    qty=$('#product_quantity').val();
    total_commission=commission*qty;

    $('#product_total_commission').val(total_commission);
  });


  $('#create_product').select2({ 
    width:'100%',
    ajax: {
        url: '{{url("admin/getAllInventories")}}',
        dataType: "json",
        type: "GET",
        data: function (params) {

          var queryParameters = {
            term: params.term
          }
            return queryParameters;
        },
        processResults: function (data) {
            return {
                results: $.map(data, function (item) {
                    console.log(item);
                    
                    return {
                        text: item.name + ' ( ' + item.merchant.name + ' )',
                        id: item.id
                    }
                })
            };
        }
    }
  });


  $('#create_product').on('select2:select',function(e){
    data=e.params.data;
    $.ajax({
      url:'{{url("admin/inventories/getInventorie/")}}'+'/'+data.id,
      success:function(data)
      {
        qty=$('#create_product_quantity').val();

        $('#create_product_price').val(data.price);
        $('#create_product_subtotal').val(qty*data.price);
        $('#create_product_commission').val(data.store_commission);
        $('#create_product_total_commission').val(data.store_commission*qty);
      }
    })
  });

  $('#create_product_quantity').keyup(function(){
    qty=$(this).val();
    subtotal=$('#create_product_price').val()*qty;
    total_commission=$('#create_product_commission').val()*qty;

    $('#create_product_subtotal').val(subtotal);
    $('#create_product_total_commission').val(total_commission);
  });

  $('#create_product_commission').keyup(function(){
    commission=$(this).val();
    qty=$('#create_product_quantity').val();
    total_commission=commission*qty;

    $('#create_product_total_commission').val(total_commission);
  });
  
  $('#order_form').validate();
  $('#create_order_product_form').validate();
  $('#order_product_form').validate();
 
});

  function delete_order_product(id)
  {
    var confirm=window.confirm('{{__("Are you sure to delete this record?")}}');
    if(confirm)
    {
        $('#delete-'+id).submit();
    }
    else{
        return false;
    }

  }

  function edit_order_product(id)
  {
    $.ajax({
        url:'{{url("admin/orders/get_order_product/")}}/'+id,
        success:function(product)
        {
            $('#order_product_form').attr('action','{{url("admin/orders/update_product")}}'+'/'+product.id);
            $('#product_name').val(product.product.name);
            $('#product_quantity').val(product.quantity);
            $('#product_price').val(product.price);
            $('#product_commission').val(product.commission);
            $('#product_total_commission').val(product.total_commission);
            $('#product_subtotal').val(product.subtotal);
        
            $('#order_product').modal('show');
           
        }
    });
    
  }

  function create_order_product()
  {
    $('#create_product_quantity').val(1);
    $('#create_order_product').modal('show');
  }

 
  

  

  
</script>