<script>
    $(document).ready(function() {
        $('.select2').each(function() {
            var $this = $(this);
            var $modal = $this.closest('.modal'); // find the modal if inside

            $this.select2({
                width: '100%',
                dropdownParent: $modal.length ? $modal : $(document.body)
            });
        });
    })



    function delete_adjust(id) {
        var confirm = window.confirm('{{ __('Are you sure to delete this record?') }}');
        if (confirm) {
            $('#delete-' + id).submit();
        } else {
            return false;
        }

    }

    function create_modal() {
        $('#action').html('');
        $('#name_ar').val('');
        $('#name_en').val('');
        $('#image').val('');
        $('#view_image').html('');
        $('#parent_id').val(0);
        $('input').removeClass('error');
        $('label.error').hide();
        $('#adjust_form').attr('action', '{{ route('adjust_balances.store') }}');
        $('#adjust_modal').modal('show');
    }

    function edit_modal(category) {
        category = JSON.parse(category);
        $('#action').html('@method('put')');
        $('#adjust_form').attr('action', '{{ url('admin/adjust_balances/') }}' + '/' + category.id);
        //get category
        $('#name_ar').val(category.name_ar);
        $('#name_en').val(category.name_en);
        //upload image
        if (category.image != null)
            $('#view_image').html(`<img src="{{ url('uploads/adjust_balances/') }}` + `/` + category.image.name +
                `" style="width:50px;height:50px">`);
        //
        $('#parent_id').val(category.parent_id);
        $('input').removeClass('error');
        $('label.error').hide();
        //show modal
        $('#adjust_modal').modal('show');
    }




    function create_modal_subcategory(id) {
        $('#action').html('');
        $('#name_ar').val('');
        $('#name_en').val('');
        $('#parent_id').val(id);
        $('input').removeClass('error');
        $('label.error').hide();
        $('#adjust_form').attr('action', '{{ route('adjust_balances.store') }}');
        $('#adjust_modal').modal('show');
    }

    $('#adjust_form').validate({
        rules: {
            name_ar: {
                required: true,
            },
            name_en: {
                required: true,
            },
            image: {
                accept: "jpg,png,jpeg,gif",
            }
        }
    })
</script>
