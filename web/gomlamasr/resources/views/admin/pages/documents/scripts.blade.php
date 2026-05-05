<script>
    $(document).ready(function(){
        $('.select2').select2({
            width:"100%"
        });

        @if(!empty($document))
          $('#user_id').val("{{$document['user_id']}}").trigger('change');
        @endif
    });

    function delete_document(id)
    {
        var confirm=window.confirm('{{__("Are you sure to delete this record?")}}');

        if(confirm)
        {
            $('#delete-'+id).submit();
        }
        else{
            
            return false;
        }

    }
</script>