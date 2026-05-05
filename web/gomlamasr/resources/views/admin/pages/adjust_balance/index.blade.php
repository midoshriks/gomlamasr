@extends('admin.layout')

@section('title', __('adjust_balances'))

@section('css')
    <!-- DATA TABLES -->
    <link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet"
        type="text/css" />
@endsection
@section('breadcrump')
    <h1>
        {{ __('Adjust Balance') }} {{__(request()->query('customer'))}}
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Dashboard') }}</a></li>
        <li class="active">{{ __('Adjust Balance ') }}</li>
    </ol>
@endsection

@section('content')
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">{{ __('Adjust Balance table') }} {{__(request()->query('customer'))}}</h3>
                <button type="button" class="btn btn-primary" onclick="create_modal()"
                    style="float:@if (app()->getLocale() == 'ar') left @else right @endif">
                    {{ __('Create') }}
                </button>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Merchant') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Operation') }}</th>
                            <th>{{ __('Reason') }}</th>
                            <th>{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i=1; @endphp
                        @foreach ($adjustBalances as $adjust_balance)
                            <tr>
                                <td>{{ $i }}</td>
                                <td>
                                    @if (isset($adjust_balance['merchant']) && request()->query('customer') == 'merchants')
                                        <a href="{{ route('merchants.show', $adjust_balance->merchant_id) }}"
                                            class="btn btn-info">
                                            <i class="fa fa-eye"></i> {{ $adjust_balance['merchant']['name'] }}
                                        </a>
                                    @endif
                                    @if (isset($adjust_balance['user']) && request()->query('customer') == 'users')
                                        <a href="{{ route('users.show', $adjust_balance->user_id) }}" class="btn btn-info">
                                            <i class="fa fa-eye"></i> {{ $adjust_balance['user']['name'] }}
                                        </a>
                                    @endif
                                </td>
                                <td>{{ $adjust_balance->amount }}</td>
                                <td>{{ __($adjust_balance->operation) }}</td>
                                <td>{{ $adjust_balance->reason }}</td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm"
                                        onclick="delete_adjust('{{ $adjust_balance->id }}')"><i
                                            class="fa fa-trash"></i></button>
                                    <form method="POST" action="{{ route('adjust_balances.destroy', $adjust_balance->id) }}"
                                        id="delete-{{ $adjust_balance->id }}">
                                        @csrf
                                        @method('delete')
                                    </form>
                                </td>
                            </tr>
                            @php $i++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('admin.pages.adjust_balance._form')

@endsection


@section('scripts')
    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>
    @include('admin.pages.adjust_balance.adjust_balance_js')
@endsection
