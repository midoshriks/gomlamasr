@extends('admin.layout')
@section('title', __('Merchant Payments '))
@section('css')
    <!-- DATA TABLES -->
    <link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet"
        type="text/css" />
@endsection
@section('breadcrump')
    <h1>
        {{ __('Merchant Payments') }}
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Dashboard') }}</a></li>
        <li class="active">{{ __('Merchant Payments ') }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">{{ __('Payments table') }}</h3>
                    {{-- <button class="btn btn-primary" onclick="create_payment()"  style="float:@if (app()->getLocale() == 'ar') left @else right @endif">
                  {{__('Create')}}
              </button> --}}
                </div><!-- /.box-header -->
                <div class="box-body" style="overflow-x:auto">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Payment request no.') }}</th>
                                <th>{{ __('Merchant') }}</th>
                                <th>{{ __('User available balance') }}</th>
                                <th>{{ __('Request amount') }}</th>
                                <th>{{ __('Payment Method') }}</th>
                                <th>{{ __('Payment status') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i=1; @endphp
                            @foreach ($payment_requests as $payment_request)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>#{{ $payment_request['id'] }}</td>
                                    <td>
                                        @if (isset($payment_request['merchant']))
                                            <a href="{{ route('merchants.show', $payment_request->merchant_id) }}"
                                                class="btn btn-info">
                                                <i class="fa fa-eye"></i> {{ $payment_request['merchant']['name'] }}
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if (isset($payment_request['merchant']))
                                            {{ formated_price($payment_request['merchant']['total_balance']) }}
                                        @endif
                                    </td>
                                    <td>{{ formated_price($payment_request->amount) }}</td>
                                    <th>{{ __(optional($payment_request['payment_method'])['name']) }}</th>
                                    <th>
                                        @if ($payment_request['paid'])
                                            <span class="text-success">{{ __('paid') }}</span>
                                        @else
                                            <span class="text-danger">{{ __('unpaid') }}</span>
                                        @endif
                                    </th>
                                    <td>
                                        <a href="{{ route('payments_merchants.show', $payment_request['id']) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="/admin/payments_merchants/{{ $payment_request['merchant']->id }}/details"
                                            class="btn btn-info btn-sm">
                                            <i class="fa fa-info"></i>
                                        </a>
                                        <form method="POST"
                                            action="{{ route('payments_merchants.update', $payment_request['id']) }}"
                                            style="display: inline">
                                            @csrf
                                            @method('put')
                                            @if ($payment_request['paid'])
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-times"></i> {{ __('Unpay') }}
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa fa-check"></i> {{ __('Pay') }}
                                                </button>
                                            @endif
                                        </form>

                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="delete_payment('{{ $payment_request->id }}')"><i
                                                class="fa fa-trash"></i></button>

                                        <form method="POST"
                                            action="{{ route('payments_merchants.destroy', $payment_request->id) }}"
                                            id="delete-{{ $payment_request->id }}">
                                            @csrf
                                            @method('delete')
                                        </form>
                                    </td>
                                </tr>
                                @php $i++; @endphp
                            @endforeach

                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div><!-- /.col -->
    </div><!-- /.row -->
    @include('admin.pages.payments._form')
@endsection

@section('scripts')
    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>
    @include('admin.pages.payments.index_js')
@endsection
