<script>
    function delete_city(id) {
        var confirm = window.confirm("{{ __('are your sure to delete this record?') }}");

        if (confirm) {
            $('#delete-' + id).submit();
        } else {

            return false;

        }
    }

    function edit_city(city) {
        city = JSON.parse(city);

        $('#method').html('@method('put')');
        $('#city_form').attr('action', '{{ url('admin/shipping/cities') }}' + '/' + city.id);

        $('#name_en').val(city.name_en);
        $('#name_ar').val(city.name_ar);
        $('#price').val(city.price);
        $('#max_weight').val(city.max_weight);
        $('#overweight_price').val(city.overweight_price);


        $('#city_modal').modal('show');
    }

    function create_city() {
        $('#method').html('');
        $('#city_form').attr('action', '{{ route('cities.store') }}');

        $('#name_en').val('');
        $('#name_ar').val('');
        $('#price').val('');
        $('#max_weight').val('');
        $('#overweight_price').val('');

        $('#city_modal').modal('show');
    }

    function change_status(city_id) {
        $.ajax({
            url: '{{ url('admin/shipping/city_change_status') }}' + '/' + city_id,
            success: function() {
                toastr.success('{{ __('Status changed successfully') }}', '{{ __('Success') }}');
            }
        });
    }

    $('#city_form').validate({
        rules: {
            name_en: {
                required: true,
            },
            name_ar: {
                required: true,
            },
        },
    });
</script>
