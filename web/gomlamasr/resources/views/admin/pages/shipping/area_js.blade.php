<script>
    function delete_area(id) {
        var confirm = window.confirm("{{ __('are your sure to delete this record?') }}");

        if (confirm) {
            $('#delete-' + id).submit();
        } else {

            return false;

        }
    }

    function edit_area(area) {
        area = JSON.parse(area);

        $('#method').html('@method('put')');
        $('#area_form').attr('action', '{{ url('admin/shipping/areas') }}' + '/' + area.id);

        $('#name').val(area.name);
        $('#active').prop('checked', area.active == 1);

        $('#area_modal').modal('show');
    }

    function create_area() {
        $('#method').html('');
        $('#area_form').attr('action', '{{ route('areas.store') }}');

        $('#name').val('');
        $('#active').prop('checked', true);

        $('#area_modal').modal('show');
    }

    function change_status(area_id) {
        $.ajax({
            url: '{{ url('admin/shipping/area_change_status') }}' + '/' + area_id,
            success: function() {
                toastr.success('{{ __('Status changed successfully') }}', '{{ __('Success') }}');
            }
        });
    }

    $('#area_form').validate({
        rules: {
            name: {
                required: true,
            }
        },
    });
</script>