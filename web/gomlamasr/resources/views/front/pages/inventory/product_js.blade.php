<script>
    $(document).ready(function() {

        replace_plain_URL_with_link();


        $('.add_to_cart_product').on('click', function(e) {
            e.preventDefault();
            el = $(this);
            url = $(this).attr('destinationurl');
            $.ajax({
                type: "post",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    if (data == 403) {
                        toastr_error("{{ __('product already in cart') }}");
                    } else if (data == 500) {
                        toastr_error("{{ __('product not available in stock') }}");
                    } else {
                        @if (session()->get('view') == 'row')
                            el.css({
                                "background-color": "red"
                            });
                        @else
                            el.css({
                                "background-color": "red"
                            });
                        @endif
                        toastr_success("{{ __('product added to cart successfully') }}");
                        change_cart();
                    }
                }
            });

            return false;
        });

        $('.add_to_favourite_product').on('click', function(e) {
            e.preventDefault();
            el = $(this);
            url = $(this).attr('destinationurl');
            $.ajax({
                type: "post",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(status) {
                    if (status == 200) {
                        el.css({
                            'background-color': 'red'
                        });
                        toastr_success(
                            "{{ __('product added to favourites successfully') }}");
                    } else {
                        el.css({
                            'background-color': '#004dda'
                        });
                        toastr_success(
                            "{{ __('product deleted favourites successfully') }}");
                    }
                }
            });

            return false;
        });

    });





    function add_new_product() {
        //validate new product
        $('#product_form').validate({
            errorPlacement: function(error, element) {
                if (element.attr("type") == "radio") {
                    error.insertBefore($(element).parent().parent());
                } else {
                    error.insertAfter($(element));
                }
                console.log('$(element)', $(element));
            }
        });



        valid = $('#product_form').valid();
        if (!valid) {
            return false;
        }

        current_storehouse = $('#storehouse').data().value;

        el = $(this);
        url = "{{ url('add_to_cart/inventory/' . $inventory->id) }}";
        $.ajax({
            type: "post",
            url: url,
            data: {
                _token: "{{ csrf_token() }}",
                quantity: $("#quantity").val(),
                attributes: $('form').serializeArray(),
            },
            success: function(data) {
                console.log(data);
                if (data.status == false) {
                    toastr_error(data.message);
                } else {
                    toastr_success(data.message);
                    update_cart(data.cart);

                    @if (session()->get('view') == 'row')
                        el.css({
                            "background-color": "red"
                        });
                    @else
                        el.css({
                            "background-color": "red"
                        });
                    @endif
                }
            }
        });

    }

    function replace_plain_URL_with_link() {
        var product_description = $('p.product_description');
        var description = product_description.html();

        var Rexp = /((http|https|ftp):\/\/[\w?=&.\/-;#~%-]+(?![\w\s?&.\/;#~%"=-]*>))/g;
        product_description.html(description.replace(Rexp, "<a href='$1' target='_blank'>$1</a>"));
        $('link[rel="icon"]').attr('href', 'https://gomlamasr.com/uploads/products/1721293089DlyzA9C9Q2.jpeg');
    }
</script>
