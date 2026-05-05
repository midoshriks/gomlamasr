@extends('front.pages.account.index')
@section('account_title')
    {{ __('Orders') }}
@endsection
@section('css')
    <link href="{{ url('assets/front/css/about.css') }}" rel="stylesheet">
@endsection
@section('account_content')
    <main>
        <div class="content">
            <div class="row justify-content-center" style="margin-top:10px;">
                <div class="col-lg-4 col-md-4">
                    <div class="box_feat">
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[1] }}">{{ __('pending orders') }}</h3>
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[1] }}">{{ $pending_count }}</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="box_feat">
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[4] }};">{{ __('Hold orders') }}</h3>
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[4] }};">{{ $hold_count }}</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 bg-success text-white">
                    <div class="box_feat">
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[2] }};">{{ __('Canceled') }}</h3>
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[2] }};">{{ $canceled_count }}</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="box_feat">
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[5] }};">{{ __('Confirmed orders') }}</h3>
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[5] }};">{{ $confirmed_count }}</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="box_feat">
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[6] }};">{{ __('Sending') }}</h3>
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[6] }};">{{ $shipping_count }}</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="box_feat">
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[3] }};">{{ __('Delivered') }}</h3>
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[3] }};">{{ $delivered_count }}</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="box_feat">
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[7] }};">
                            {{ __('The price is being received') }}</h3>
                        <h3 style="color:{{ \App\Models\Order::getStatusColor()[7] }};">
                            {{ $the_price_being_received_count }}</h3>
                    </div>
                </div>

                {{-- <div class="col-lg-4 col-md-4">
            <div class="box_feat">
              <h3 style="color:{{\App\Models\Order::getStatusColor()[7]}};">{{__('Commission Paid')}}</h3>
              <h3 style="color:{{\App\Models\Order::getStatusColor()[7]}};">{{$canceled_count}}</h3>
            </div>
          </div> --}}

            </div>
            <div class="row mb-4">
                <div class="col-lg-4 m-auto">
                    <label for="status">{{ __('Status') }}</label>
                    <select name="" id="status" class="form-control">
                        <option value="">{{ __('All') }}</option>
                        @foreach ($statuses as $status)
                            <option value="{{ __($status['name']) }}">{{ __($status['name']) }}</option>
                        @endforeach

                    </select>
                </div>
            </div>
            <div class="row" style="overflow-x:auto">
                <table class="table table-striped text-center" id="orders_table">
                    <thead>
                        <tr>
                            <th>
                                #
                            </th>
                            <th>
                                   طلب رقم
                            </th>
                            <th>
                                {{ __('Customer Name') }}
                            </th>
                            <th>
                                {{ __('Commission') }}
                            </th>
                            <th>
                                {{ __('Status') }}
                            </th>
                            <th>
                                {{ __('Created at') }}
                            </th>
                            <th>
                                {{ __('Details') }}
                            </th>
                            <th>
                                {{ __('Edit Order') }}
                            </th>
                            <th class="text-center" width="220px">
                                {{ __('Change Status') }}
                            </th>
                            <th class="text-center">
                                {{ __('Return Product') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1
                        @endphp
                        @foreach ($orders as $order)
                            <tr>
                                <td>
                                    {{ $i }}
                                    @php
                                        $i++
                                    @endphp
                                </td>
                                <td>#{{ $order->order_id }}</td>
                                <td>
                                    {{ $order->customer->name }}
                                    <br>
                                    <a href="https://wa.me/+2{{ $order->customer->phone }}"><img style="width: 20px;"
                                            src="data:image/png;base64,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"
                                            alt="" class="lazy"></a>
                                    {{ $order->customer->phone }}
                                    <br>
                                    عدد الطلبات: {{ $order->customer->orders->where('user_id', auth()->user()->id)->count() }}
                                </td>

                                <td>{{ formated_price($order->commission) }}</td>
                                <td style="color:{{ $order->statusColor() }}"><b>{{ $order->getStatus() }}</b></td>
                                <td>{{ date('d/m/Y', strtotime($order->created_at)) }}</td>
                                <td>
                                    <a href="{{ route('order_details', $order->id) }}"><i class="ti-zoom-in"
                                            style="font-size:30px"></i></a>
                                </td>
                                <td>
                                    @if ($order['status'] == 1)
                                        <a href="{{ route('edit_order', $order->id) }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @else
                                        <span>{{ __('Not Available') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <ul class="list-type-none" style="padding:0px">
                                        @if ($order->status == 1)
                                            <li class="display-inline">
                                                <a href="{{ route('cancel_order', $order->id) }}"
                                                    class="btn btn-danger btn-sm"><i class="fa fa-ban"></i>
                                                    {{ __('Cancel') }}</a>
                                            </li>
                                            <li class="display-inline">
                                                <a href="{{ route('hold_order', $order->id) }}"
                                                    class="btn btn-primary btn-sm"><i class="fa fa-pause"></i>
                                                    {{ __('Hold') }}</a>
                                            </li>
                                        @elseif($order->status == 4)
                                            <li class="display-inline">
                                                <a href="{{ route('cancel_order', $order->id) }}"
                                                    class="btn btn-danger btn-sm"><i class="fa fa-ban"></i>
                                                    {{ __('Cancel') }}</a>
                                            </li>
                                            <li class="display-inline">
                                                <a href="{{ route('resume_order', $order->id) }}"
                                                    class="btn btn-primary btn-sm"><i class="fa fa-play"></i>
                                                    {{ __('Resume') }}</a>
                                            </li>
                                        @else
                                            <li>
                                                <p class="text-center">{{ __('Not Available') }}</p>
                                            </li>
                                        @endif
                                    </ul>
                                </td>
                                <td>
                                    @if ($order['status'] == 3 || $order['status'] == 7)
                                        <a href="{{ route('orders.return_products', $order['id']) }}">
                                            <i class="fa fa-undo"></i>
                                        </a>
                                    @else
                                        <p class="text-center">{{ __('Not Available') }}</p>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </main>
@endsection
@section('account_scripts')
    <script>
        $(document).ready(function() {
            $('#orders').addClass('active');

            var table = $("#orders_table").DataTable({
                "bPaginate": true,
                "bLengthChange": true,
                "bFilter": true,
                "bSort": false,
                "bInfo": false,
                "bAutoWidth": false,
                @if (app()->getLocale() == 'ar')
                    "language": {
                        "lengthMenu": "عرض _MENU_ طلبات فى الصفحه",
                        "search": "بحث:",
                        "paginate": {
                            "first": "الأولى",
                            "last": "الأخيره",
                            "next": "التاليه",
                            "previous": "السابقه"
                        },
                        "zeroRecords": "لا يوجد طلبات",
                    }
                @endif
            });

            $('#status').change(function() {
                var search_text = $('#status').val();
                if (search_text) {
                    table
                        .columns(3)
                        .search(search_text, true, false)
                        .draw();
                } else {
                    table
                        .columns()
                        .search('')
                        .draw();

                }
            });
        });
    </script>
@endsection
