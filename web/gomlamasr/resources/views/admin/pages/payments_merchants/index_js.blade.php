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
    $('#merchant').html('<select class="form-control" id="merchant_id" name="merchant_id" required></select>');
    $('#merchant_id').select2({ 
            width:'100%',
            ajax: {
                url: '{{url("admin/getAllUsers")}}',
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
    
    $('#payment_form').attr('action','{{url("admin/payments/")}}'+'/'+payment.id);
    $('#action').html('@method("put")');
    $('#merchant_id').select2('destroy');
    $('#merchant').html(`<input type="text" class="form-control" value="`+payment.merchant.name+`" readonly><input type="hidden" name="merchant_id" value="`+payment.merchant.id+`">`);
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