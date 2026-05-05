<script>
  $(document).ready(function(){
        //active
        $('#roles').addClass('active');

        // var permissions=[];
        // @if(!empty($role['permissions']))
        //     @foreach($role['permissions'] as $permission)
        //         permissions.push('{{$permission["permission_id"]}}');
        //     @endforeach
        // @endif

        // $('#permissions').val(permissions).trigger('change');

  });

    function select_all()
    {
        $('#permissions option').prop('selected',true).trigger('change');
    }

    function deselect_all()
    {
        $('#permissions option').prop('selected',false).trigger('change');
    }

    function delete_role(id)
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
