@extends('merchant.layout')
@section('title', __('Payments Details'))
@section('css')
    <!-- DATA TABLES -->
    <link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('assets/front/css/about.css') }}" rel="stylesheet">

@endsection

@section('breadcrump')
    <h1>
        {{ __('Payments Details') }}
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Dashboard') }}</a></li>
        <li class="active">{{ __('Payments Details') }}</li>
    </ol>
@endsection

@section('content')
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">{{ __('Adjust Balance table') }} {{ request()->query('customer') }}</h3>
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
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Operation') }}</th>
                            <th>{{ __('Reason') }}</th>
                            <th>{{ __('Created_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i=1; @endphp
                        @foreach ($adjustBalances as $adjust_balance)
                            <tr>
                                <td>{{ $i }}</td>

                                <td>{{ $adjust_balance->amount }}</td>
                                <td>{{ $adjust_balance->operation }}</td>
                                <td>{{ $adjust_balance->reason }}</td>
                                <td>{{ $adjust_balance->created_at }}</td>
                            </tr>

                            @php $i++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
