<script>

$(document).ready(function(){
    $("#example1").dataTable({
        "bPaginate": true,
        "bLengthChange": true,
        "bFilter": true,
        "bSort": false,
        "bInfo": false,
        "bAutoWidth": false
    });

    $('#payment_form').validate();

    

});


function create_payment()
{
    $('#payment_form').attr('action','{{route("payments.store")}}');
    $('#action').html('');
    $('#payment_form input:not([name=_token])').val('');
    $('#user').html('<select class="form-control" id="user_id" name="user_id" required></select>');
    $('#user_id').select2({ 
            width:'100%',
            ajax: {
                url: '{{url("merchant/getAllUsers")}}',
                dataType: "json",
                type: "GET",
                data: function (params) {

                    var queryParameters = {
                        term: params.term
                    }
                    return queryParameters;
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.name,
                                id: item.id
                            }
                        })
                    };
                }
            }
        });

    $('#payment_modal').modal('show');
}

function edit_payment(payment)
{
    payment=JSON.parse(payment);
    
    $('#payment_form').attr('action','{{url("merchant/payments/")}}'+'/'+payment.id);
    $('#action').html('@method("put")');
    $('#user_id').select2('destroy');
    $('#user').html(`<input type="text" class="form-control" value="`+payment.user.name+`" readonly><input type="hidden" name="user_id" value="`+payment.user.id+`">`);
    $('#amount').val(payment.amount);

    $('#payment_modal').modal('show');
}

function delete_payment(id)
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