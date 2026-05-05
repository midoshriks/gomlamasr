<script>
    $(function() {

        $(document).ready(function() {
            // Event listener to the two range filtering inputs to redraw on input
            $('#status').change(function() {
                var search_text = $('#status').val();
                if (search_text) {
                    table.columns(10)
                        .search(search_text)
                        .draw();
                } else {
                    table.columns()
                        .search('')
                        .draw();
                }
            });
        });

        // $('#status').select2({'width':'90%'});

    });

    function edit_status(order_id, order_status) {
        order_comment = $('.order_id_' + order_id).data().comment;
        $('#order_status').val(order_status).trigger('change');
        $('#comment').val(order_comment);
        $('#status_form').attr('action', '{{ url('admin/orders/changeStatus') }}' + "/" + order_id);
    }

    function delete_order(id) {
        var confirm = window.confirm('Are you sure to delete this record?');

        if (confirm) {
            $('#delete-' + id).submit();
        } else {
            return false;
        }

    }

    function print_order() {
        window.print();
    }

    // @20250416
    // function printDiv() 
    // {
    //   var divToPrint=document.getElementById('DivIdToPrint');
    //   var newWin=window.open('','Print-Window');
    //   newWin.document.open();

    //   newWin.document.write(
    //     '<html><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>'
    //     );
    //     // '<html><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" /><link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet" type="text/css" /><body onload="window.print()">'+divToPrint.innerHTML+'</body></html>'
    //   newWin.document.close();
    //   setTimeout(function(){newWin.close();},100);
    // }


    function printOnly(selector) {
        const originalContent = document.body.innerHTML;
        const printContent = document.querySelector(selector).innerHTML;

        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
        location.reload(); // optional: reload to restore JS state
    }
    // @20250416
</script>
