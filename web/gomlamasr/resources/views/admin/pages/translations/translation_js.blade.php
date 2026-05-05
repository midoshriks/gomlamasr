<script>

function edit_row(key,value)
{
    $('#translation_form').attr('action','{{url("admin/translations/")}}'+'/'+key);

    $('#key').val(key);
    $('#value').val(value);

    $('#edit_translation').modal('show');
}
</script>