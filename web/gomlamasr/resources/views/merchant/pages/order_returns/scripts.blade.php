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
    
    </script>