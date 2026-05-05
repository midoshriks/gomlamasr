<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.27/build/pdfmake.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.27/build/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/1.10.15/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.4.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.4.0/js/buttons.flash.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.4.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.4.0/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/bootstrap.tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
<script>
    var table=$('#example1').DataTable( {
        dom: 'Bflrtip',
        buttons: [
            'copy','excel', 'print'
        ],
        "order": [] ,
        @if(app()->getLocale())
        language:{
            "decimal":        "",
            "emptyTable":     "No data available in table",
            "info":           "إظهار _START_ إلى _END_ من _TOTAL_ سجلات",
            "infoEmpty":      "Showing 0 to 0 of 0 entries",
            "infoFiltered":   "(filtered from _MAX_ total entries)",
            "infoPostFix":    "",
            "thousands":      ",",
            "lengthMenu":     "إظهار _MENU_ سجلات فى الصفحه",
            "loadingRecords": "تحميل",
            "processing":     "معالجه",
            "search":         "بحث:",
            "zeroRecords":    "لا يوجد سجلات",
            "paginate": {
                "first":      "الأول",
                "last":       "الأخير",
                "next":       "التالي",
                "previous":   "السابق"
            },
            "aria": {
                "sortAscending":  ": activate to sort column ascending",
                "sortDescending": ": activate to sort column descending"
            }
        }
        @endif
    });
</script>

@if(app()->getLocale()=='ar')
    <!-- jQuery 2.2.0 -->
    <script src="{{asset('assets/admin-rtl/plugins/jQuery/jQuery-2.2.0.min.js')}}"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="{{asset('assets/admin-rtl/bootstrap/js/bootstrap.min.js')}}"></script>
    <!-- Slimscroll -->
    <script src="{{asset('assets/admin-rtl/plugins/slimScroll/jquery.slimscroll.min.js')}}"></script>
    <!-- FastClick -->
    <script src="{{asset('assets/admin-rtl/plugins/fastclick/fastclick.js')}}"></script>
    <!-- AdminLTE App -->
    <script src="{{asset('assets/admin-rtl/dist/js/app.min.js')}}"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{asset('assets/admin-rtl/dist/js/demo.js')}}"></script>
@else
    <!-- jQuery 2.1.3 -->
    <script src="{{URL::asset('assets/admin/plugins/jQuery/jQuery-2.1.3.min.js')}}"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="{{URL::asset('assets/admin/bootstrap/js/bootstrap.min.js')}}" type="text/javascript"></script>
    <!-- DATA TABES SCRIPT -->
    <script src="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.js')}}" type="text/javascript"></script>
    <!-- SlimScroll -->
    <script src="{{URL::asset('assets/admin/plugins/slimScroll/jquery.slimscroll.min.js')}}" type="text/javascript"></script>
    <!-- FastClick -->
    <script src='{{URL::asset('assets/admin/plugins/fastclick/fastclick.min.js')}}'></script>
    <!-- AdminLTE App -->
    <script src="{{URL::asset('assets/admin/dist/js/app.min.js')}}" type="text/javascript"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{URL::asset('assets/admin/dist/js/demo.js')}}" type="text/javascript"></script>
@endif

  <script src="{{ asset('assets/js/jquery.validate.js')}}"></script>
  <script src="{{ asset('assets/js/additional-methods.js')}}"></script>
  @if(app()->getLocale()=='ar')
  <script src="{{ asset('assets/js/messages_ar.js')}}"></script>
  @endif
  <!-- toastr -->
   <script src="{{ URL::asset('assets/js/toastr.min.js')}}"></script>
   <script>
        toastr.options = {
            "debug": false,
            "positionClass": "toast-bottom-right",
            "onclick": null,
            "fadeIn": 300,
            "fadeOut": 1000,
            "timeOut": 5000,
            "extendedTimeOut": 1000
            }

        @if(Session::has('success'))
                toastr.success('{{ Session::get("success") }}','{{ trans("success") }}');
        @endif

        @if(Session::has('failed')||session()->has('errors'))
            toastr.error('{{ Session::get("failed") }}','{{ trans("failed") }}');
        @endif

        function toastr_success(message)
        {
            toastr.success(message,'{{ trans("success") }}');
        }

        $(document).ready(function(){

            href=window.location.href.split('/')[4];
            $('.sidebar-menu a').each(function(){
                segment=$(this).attr('href');
                if(segment.length>0)
                {
                    segment=segment.split('/')[4];
                }
                if(segment==href)
                {
                    $(this).parent().addClass('active');
                }
            });

        });

        $(window).load(function() {
            $('.preloader').hide();
            $('.loader').hide();
        });

        $(document).ajaxStart(function() {
            $('.preloader').show();
            $('.loader').show();
        });

        $(document).ajaxStop(function() {
            $('.preloader').hide();
            $('.loader').hide();
        });

        @if(app()->getLocale()=='ar')
            $('table').addClass('direction');
        @endif

        $.ajaxSetup({    // token for ajax request
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
</script>




