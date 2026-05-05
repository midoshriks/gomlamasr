@extends('admin.layout')

@section('title', __('inventories'))

@section('css')
    <!-- DATA TABLES -->
    <link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet"
        type="text/css" />
@endsection
@section('breadcrump')
    <h1>
        {{ __('Inventories Trash') }}
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Dashboard') }}</a></li>
        <li class="active">{{ __('Inventories Trash') }}</li>
    </ol>
@endsection

@section('content')

    <div class="box">
        <div class="box-header">
            <h3 class="box-title">{{ __('Inventories Trash table') }}</h3>
        </div><!-- /.box-header -->

        <div class="box-body" style="overflow-x:auto">
            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Merchant') }}</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Serial Number') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Storehouse') }}</th>
                        <th>{{ __('Total Stock') }}</th>
                        <th>{{ __('Stock') }}</th>
                        <th>{{ __('Selling times') }}</th>
                        <th>{{ __('Hold times') }}</th>
                        <th>{{ __('Pending times') }}</th>
                        <th>{{ __('Canceled times') }}</th>

                        <th width="150px">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inventories as $inventory)
                        <tr>
                            <td>{{ $inventory->id }}</td>
                            <td>
                                @if ($inventory['merchant'])
                                    <a href="{{ route('merchants.show', $inventory->merchant['id']) }}"
                                        class="btn btn-default">
                                        <i class="fa fa-eye"></i> {{ $inventory->merchant['name'] }}
                                    </a>
                                @endif
                            </td>
                            <td>{{ $inventory->product->name_ar }}</td>
                            <td>{{ $inventory->serial_number }}</td>
                            <td>{{ $inventory->type }}</td>
                            <td>{{ __($inventory->storehouse) }}</td>
                            <td>{{ $inventory->total_stock() }}</td>
                            <td>{{ $inventory->stock }}</td>
                            <td>{{ $inventory->selling_times() }}</td>
                            <td>{{ $inventory->hold_times() }}</td>
                            <td>{{ $inventory->pending_times() }}</td>
                            <td>{{ $inventory->canceled_times() }}</td>
                            <td>
                                <button type="button" class="btn btn-success btn-sm"
                                        onclick="restore_product('{{ $inventory->id }}')"><i
                                        class="fa fa-undo"></i></button>
                                <form style="display: inline" method="POST" action="{{ route('inventories.restore', ['id' => $inventory->id]) }}"
                                    id="restore-{{ $inventory->id }}">
                                    @csrf
                                    @method('post')
                                </form>
                                <button type="button" class="btn btn-danger btn-sm"
                                    onclick="delete_product('{{ $inventory->id }}')"><i class="fa fa-trash"></i></button>
                                <form style="display: inline" method="POST" action="{{ route('inventory.archive', ['id' => $inventory->id]) }}"
                                    id="delete-{{ $inventory->id }}">
                                    @csrf
                                    @method('delete')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection


<script>
    function delete_product(id) {
        var confirm = window.confirm('{{ __('Are you sure to delete this record?') }}');
        if (confirm) {
            $('#delete-' + id).submit();
        } else {
            return false;
        }

    }
    function restore_product(id) {
        var confirm = window.confirm('{{ __('Are you sure to restore this record?') }}');
        if (confirm) {
            $('#restore-' + id).submit();
        } else {
            return false;
        }

    }
</script>
