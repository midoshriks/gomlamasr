<script>
    @if (!empty($order))
        var count_product = parseInt('{{ $count }}');
    @else
        var count_product = 0;
    @endif
    $(document).ready(function() {


        $('.checkout-collapse-btn').click(function() {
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
                            ` id="` + cities[i][
                                'price'
                            ] + `">` + cities[i]['name'] + `</option>`;
                    }
                    $('#city').html(html);
                    if ($trigger) {
                        $('#city').trigger('change');
                    }


                }
            })
        });
        @if (!empty($order))
            $('#state').val('{{ $order->customer['state_id'] }}').trigger('change');
            $('#brand').val('{{ $order['brand'] }}').trigger('change');

            $(document).ajaxStop(function() {
                $('#city').val('{{ $order->customer['city_id'] }}').trigger('change');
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

        $('#city').change(function() {
            city_id = $(this).val();
            if (city_id.length > 0) {
                shipping = parseFloat($(this).find(":selected").attr('id'));
                console.log(shipping);
                $('.shipping').text(formated_price(shipping));
                $('.shipping_calculate').val(parseFloat(shipping));
                calculate_checkout();
            }

        });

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

            const el = $(this);
            const row = el.closest('tr');
            const productId = el.data('id'); // optional if product is stored in DB

            // Confirm deletion (optional)
            if (!confirm("{{ __('Are you sure you want to remove this product?') }}")) {
                return false;
            }

            // If the product has an ID -> delete via AJAX
            if (productId) {
                const url = "{{ url(Request::segment(1) . '/delete_cart_item/') }}/" + productId;

                $.ajax({
                    type: "POST",
                    url: url,
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: productId
                    },
                    success: function(response) {
                        // Remove the product row visually
                        row.remove();

                        // If cart becomes empty, you can add a placeholder row
                        if ($('tbody tr').length === 0) {
                            $('tbody').html(
                                '<tr class="empty_cart"><td colspan="7" class="text-center">{{ __('No products in cart') }}</td></tr>'
                            );
                        }

                        // Recalculate totals
                        calculate_checkout();

                        toastr_success("{{ __('Product removed successfully') }}");
                    },
                    error: function() {
                        toastr_error("{{ __('Error deleting product') }}");
                    }
                });
            } else {
                // No backend ID (frontend-only cart item)
                row.remove();

                if ($('tbody tr').length === 0) {
                    $('tbody').html(
                        '<tr class="empty_cart"><td colspan="7" class="text-center">{{ __('No products in cart') }}</td></tr>'
                    );
                }

                calculate_checkout();
                toastr_success("{{ __('Product removed successfully') }}");
            }
        });


        $('#checkout_form').on('submit', function() {

            var count = $('.price').length;

            if (!count) {
                toastr.error("{{ __('Please select at least one product') }}", "{{ __('Failed') }}");

                return false;
            }

        });



    });


    // =====================
    // CONTROL QUANTITY MAX
    // =====================

    $(document).on('change keyup', '.quantity-input', function() {

        let input = $(this);
        let row = input.closest('tr');

        // 1️⃣ Get maximum allowed quantity from options inside the row
        let maxQty = $(this).val(); // default big number in case no option exists

        row.find('.optionMaxQty').each(function() {
            let optionMax = parseInt($(this).val()) || 0;
            if (optionMax < maxQty) maxQty = optionMax; // take minimum stock across options
        });

        // If no attribute options exist → use input max="stock" attribute
        if (row.find('.optionMaxQty').length === 0) {
            maxQty = parseInt(input.attr("max")) || 1;
        }

        // 2️⃣ Validate the quantity
        let qty = parseInt(input.val()) || 1;

        if (qty > maxQty) {
            input.val(maxQty);
            qty = maxQty;
            toastr_warning("{{ __('Stock not enough for this option.') }}");
        }

        if (qty < 1) {
            input.val(1);
            qty = 1;
        }

        // 3️⃣ Update product weight
        let singleWeight = parseFloat(row.find('.product_weight').data('single-weight')) || 0;
        row.find('.product_weight').val(singleWeight * qty);

        // 4️⃣ Recalculate totals
        calculate_checkout();
    });


    // =====================
    // PLUS / MINUS BUTTONS
    // =====================
    $(document).on('click', '.qty-plus', function() {
        let input = $(this).siblings('.quantity-input');
        let row = input.closest('tr');

        // Read max from hidden options
        let maxQty = $(this).val();
        
        row.find('.optionMaxQty').each(function() {
            let optionMax = parseInt($(this).val()) || 0;
            if (optionMax < maxQty) maxQty = optionMax;
        });

        if (row.find('.optionMaxQty').length === 0) {
            maxQty = parseInt(input.attr('max')) || 1;
        }

        let qty = parseInt(input.val()) || 1;

        if (qty < maxQty) {
            input.val(qty + 1).trigger('change');
        } else {
            toastr_warning("{{ __('Reached maximum quantity') }}");
        }
    });


    $(document).on('click', '.qty-minus', function() {
        let input = $(this).siblings('.quantity-input');
        let qty = parseInt(input.val()) || 1;

        if (qty > 1) {
            input.val(qty - 1).trigger('change');
        }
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

    function add_product() {
        show_categories();

        // $(document).ajaxStop(function(){
        $('#add_product_modal').modal('show');
        // });
    }

    function favourite() {
        show_favourites();

        $('#add_product_modal').modal('show');
    }

    function show_favourites() {
        $.ajax({
            url: '{{ url('get_favourite_products') }}',
            beforeSend: function() {
                $('.modal-content').html('<h1 class="text-center">{{ __('Loading') }}...</h1>');
            },
            success: function(html) {
                $('.modal-content').html(html);
            }
        });
    }

    function show_categories() {
        $.ajax({
            url: '{{ route('ajax.get_categories') }}',
            beforeSend: function() {
                $('.modal-content').html('<h1 class="text-center">{{ __('Loading') }}...</h1>');
            },
            success: function(html) {
                $('.modal-content').html(html);
            }
        });
    }

    function show_subcategories(id) {
        $.ajax({
            url: '{{ url('get_subcategories') }}' + "/" + id,
            beforeSend: function() {
                $('.modal-content').html('<h1 class="text-center">{{ __('Loading') }}...</h1>');
            },
            success: function(html) {
                $('.modal-content').html(html);
            }
        });
    }

    function show_subcategory_products(id) {
        $.ajax({
            url: '{{ url('get_subcategory_products') }}' + "/" + id,
            beforeSend: function() {
                $('.modal-content').html('<h1 class="text-center">{{ __('Loading') }}...</h1>');
            },
            success: function(html) {
                $('.modal-content').html(html);
            }
        });

    }

    function show_product(id) {
        $.ajax({
            url: '{{ url('get_product') }}' + "/" + id,
            beforeSend: function() {
                $('.modal-content').html('<h1 class="text-center">{{ __('Loading') }}...</h1>');
            },
            success: function(html) {
                $('.modal-content').html(html);
                // Carousel product page
                $('.prod_pics').owlCarousel({
                    items: 1,
                    loop: false,
                    margin: 0,
                    dots: true,
                    lazyLoad: true,
                    nav: false
                });

                // Carousel
                $('.products_carousel').owlCarousel({
                    center: false,
                    items: 2,
                    loop: false,
                    margin: 10,
                    dots: false,
                    nav: true,
                    lazyLoad: true,
                    navText: ["<i class='ti-angle-left'></i>", "<i class='ti-angle-right'></i>"],
                    responsive: {
                        0: {
                            nav: false,
                            dots: true,
                            items: 2
                        },
                        560: {
                            nav: false,
                            dots: true,
                            items: 3
                        },
                        768: {
                            nav: false,
                            dots: true,
                            items: 4
                        },
                        1024: {
                            items: 4
                        },
                        1200: {
                            items: 4
                        }
                    }
                });

                // Carousels
                $('.carousel_centered').owlCarousel({
                    center: true,
                    items: 2,
                    loop: true,
                    margin: 10,
                    responsive: {
                        0: {
                            items: 1,
                            dots: false
                        },
                        600: {
                            items: 2
                        },
                        1000: {
                            items: 4
                        }
                    }
                });

                // Carousel brands
                $('#brands').owlCarousel({
                    autoplay: true,
                    items: 2,
                    loop: true,
                    margin: 10,
                    dots: false,
                    nav: false,
                    lazyLoad: true,
                    autoplayTimeout: 3000,
                    responsive: {
                        0: {
                            items: 3
                        },
                        767: {
                            items: 4
                        },
                        1000: {
                            items: 6
                        },
                        1300: {
                            items: 8
                        }
                    }
                });

                $('.magnific-gallery').each(function() {
                    $(this).magnificPopup({
                        delegate: 'a',
                        type: 'image',
                        preloader: true,
                        gallery: {
                            enabled: true
                        },
                        removalDelay: 500, //delay removal by X to allow out-animation
                        callbacks: {
                            beforeOpen: function() {
                                // just a hack that adds mfp-anim class to markup
                                this.st.image.markup = this.st.image.markup.replace(
                                    'mfp-figure', 'mfp-figure mfp-with-anim');
                                this.st.mainClass = this.st.el.attr('data-effect');
                            }
                        },
                        closeOnContentClick: true,
                        midClick: true // allow opening popup on middle mouse click. Always set it to true if you don't provide alternative source.
                    });
                });


            }
        });



    }

    var current_storehouse = '';
    var merchant_id = 0;
    var merchant_shop_name = '';

    function add_new_product() {
        // Validate product form
        $('#add_product_form').validate({
            errorPlacement: function(error, element) {
                if (element.attr("type") === "radio") {
                    error.insertBefore($(element).parent().parent());
                } else {
                    error.insertAfter($(element));
                }
            }
        });

        if (current_storehouse !== '' && current_storehouse !== $('#storehouse').data().value) {
            toastr_error("{{ __('All items in the basket must be from a main or private store') }}");
            return false;
        }

        if (current_storehouse === 'private' && merchant_id !== '' && merchant_id !== $('.merchant_data').data(
                "merchantid")) {
            toastr_error("{{ __('The invoice must be completed from a special store: ') }}" + merchant_shop_name);
            return false;
        }

        merchant_id = $('#merchant_data').data("merchant_id");
        merchant_shop_name = $('#merchant_data').data("merchant_shop_name");

        // Validate form
        if (!$('#add_product_form').valid()) {
            return false;
        }

        // Gather product data
        const product_name = $('#product_name').text();
        const price = parseFloat($('#product_price').val());
        const quantity = parseInt($('#quantity').val());
        const commission = parseFloat($('#commission').val());
        const site_commission = parseFloat($('#site_commission').val() || 0);
        const product_image = $('#product_image').val();
        const product_id = $('#product_id').val();
        const single_weight = parseFloat($('#product_weight').val());
        const product_weight = single_weight * quantity;

        current_storehouse = $('#storehouse').data().value;
        count_product++;

        // Build attributes (options)
        let attributes_html = '<ul>';
        $('.option:checked').each(function() {
            const attribute = $(this).attr('attribute_name');
            const option = $(this).attr('option_name');
            const value = $(this).val();
            attributes_html += `
            <li>
                ${attribute} : ${option}
                <input type="hidden" name="product[${count_product}][option][]" value="${value}">
            </li>`;
        });
        attributes_html += '</ul>';

        // Calculate total per line
        const line_total = price * quantity;

        // Build full product row (matches your Blade structure)
        const html = `
        <tr>
            <td>
                <div class="thumb_cart">
                    <img class="img-fluid lazy" data-src="${product_image}" src="">
                </div>
                <span class="item_cart">${product_name}</span>
                <input type="hidden" name="product[${count_product}][product_id]" value="${product_id}">
                <input hidden class="product_weight"
                    data-single-weight="${single_weight}"
                    value="${product_weight}">
            </td>

            <td>${attributes_html}</td>

            <td>
                ${formated_price(price)}
                <span class="price" style="display:none">${price}</span>
            </td>

            <td>
                <div class="quantity-wrapper d-flex align-items-center">
                    <button type="button" class="btn btn-sm btn-light qty-minus" data-key="${count_product}">-</button>
                    <input type="number" min="1"
                        class="form-control text-center quantity-input"
                        name="product[${count_product}][quantity]"
                        value="${quantity}" style="width:70px;">
                    <button type="button" class="btn btn-sm btn-light qty-plus" data-key="${count_product}">+</button>
                </div>
            </td>

            <td>
                <span class="line-total">${formated_price(line_total)}</span>
            </td>

            <td>
                ${formated_price(commission)}
                <input type="hidden" class="commission" name="product[${count_product}][commission]" value="${commission}">
                <input type="hidden" class="site_commission" name="product[${count_product}][site_commission]" value="${site_commission}">
            </td>

            <td>
                <i class="fa fa-trash delete_product" style="color:red;cursor:pointer"></i>
            </td>
        </tr>
    `;

        // Append or replace empty cart row
        if ($('.empty_cart').length) {
            $('tbody').html(html);
        } else {
            $('tbody').append(html);
        }

        // Enable form submission
        $('input[type="submit"]').prop('disabled', false);

        // Recalculate totals
        calculate_checkout();

        // Close modal and show success message
        $('#add_product_modal').modal('hide');
        toastr_success("{{ __('product added successfully') }}");
    }



    $(document).on('submit', '.search_products', function(event) {
        event.preventDefault();
        search_term = $(this).find('.search_term').val();
        $.ajax({
            url: '{{ url('search_products') }}' + '/' + search_term,
            beforeSend: function() {
                $('.modal-content').html('<h1 class="text-center">{{ __('Loading') }}...</h1>');
            },
            success: function(html) {
                $('.modal-content').html(html);
            }
        });
    });
</script>
