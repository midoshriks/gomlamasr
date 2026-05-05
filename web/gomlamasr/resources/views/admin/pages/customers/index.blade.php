@extends('admin.layout')

@section('title', __('customers'))

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/js/datatables/datatables.min.css') }}">
    <style>
        dl { display: flex; margin-bottom: 5px; }
        dt { width: 20%; }
        dd { margin-right: auto; width: 80%; text-align: start; }
        div.actions { display: flex; flex-direction: column; align-items: center; justify-content: space-evenly; }
        div.actions a { margin-bottom: 3px; }
        .whatsApp { padding: 1px 3rem; background: #40bf50; color: white; font-size: 17px; }
        .dker { background-color: rgba(0,0,0,0.035); }
        .inline { display: inline-block !important; }
        .text-success, .text-success-hover a:hover { color: #6cc788 !important; }
    </style>
@endsection

@section('breadcrump')
    <h1>{{ __('customers') }}</h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li class="active"><i class="fa fa-users"></i> {{ __('customers') }}</li>
    </ol>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">{{ __('Customer table') }}</h3>
            </div>
            <div class="box-body">

                {{-- Search Filters --}}
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-md-4">
                        <input type="text" id="search_q" class="form-control"
                               placeholder="بحث بالاسم أو الموبايل أو الإيميل...">
                    </div>
                    <div class="col-md-3">
                        <select id="search_state" class="form-control">
                            <option value="">كل المحافظات</option>
                            @foreach($states as $state)
                                <option value="{{ $state->id }}">{{ $state->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="search_status" class="form-control">
                            <option value="">كل الحالات</option>
                            <option value="1">مفعل</option>
                            <option value="0">موقوف</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button id="btn-search" class="btn btn-primary">بحث</button>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered" style="width:100%" id="customers-table">
                        <thead class="dker">
                            <th>#</th>
                            <th>id</th>
                            <th>بيانات العميل</th>
                            <th>{{ __('Orders') }}</th>
                            <th>{{ __('Pending orders') }}</th>
                            <th>{{ __('Completed orders') }}</th>
                            <th>{{ __('Canceled orders') }}</th>
                            <th>الحالة</th>
                            <th>{{ __('Actions') }}</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets/js/datatables/datatables.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('#customers-table').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "{{ route('customers.list') }}",
                    "type": "GET",
                    "data": function (d) {
                        d.find_q = $('#search_q').val();
                        d.state  = $('#search_state').val();
                        d.status = $('#search_status').val();
                    }
                },
                "columns": [
                    { "data": "i" },
                    { "data": "id" },
                    { "data": "name" },
                    { "data": "orders" },
                    { "data": "pending" },
                    { "data": "completed" },
                    { "data": "canceled" },
                    { "data": "status" },
                    { "data": "actions" },
                ],
                "order": [[1, "desc"]],
                "pageLength": 20,
            });

            $('#btn-search').on('click', function () {
                $('#customers-table').DataTable().ajax.reload();
            });
        });

        function deleteCustomer(id) {
            if (confirm('هل أنت متأكد من حذف هذا العميل؟')) {
                document.getElementById('delete-' + id).submit();
            }
        }

        function changeStatus(id) {
            $.get('{{ url('admin/customers/changeStatus') }}/' + id, function (data) {
                console.log('Status changed');
            });
        }
    </script>
@endsection