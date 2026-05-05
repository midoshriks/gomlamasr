<script>
    @if (!empty($order))
        var count_product = parseInt('{{ $count }}');
    @else
        var count_product = 0;
    @endif
    $(document).ready(function() {


        $('.checkout-btn').click(function() {
            $('#collapseExample').collapse('show');
            $('form').submit();
        })
        $('#get_customer').keyup(function() {
            phone = $(this).val();

            $('span.loading').show();
            $('span.text-success').hide()
            $('span.text-danger').hide()
            if (phone.length >= 6) {
                $.ajax({
                    url: "{{ url('get_customer/') }}" + '/' + phone,
                    success: function(customer) {

                        $('span.loading').hide();
                        if (Object.keys(customer).length == 0) {
                            $('span.text-danger').show()
                            $('#collapseExample').collapse('hide');
                        } else {
                            $('#collapseExample').collapse('show');
                            $('span.text-success').text(customer.name).show()
                            $('input[name="name"]').val(customer.name);
                            $('input[name="phone"]').val(customer.phone);
                            $('input[name="phone_2"]').val(customer.phone_2);
                            $('select[name="state_id"] option[value="' + customer.state_id +
                                '"]').attr("selected", "selected").trigger('change');
                            $('input[id="selected_city_id"]').val(customer.city_id);
                            $('input[name="street"]').val(customer.street);
                            $('input[name="flat"]').val(customer.flat);
                            $('input[name="home"]').val(customer.home);
                            $('input[name="note"]').val(customer.note);
                        };

                    }
                })
            }
        });

        // @mido_mo2men
        $('#state').change(function() {
            state_id = $(this).val();
            html = `<option disabled value="" selected>{{ __('Select city') }}</option>`;
            $.ajax({
                url: "{{ url('get_cities/') }}" + '/' + state_id,
                success: function(cities) {
                    $trigger = false;
                    for (i = 0; i < cities.length; i++) {
                        selected = '';
                        if ($('#selected_city_id').val() == cities[i]['id']) {
                            selected = 'selected';
                            $trigger = true;
                        }

                        html += `<option value="` + cities[i]['id'] + '" ' + selected +
                            ` id="` + cities[i]['price'] + `" data-max_weight="` + cities[i]
                            ['max_weight'] + `" data-overweight_price="` + cities[i][
                                'overweight_price'
                            ] + `">` + cities[i]['name'] + `</option>`;
                    }
                    $('#city').html(html);
                    if ($trigger) {
                        $('#city').trigger('change');
                    }


                }
            })
        });
        // e@mido_mo2men

        @if (!empty($order))
            $('#state').val('{{ $order['state_id'] }}').trigger('change');
            $('#brand').val('{{ $order['brand'] }}').trigger('change');

            $(document).ajaxStop(function() {
                $('#city').val('{{ $order['city_id'] }}').trigger('change');
            });
        @endif

        calculate_checkout();



        $('.commission').keyup(function() {
            commission = $(this).val();

            if (commission < 0) {
                $(this).val(0);
            } else {
                $(this).val(parseFloat(commission));
            }

            calculate_checkout();
        });

        $('.commission').change(function() {
            commission = $(this).val();
            if (commission.length == 0) {
                $(this).val(0);
            }
        });
        // @mido_mo2men
        $('#city').change(function() {
            city_id = $(this).val();
            if (city_id.length > 0) {
                shipping = parseFloat($(this).find(":selected").attr('id'));
                shipping_max_weight = parseFloat($(this).find(":selected").data('max_weight'));
                shipping_overweight_price = parseFloat($(this).find(":selected").data(
                    'overweight_price'));
                var overweight_products_price = null;
                if (shipping_max_weight > 0 && shipping_overweight_price > 0) {
                    console.log(shipping_max_weight, shipping_overweight_price);

                    var total_weight = 0;
                    $('.product_weight').each(function() {
                        total_weight += parseFloat($(this).val());
                    });

                    var overweight = total_weight - shipping_max_weight;

                    if (overweight > 0) {
                        overweight = Math.ceil(overweight)
                    } else {
                        overweight = 0;
                    }

                    overweight_products_price = shipping_overweight_price * overweight;

                    console.log(overweight_products_price);

                    $('.overweight_total_price').text(formated_price(overweight_products_price));
                }

                $('.shipping').text(formated_price(shipping));
                $('.shipping_calculate').val(parseFloat(shipping));
                calculate_checkout(overweight_products_price);
            }

        });
        // e@mido_mo2men
        $('.button_inc').click(function() {
            calculate_checkout();
        });

        $('#checkout_form').validate({
            rules: {
                name: {
                    required: true,
                },
                phone: {
                    required: true,
                },
                city_id: {
                    required: true,
                },
                state_id: {
                    required: true,
                },
                address: {
                    required: true,
                }
            }
        });

        $(document).on('click', '.delete_product', function(e) {

            e.preventDefault();
            el = $(this);
            // console.log(el , el.data() , el.data().id);
            // return false;
            url = "{{ url(Request::segment(1) . '/delete_cart_item/') }}" + '/' + el.data().id;
            $.ajax({
                type: "post",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}",
                    id: el.data().id
                },
                success: function(data) {
                    location.reload();
                }
            });


        });

        $('#checkout_form').on('submit', function() {

            var count = $('.price').length;

            if (!count) {
                toastr.error("{{ __('Please select at least one product') }}", "{{ __('Failed') }}");

                return false;
            }

        });



    });

    $(document).on('click', '.qty-plus', function() {
        let input = $(this).siblings('.quantity-input');
        let maxQty = parseInt($(this).closest('tr').find('.maxQty').val());               
        let val = parseInt(input.val()) || 1;
        if (val < maxQty) {
            input.val(val + 1).trigger('change');
        }
    });
    $(document).on('click', '.qty-minus', function() {
        let input = $(this).siblings('.quantity-input');
        let val = parseInt(input.val()) || 1;
        if (val > 1) input.val(val - 1).trigger('change');
    });
    $(document).on('change', '.quantity-input', function() {
        let row = $(this).closest('tr');
        let singleWeight = parseFloat(row.find('.product_weight').data('single-weight'));
        let qty = parseInt($(this).val());
        row.find('.product_weight').val(singleWeight * qty);
        calculate_checkout();
    });

    // Override calculate_checkout to update line totals too
    function calculate_checkout() {
        let total = 0,
            total_order_commission = 0;
        $('tbody tr').each(function() {
            let quantity = parseInt($(this).find('.quantity-input').val());
            let price = parseFloat($(this).find('.price').text());
            let commission = parseFloat($(this).find('.commission').val());
            if (!isNaN(commission)) {
                total_order_commission += quantity * commission;
            }
            let total_price = quantity * price;
            total += total_price;
            $(this).find('.line-total').text(formated_price(total_price));
        });
        $('#subtotal').text(formated_price(total));
        total += total_order_commission + parseFloat($('.shipping_calculate').val());
        let total_weight = 0;
        $('.product_weight').each(function() {
            total_weight += parseFloat($(this).val());
        });
        let max_weight = parseFloat('{{ $delivery_setting['max_weight'] }}');
        let overweight_price = parseFloat('{{ $delivery_setting['overweight_price'] }}');
        let overweight = total_weight - max_weight;
        overweight = overweight > 0 ? Math.ceil(overweight) : 0;
        let overweight_total = overweight_price * overweight;
        $('.overweight_total_price').text(formated_price(overweight_total));
        $('#total').text(formated_price(total + overweight_total));
    }
</script>
