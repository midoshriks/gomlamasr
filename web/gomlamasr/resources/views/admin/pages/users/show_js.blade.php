<script>

    $(document).ready(function(){
        $('#state').select2({'width':'100%'});
        $('#city').select2({'width':'100%'});
        $('#status').select2({'width':'100%'});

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
            url:`{{url('admin/users/changeStatus/')}}`+`/`+id,
            success:function()
            {
                toastr_success('{{ trans("status changed successfully") }}');
            }
        });
    }

    function edit_user(id)
    {
        $.ajax({
            url:'{{url("admin/getUser/")}}'+'/'+id,
            success:function(user)
            {
                $('label.error').hide();

                $('.user_form').removeData('validator');

                $('.user_form').validate({
                        rules:{
                            name:{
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

                $('#name').val(user.name);
                $('#email').val(user.email);
                $('#user_id').val(user.id);
                $('#phone').val(user.phone);
                $('#address').val(user.address);
                $('#brand').val(user.brand);
                $('#note').val(user.note);
                $('#facebook_link').val(user.facebook_link);
                $('#telegram_link').val(user.telegram_link);

                $("input[name=store_active][value=" + user.store_active + "]").attr('checked', 'checked');
                $('#store_name_en').val(user.store_name_en);
                $('#store_address').val(user.store_address);
                $('#store_outlet').val(user.store_outlet);
                $('#pickup_points').val(user.pickup_points);
                $('#store_commission').val(user.store_commission);
                $('#meta_title').val(user.meta_title);
                $('#meta_description').val(user.meta_description);
                $('#whatsapp_link').val(user.whatsapp_link);


                $('#state').val(user.state_id).trigger('change');
                $(document).ajaxStop(function(){
                    $('#city').val(user.city_id).trigger('change');
                });
                $('#password').val('');
                $('#password_confirmation').val('');
                $('.user_form').attr('action',`{{url('admin/users/')}}`+`/`+user.id);
                $('#action').html(`@method('put')`);

                $('input').removeClass('error');

                $('#user_modal').modal('show');

            }
        });
    }


    $('.user_form').validate({
        rules:{
            name:{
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




</script>
