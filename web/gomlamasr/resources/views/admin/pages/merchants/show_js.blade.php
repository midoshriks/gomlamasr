<script>

    $(document).ready(function(){
        // $('#state').select2({'width':'100%'});
        // $('#city').select2({'width':'100%'});
        // $('#status').select2({'width':'100%'});
    });

    function edit_status(order)
    {
        order=JSON.parse(order);
        $('#status').val(order.status).trigger('change');
        $('#status_form').attr('action','{{url("admin/orders/changeStatus")}}'+'/'+order.id);

    }

    function change_status(id)
    {
        $.ajax({
            url:`{{url('admin/merchants/changeStatus/')}}`+`/`+id,
            success:function()
            {
                toastr_success('{{ trans("status changed successfully") }}');
            }
        });
    }

    function edit_merchant(id)
    {
        $.ajax({
            url:'{{url("admin/getMerchant/")}}'+'/'+id,
            success:function(merchant)
            {
                $('label.error').hide();

                $('.merchant_form').removeData('validator');

                $('.merchant_form').validate({
                        rules:{
                            name:{
                                required:true,
                            },
                            shop_name:{
                                required:true,
                            },
                            email:{
                                required:true,
                                email:true,
                            },
                            state_id:{
                            required:true,
                            },
                            city_id:{
                            required:true,
                            },
                            phone:{
                            required:true,
                            },
                            address:{
                            required:true,
                            },
                            password_confirmation:{
                                equalTo:'#password',
                            }

                        }
                    });

                $('#name').val(merchant.name);
                $('#shop_name').val(merchant.shop_name);
                $('#email').val(merchant.email);
                $('#merchant_id').val(merchant.id);
                $('#phone').val(merchant.phone);
                $('#address').val(merchant.address);
                // $('#brand').val(merchant.brand);
                $('#note').val(merchant.note);
                $('#facebook_link').val(merchant.facebook_link);
                $('#telegram_link').val(merchant.telegram_link);
                $('#state').val(merchant.state_id).trigger('change');
                $(document).ajaxStop(function(){
                    $('#city').val(merchant.city_id).trigger('change');
                });
                $('#password').val('');
                $('#password_confirmation').val('');
                $('.merchant_form').attr('action',`{{url('admin/merchants/')}}`+`/`+merchant.id);
                $('#action').html(`@method('put')`);

                $('input').removeClass('error');

                $('#merchant_modal').modal('show');

            }
        });
    }


    $('.merchant_form').validate({
            rules:{
                name:{
                    required:true,
                },
                shop_name:{
                    required:true,
                },
                email:{
                    required:true,
                    email:true,
                },
                state_id:{
                  required:true,
                },
                city_id:{
                  required:true,
                },
                phone:{
                   required:true,
                },
                address:{
                   required:true,
                },
                password_confirmation:{
                    equalTo:'#password',
                }

            }
        });
    // $('#state').change(function(){
    //     console.log('yess');
    //     state_id=$(this).val();
    //     $.ajax({
    //       url:"{{url('get_cities')}}"+'/'+state_id,
    //       success:function(data)
    //       {
    //           var html="";
    //           html+=`<option selected disabled>{{__('Select city')}}</option>`;
    //           for(i=0;i<data.length;i++)
    //           {
    //               html+=`<option value="`+data[i].id+`">`+data[i].name+`</option>`;

    //           }
    //           $('#city').html(html);
    //           $('#city').select2({width:'100%'});

    //       }

    //   });
    // });



</script>
