<script>
    $(document).ready(function() {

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
        });

        // $('#state').select2({'width':'100%'});
        // $('#status').select2({'width':'100%'});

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

                    // Clear areas when state changes
                    $('#area').html(
                        `<option selected disabled>{{ __('Select area') }}</option>`);
                    $('#area').select2({
                        width: '100%'
                    });

                }

            });
        });

        $('#city').change(function() {
            city_id = $(this).val();
            console.log(city_id);

            if (city_id) {
                $.ajax({
                    url: "{{ url('get_areas') }}" + '/' + city_id,
                    success: function(data) {
                        var html = "";

                        html +=
                            `<option selected disabled>{{ __('Select area') }}</option>`;

                        for (i = 0; i < data.length; i++) {
                            html += `<option value="` + data[i].id + `">` + data[i].name +
                                `</option>`;

                        }
                        $('#area').html(html);
                        $('#area').select2({
                            width: '100%'
                        });

                    }

                });
            }

        });

    });

    function change_status(id) {
        $.ajax({
            url: `{{ url('admin/merchants/changeStatus/') }}` + `/` + id,
            success: function() {
                toastr_success('{{ trans('status changed successfully') }}');
            }
        });
    }

    function delete_merchant(id) {
        var confirm = window.confirm('{{ __('Are you sure to delete this record?') }}');
        if (confirm) {
            $('#delete-' + id).submit();
        } else {
            return false;
        }

    }

    function create_merchant() {
        $('label.error').hide();

        $('.merchant_form').removeData('validator');

        $('.merchant_form').validate({
            rules: {
                name: {
                    required: true,
                },
                shop_name: {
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
        $('#shop_name').val('');
        $('#email').val('');
        $('#merchant_id').val('');
        $('#phone').val('');
        $('#address').val('');
        $('#state').val('').trigger('change');
        $('#city').val('');
        $('#area').val('');
        // $('#brand').val('');
        $('#note').val('');
        $('#facebook_link').val('');
        $('#telegram_link').val('');
        $('#password').val('');
        $('#password_confirmation').val('');
        $('.merchant_form').attr('action', `{{ url('admin/merchants/') }}`);
        $('#action').html('');

        $('input').removeClass('error');

        $('#merchant_modal').modal('show');

    }


    function edit_merchant(id) {
        $.ajax({
            url: '{{ url('admin/getMerchant/') }}' + '/' + id,
            success: function(merchant) {
                $('label.error').hide();

                $('.merchant_form').removeData('validator');

                $('.merchant_form').validate({
                    rules: {
                        name: {
                            required: true,
                        },
                        shop_name: {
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
                            // required:true,
                        },
                        password_confirmation: {
                            equalTo: '#password',
                        }

                    }
                });

                $('#name').val(merchant.name);
                $('#shop_name').val(merchant.shop_name);
                $('#email').val(merchant.email);
                $('#merchant_id').val(merchant.id);
                $('#phone').val(merchant.phone);
                $('#address').val(merchant.address);
                // // $('#brand').val(merchant.brand);
                $('#note').val(merchant.note);
                $('#facebook_link').val(merchant.facebook_link);
                $('#telegram_link').val(merchant.telegram_link);
                $('#state').val(merchant.state_id).trigger('change');
                $('#expire_date').val(merchant.expire_date);

                $(document).one('ajaxStop', function() {
                    $('#city').val(merchant.city_id).trigger('change');

                    setTimeout(function() {
                        if (merchant.area_id) {
                            $('#area').val(merchant.area_id).trigger('change');
                        }
                    }, 500);
                });

                $('#password').val('');
                $('#password_confirmation').val('');
                $('.merchant_form').attr('action', `{{ url('admin/merchants/') }}` + `/` + merchant.id);
                $('#action').html(`@method('put')`);

                $('input').removeClass('error');

                $('#merchant_modal').modal('show');

            }
        });
    }
</script>
