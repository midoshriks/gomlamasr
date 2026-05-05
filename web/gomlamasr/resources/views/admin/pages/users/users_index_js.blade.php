<script>
    $(document).ready(function() {

        // Event listener to the two range filtering inputs to redraw on input
        $('#status').change(function() {
            var search_text = $('#status').val();
            if (search_text) {
                table.columns(5)
                    .search(search_text, true, false)
                    .draw();
            } else {
                table.columns()
                    .search('')
                    .draw();

            }
        });

        $('#state').select2({
            'width': '100%'
        });

        $('#state').change(function() {
            state_id = $(this).val();
            $.ajax({
                url: "{{ url('get_cities') }}" + '/' + state_id,
                success: function(data) {
                    var html = "";

                    html += `<option selected disabled>{{ __('Select city') }}</option>`;

                    for (i = 0; i < data.length; i++) {
                        html += `<option value="` + data[i].id + `">` + data[i].name +
                            `</option>`;

                    }
                    $('#city').html(html);
                    $('#city').select2({
                        width: '100%'
                    });
                }
            });
        });

    });

    function change_status(id) {
        $.ajax({
            url: `{{ url('admin/users/changeStatus/') }}` + `/` + id,
            success: function() {
                toastr_success('{{ trans('status changed successfully') }}');
            }
        });
    }

    // @20250529
    function can_edit(id) {
        $.ajax({
            url: `{{ url('admin/users/canEdit/') }}` + `/` + id,
            success: function() {
                toastr_success('{{ trans('status changed successfully') }}');
            }
        });
    }
    // @20250529

    function delete_user(id) {
        var confirm = window.confirm('{{ __('Are you sure to delete this record?') }}');
        if (confirm) {
            $('#delete-' + id).submit();
        } else {
            return false;
        }

    }

    function create_user() {
        $('label.error').hide();

        $('.user_form').removeData('validator');

        $('.user_form').validate({
            rules: {
                name: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                state_id: {
                    required: true,
                },
                city_id: {
                    required: true,
                },
                phone: {
                    required: true,
                },
                address: {
                    required: true,
                },
                password: {
                    required: true,
                },
                password_confirmation: {
                    required: true,
                    equalTo: '#password',
                }

            },
            messages: {
                password_confirmation: {
                    equalTo: `{{ trans("Password doesn't match") }}`,
                }
            }
        });

        $('#name').val('');
        $('#email').val('');
        $('#user_id').val('');
        $('#phone').val('');
        $('#address').val('');
        $('#state').val('').trigger('change');
        $('#city').val('');
        $('#brand').val('');
        $('#note').val('');
        $('#facebook_link').val('');
        $('#telegram_link').val('');
        $('#password').val('');
        $('#password_confirmation').val('');

        $("input[name=store_active]").attr('checked', false);
        $('#can_edit').prop('checked', false);
        $('#areas_active').prop('checked', false);
        $('#store_name_en').val();
        $('#store_address').val();
        $('#store_outlet').val();
        $('#pickup_points').val();
        $('#store_commission').val();
        $('#meta_title').val();
        $('#meta_description').val();
        $('#whatsapp_link').val();

        $('.user_form').attr('action', `{{ url('admin/users/') }}`);
        $('#action').html('');

        $('input').removeClass('error');

        $('#user_modal').modal('show');

    }


    function edit_user(id) {
        $.ajax({
            url: '{{ url('admin/getUser/') }}' + '/' + id,
            success: function(user) {
                $('label.error').hide();
                $('.user_form').removeData('validator');
                $('.user_form').validate({
                    rules: {
                        name: {
                            required: true,
                        },
                        email: {
                            required: true,
                            email: true,
                        },
                        state_id: {
                            required: true,
                        },
                        city_id: {
                            required: true,
                        },
                        phone: {
                            required: true,
                        },
                        address: {
                            required: true,
                        },
                        password_confirmation: {
                            equalTo: '#password',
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
                $('#can_edit').prop('checked', user.can_edit == 1);                
                $('#areas_active').prop('checked', user.areas_active == 1);


                $('#meta_title').val(user.meta_title);
                $('#meta_description').val(user.meta_description);
                $('#whatsapp_link').val(user.whatsapp_link);
                $('#expire_date').val(user.expire_date);






                $('#state').val(user.state_id).trigger('change');
                $(document).ajaxStop(function() {
                    $('#city').val(user.city_id).trigger('change');
                });
                $('#password').val('');
                $('#password_confirmation').val('');
                $('.user_form').attr('action', `{{ url('admin/users/') }}` + `/` + user.id);
                $('#action').html(`@method('put')`);

                $('input').removeClass('error');

                $('#user_modal').modal('show');

            }
        });
    }
</script>
