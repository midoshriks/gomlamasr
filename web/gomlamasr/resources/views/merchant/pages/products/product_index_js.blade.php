<script>
    $(document).ready(function() {
        $('#status').change(function() {
            var search_text = $('#status').val();
            console.log(search_text);            
            if (search_text) {
                table
                    .columns(12)
                    .search(search_text, true, false)
                    .draw();
            } else {
                table
                    .columns()
                    .search('')
                    .draw();
            }
        });
    });

    function delete_product(id) {
        var confirm = window.confirm('{{ __('Are you sure to delete this record?') }}');
        if (confirm) {
            $('#delete-' + id).submit();
        } else {
            return false;
        }

    }


    function change_status(id) {
        $.ajax({
            url: `{{ url('merchant/products/changeStatus/') }}` + `/` + id,
            success: function() {
                toastr_success('{{ trans('Status changed successfully') }}');
            }
        });
    }


    function delete_row(el) {
        $(el).parent().parent().parent().remove();
    }


    function product_change_request(product_id, merchant_id) {
        // console.log(product_id , merchant_id);
        $('#product_id').val(product_id);
        $('#merchant_id').val(merchant_id);
    }
</script>
