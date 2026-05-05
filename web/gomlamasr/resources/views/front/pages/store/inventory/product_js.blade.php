<script>
    $(document).ready(function() {
        function getAvailableStock() {
            let stocks = [];

            $('.selectOption').each(function() {
                stocks.push(parseInt($(this).find(":selected").data('stock')));
            });

            return Math.min(...stocks); // min stock rules everything
        }

        function updateStockLimit() {
            let available = getAvailableStock();

            $('#quantity').attr('max', available);

            if (available <= 0) {
                $('#quantity').val(0);
                toastr_error("الكمية غير متوفرة لهذا الاختيار");
                $(".addBigTocart button").prop("disabled", true);
                $(".qty-count--add").prop("disabled", true);
                $(".qty-count--minus").prop("disabled", true);
            } else {
                $('#quantity').val(1);
                $(".addBigTocart button").prop("disabled", false);
                $(".qty-count--add").prop("disabled", false);
                // $(".qty-count--minus").prop("disabled", false);
            }
        }

        // Trigger when attribute changes
        $(".selectOption").on("change", updateStockLimit);

        // Trigger on load
        $(document).ready(updateStockLimit);



    });


    var current_storehouse = '';
    var merchant_id = 0;
    var merchant_shop_name = '';

    function add_new_product() {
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
                max_quantity: $("#quantity").attr('max'),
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

    function update_cart(cart) {
        $("#globalCartItemCount").html(cart).removeClass('d-none');
    }
</script>
