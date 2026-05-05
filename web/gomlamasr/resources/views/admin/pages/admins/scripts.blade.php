<script>
    $(document).ready(function(){
        //prepare edit user page
        $('.select2').select2({ width: '100%' });
        var user_roles=$('#user_roles').val();

        if(user_roles!=null)
        {
            var user_roles= JSON.parse(user_roles);
            var roles=[];

            user_roles.forEach(function(role){
                roles.push(parseInt(role.role_id));
            });
            console.log(roles);

            $('#roles_assign').val(roles).trigger('change');
        }
    });

    function delete_admin(id)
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
