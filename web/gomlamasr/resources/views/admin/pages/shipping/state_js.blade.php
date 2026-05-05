<script>
function delete_state(id)
{
    var confirm=window.confirm("{{__('are your sure to delete this record?')}}");

    if(confirm)
    {
        $('#delete-'+id).submit(); 
    } 
    else{

    return false;
    
    }
}

function edit_state(state)
{
    state=JSON.parse(state);

    $('label.error').hide();

    $('#method').html('@method("put")');
    $('#state_form').attr('action','{{url("admin/shipping/states")}}'+'/'+state.id);

    $('#name_en').val(state.name_en);
    $('#name_ar').val(state.name_ar);
    
    $('#state_modal').modal('show');
}

function create_state()
{
    $('method').html('');
    $('state_form').attr('action','{{route("states.index")}}');

    $('label.error').hide();

    $('#name_en').val('');
    $('#name_ar').val('');
    
    $('#state_modal').modal('show');
}

function change_status(state_id)
{
    $.ajax({
       url:'{{url("admin/shipping/state_change_status")}}'+'/'+state_id,
       success:function()
       {
           toastr.success('{{__("Status changed successfully")}}','{{__("Success")}}');
       }
    });
}

$('#state_form').validate({
    rules:{
        name_en:{
            required:true,
        },
        name_ar:{
            required:true,
        },
    },
});

</script>