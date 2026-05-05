<script>

    $(document).ready(function(){
       $('#product_change_request').addClass('active');
    });

    function delete_message(id)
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