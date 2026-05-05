<script>
 $(document).ready(function() {     
        // Event listener to the two range filtering inputs to redraw on input
        $('#status').change( function() {
            var search_text=$('#status').val();
            if (search_text){
                table.columns(16)
                    .search(search_text, true, false)
                    .draw();
            } 
            else{ 
                table
                    .columns()
                    .search('')
                    .draw(); 

            }
        });
    });      
function delete_product(id)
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
          
// @20241211

function change_status(id, clmn)
{
    $.ajax({
        url:`{{url('admin/inventories/changeStatus/')}}`+`/`+id +'/'+clmn,
        success:function()
        {
        toastr_success('{{ trans("Status changed successfully") }}');
        }
    });
}
// endEdit@20241211

function delete_row(el)
{
    $(el).parent().parent().parent().remove();
}

</script>