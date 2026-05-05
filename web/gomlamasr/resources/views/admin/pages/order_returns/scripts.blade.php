<script>

    function delete_order(id)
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

    function confirmation_return_order(url)
    {
        var confirm=window.confirm('{{__("Are you sure about changing the status to Confirmed?")}}');

        if(confirm)
        {
            window.location.href = url;
        }
        else{
            return false;
        }

    }

    </script>
