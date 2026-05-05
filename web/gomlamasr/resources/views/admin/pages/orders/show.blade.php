@extends('admin.layout')

@section('title', __('Show order'))

@section('css')

    <!-- DATA TABLES -->

    <link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet"
        type="text/css" />

    <style>
        table td,
        th {

            border-radius: 5px;

            font-weight: 1000 !important;

            font-size: 15px;

        }

        .order_products thead th {

            text-align: center
        }

        .order_products tbody td {

            text-align: center
        }
    </style>

@endsection

@section('breadcrump')

    <h1>

        {{ __('Order') }} #{{ $order->id }}

    </h1>

    <ol class="breadcrumb direction">

        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>

        <li><a href="{{ url('admin/orders') }}"><i class="fa fa-shopping-cart"></i> {{ __('Orders') }}</a></li>

        <li class="active">{{ __('Order') }} #{{ $order->order_id }}</li>

    </ol>

@endsection



@section('content')

    <!-- Main content -->

    <section class="invoice direction">

        <!-- title row -->

        <div class="row no-print">

            <div class="col-xs-12">

                {{-- @20250416 --}}
                <button type="button" class="btn btn-default" onclick="printOnly('.print-section');"><i
                        class="fa fa-print"></i> {{ __('Print') }}</button>

                {{-- <button type="button" class="btn btn-default" id='btn' value='Print' onclick='printDiv();'><i class="fa fa-print"></i> {{__('Print')}}</button> --}}
                {{-- @20250416 --}}
                {{-- <button type="button" class="btn btn-default" onclick="print_order()"><i class="fa fa-print"></i> {{__('Print')}}</button> --}}

                <a class="btn btn-primary" href="{{ route('orders.edit', $order->id) }}"
                    style="@if (app()->getLocale() == 'en') float:right @else float:left; @endif"><i
                        class="fa fa-edit"></i> {{ __('Edit') }}</a>

            </div>

        </div>

        <hr>

        <div class="row">

            <div class="col-xs-12">

                <h2 class="page-header direction">

                    <i class="fa fa-globe"></i> {{ __('Order details') }} #{{ $order->order_id }}

                    <small
                        class="@if (app()->getLocale() == 'ar') pull-left @else pull-right @endif">{{ __('Created at') }}
                        :
                        {{-- @20250605 --}}
                        {{-- {{ date('d/m/Y', strtotime($order->created_at)) }}</small> --}}
                        {{ date('d/m/Y', strtotime($order->created_at->setTimezone('Africa/Cairo')->toDateTimeString())) }}</small>

                </h2>

            </div><!-- /.col -->

        </div>

        <!-- info row -->

        <div class="row invoice-info">

            <div class="col-xs-6">

                <div class="table-responsive">

                    <table class="table table-dark">

                        <thead>

                            <th width="200px" style="white-space: nowrap"></th>

                            <th></th>

                        </thead>

                        <tbody>

                            <tr>

                                <th colspan="2" style="background-color:#F5F5F5">{{ __('Customer Info') }}</th>

                            </tr>
                            <tr>

                                <th>{{ __('Name') }}:</th>

                                <td>{{ $order->customer->name }}</td>

                            </tr>

                            <tr>

                                <th>{{ __('Phone') }}:</th>

                                <td>{{ $order->customer->phone }}</td>

                            </tr>

                            <tr>

                                <th>{{ __('Alternative Phone') }}:</th>

                                <td>{{ $order->customer->phone_2 }}</td>

                            </tr>

                            <tr>

                                <th>{{ __('State') }}:</th>

                                <td>
                                    @if (isset($order->customer['state']))
                                        {{ $order->customer['state']['name'] }}
                                    @endif
                                </td>

                            </tr>

                            <tr>

                                <th>{{ __('City') }}:</th>

                                <td>
                                    @if (isset($order->customer['city']))
                                        {{ $order->customer['city']['name'] }}
                                    @endif
                                </td>

                            </tr>

                            <tr>

                                <th>{{ __('Street') }}:</th>

                                <td>{{ $order->customer->street }}</td>

                            </tr>

                            <tr>

                                <th>{{ __('House') }}:</th>

                                <td>{{ $order->customer->home }}</td>

                            </tr>

                            <tr>

                                <th>{{ __('Flat') }}:</th>

                                <td>{{ $order->customer->flat }}</td>

                            </tr>

                            <tr>

                                <th>{{ __('Brand') }}:</th>

                                <td>{{ $order->brand }}</td>

                            </tr>

                            <tr>

                                <th>{{ __('notes') }}:</th>

                                <td>{{ $order->customer->note }}</td>

                            </tr>

                        </tbody>


                    </table>

                </div>

            </div><!-- /.col -->


            <div class="col-xs-6">

                <div class="table-responsive">

                    <table class="table table-dark">

                        <tr>

                            <th colspan="2" style="background-color:#F5F5F5">{{ __('User Info') }}</th>

                            @if (isset($order['user']))
                                <a href="{{ route('users.show', $order['user']['id']) }}"
                                    class="btn btn-info btn-sm no-print" style="float:right"><i class="fa fa-eye"></i>

                                </a>
                            @endif

                            </th>

                        </tr>

                        <tr>

                            <th width="30%">{{ __('Name') }}:</th>

                            <td>{{ $order['user']['name'] }}</td>

                        </tr>

                        <tr>

                            <th width="30%">{{ __('Email') }}:</th>

                            <td>{{ $order['user']['email'] }}</td>

                        </tr>

                        <tr>

                            <th width="30%">{{ __('Phone') }}:</th>

                            <td>{{ $order['user']['phone'] }}</td>

                        </tr>

                        <tr>

                            <th width="30%">{{ __('State') }}:</th>

                            <td>
                                @if (isset($order['user']['state']))
                                    {{ $order['user']['state']['name'] }}
                                @endif
                            </td>

                        </tr>

                        <tr>

                            <th width="30%">{{ __('City') }}:</th>

                            <td>
                                @if (isset($order['user']['city']))
                                    {{ $order['user']['city']['name'] }}
                                @endif
                            </td>

                        </tr>

                        <tr>

                            <th>{{ __('Commission') }}:</th>

                            <td>{{ price($order->commission) }}</td>

                        </tr>

                        <tr>

                            <th>{{ __('Total balance') }}:</th>

                            <td>{{ price($order['user']['total_balance']) }}</td>

                        </tr>

                    </table>

                </div>

            </div><!-- /.col -->

        </div><!-- /.row -->

        <hr>

        <div class="row">

            <h4>{{ __('Seller Comment') }} :</h4>

            <p>

                {{ $order['comment'] }}

            </p>

        </div>

        <hr>

        <!-- Table row -->

        <div class="row">

            <div class="col-xs-12 table-responsive">

                <table class="table order_products table-sm table-bordered">

                    <thead>
                        <th width="20%">{{ __('Product') }}</th>
                        <th width="30%">
                            {{ __('Description') }}
                        </th>
                        <th width="">{{ __('Type') }}</th>
                        <th width="10%">{{ __('ProductID') }}</th>
                        <th width="">{{ __('Weight') }}</th>
                        <th width="">{{ __('Quantity') }}</th>
                        <th width="">{{ __('Return quantity') }}</th>
                        <th width="10%">{{ __('Price') }}</th>
                        <th width="15%">{{ __('Site commission') }}</th>
                        <th width="15%">{{ __('Total commission') }}</th>
                        <th width="15%">{{ __('Subtotal') }}</th>
                        <th width="15%">{{ __('Merchant Info') }}</th>
                    </thead>

                    <tbody>
                        @foreach ($order->order_products as $key => $order_product)
                            <tr>
                                {{-- @dd($order_product) --}}
                                <td>{{ $order_product['product']['name'] }}</td>
                                <td>
                                    <dl>
                                        @foreach ($order_product['options'] as $product_option)
                                            <li>
                                                {{ $product_option['option']->option['attribute']['name'] }} :
                                                {{ $product_option['option']->option['name'] }}
                                            </li>
                                        @endforeach
                                    </dl>
                                </td>
                                <td>{{ $order_product['product']['type'] }}</td>
                                <td>{{ $order_product['product']['InventoryId'] }}</td>
                                <td>{{ $order_product['product']['weight'] }}</td>

                                <td>{{ $order_product->quantity }}</td>
                                <td>{{ $order_product->return_quantity }}</td>

                                {{-- 20250505 --}}
                                {{-- @if ($order_product->quantity >= $inventory->offer_limit)
                                    <td>{{ price($order_product->product_price) }}</td>
                                @else
                                    <td>{{ price($inventory->price) }}</td>
                                @endif --}}
                                <td>{{ price($order_product->product_price) }}</td>
                                {{-- 20250505 --}}

                                <td>{{ price($order_product->site_commission) }}</td>
                                <td>{{ price($order_product->total_commission) }}</td>
                                <td>{{ $order_product->total_product_price }}</td>
                                <td>
                                    <span
                                        class="storehouse">{{ __('Storehouse ' . $order_product->product->storehouse) }}</span>
                                    <a href="{{ route('merchants.show', $order_product->product->merchant->id) }}"
                                        class="btn btn-info btn-sm no-print"><i class="fa fa-eye"></i>
                                        {{ $order_product->product->merchant->name }}</a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                    <tfoot>

                        <tr>

                            <td></td>

                            <td></td>

                            <td></td>

                            <th colspan="6" style="font-size:16px;background-color:#E0E0E0">{{ __('Order Summary') }}
                            </th>

                        </tr>

                        <tr>

                            <td></td>

                            <td></td>

                            <td></td>

                            <th colspan="3" style="background-color:#F8F8F8">{{ __('Subtotal') }}:</th>

                            <td colspan="3" style="background-color:#F8F8F8">
                                {{ price($order->total_order_product_with_commission) }}
                            </td>
                        </tr>
                        <tr>

                            <td></td>

                            <td></td>

                            <td></td>

                            <th colspan="3" style="background-color:#F8F8F8">{{ __('Commission') }}:</th>

                            <td colspan="3" style="background-color:#F8F8F8">{{ price($order->commission) }}</td>

                        </tr>

                        <tr>

                            <td></td>

                            <td></td>

                            <td></td>


                            <th colspan="3" style="background-color:#F8F8F8">{{ __('Shipping') }}:</th>

                            <td colspan="3" style="background-color:#F8F8F8">{{ price($order->shipping) }}</td>

                        </tr>

                        <tr>

                            <td></td>

                            <td></td>

                            <td></td>


                            <th colspan="3" style="background-color:#F8F8F8">{{ __('Overweight Total Price') }}:</th>

                            <td colspan="3" style="background-color:#F8F8F8">{{ price($order->overweight_price) }}</td>

                        </tr>

                        <tr>

                            <td></td>

                            <td></td>

                            <td></td>


                            <th colspan="3" style="background-color:#F8F8F8">{{ __('Total') }}:</th>

                            <td colspan="3" style="background-color:#F8F8F8">
                                {{ price($order->total_order_price) }}
                            </td>

                        </tr>


                    </tfoot>

                </table>

            </div><!-- /.col -->

        </div><!-- /.row -->

        <!-- this row will not appear when printing -->


    </section><!-- /.content -->

    <div class="clearfix"></div>

    {{-- @20250416 --}}
    <!-- Print Pall -->
    {{-- style="display: none;" --}}
    <section class="print-section invoice direction" id='DivIdToPrint'  style="display: none">
        <!-- title row -->
        <div class="row">
            <div class="col-sm-12">
                <h2 class="page-header">
                    Gomlamasr.com
                    {{-- <i class="fas fa-globe"></i> --}}
                </h2>
            </div>
            <!-- /.col -->
        </div>
        <!-- info row -->
        <div class="row">
            <div class="col-md-6" style="text-align: right; float:right">
                <b> {{ __('Order details') }}:</b> #{{ $order->order_id }}
            </div>
            <div class="col-md-6" style="text-align: left; float:left">
                {{-- @20250605 --}}
                {{-- <b>{{ __('Order date') }}:</b> {{ date('d/m/Y  h:i', strtotime($order->created_at)) }} --}}
                <b>{{ __('Order date') }}:</b>
                {{ date('d/m/Y  h:i', strtotime($order->created_at->setTimezone('Africa/Cairo')->toDateTimeString())) }}
            </div>
            <div class="col-lg-12">
                <div style="text-align: center">

                    <strong>{{ $order['user']['brand'] }}</strong>
                </div>
                <hr>
                <!-- /.col -->
                <div class="col-lg">
                    <strong>{{ __('Customer Info') }}</strong>
                    <address style="text-align: right;">
                        <strong>{{ __('Name') }}</strong> : {{ $order->customer->name }}<br>

                        <strong>{{ __('Address') }}</strong> : @if (isset($order->customer['state']))
                            {{ $order->customer->state['name'] }}
                        @endif
                        @if (isset($order->customer['city']))
                            - {{ $order->customer->city['name'] }}
                        @endif
                        - {{ $order->customer->street }} - {{ $order->customer->home }} -
                        {{ $order->customer->flat }}<br>


                        <strong>{{ __('Phone') }}</strong> :
                        {{ $order->customer->phone }} |
                        {{ $order->customer->phone_2 }}<br>

                        <strong>{{ __('notes') }}</strong> :
                        {{ $order->customer->note }}<br>

                    </address>
                </div>
                <!-- /.col -->
            </div><!-- /.col -->
        </div>
        <!-- /.row -->

        <!-- Table row -->
        <div class="row">
            <div class="col-12 table-responsive">
                {{-- @20250615 --}}
                {{-- <table class="table order_products"> --}}
                <table class="table table-striped" style="text-align: center; margin: auto;">
                    <thead class="text-center">
                        <th width="200px">{{ __('ProductID') }}</th>
                        <th width="400px">{{ __('Product') }}</th>
                        <th width="200px">{{ __('Price') }}</th>
                        <th width="50px">{{ __('Weight') }}</th>
                        {{-- <th width="200px">{{ __('Quantity') }}</th> --}}
                        <th width="200px">{{ __('Subtotal') }}</th>
                    </thead>
                    <tbody class="text-center">
                        @foreach ($order->order_products as $order_product)
                            <tr>
                                <td>{{ $order_product['product']['InventoryId'] }}</td>
                                <td>
                                    {{-- @20250616 --}}
                                    <div style="display: inline-flex; margin-right: 16px;">
                                        {{ $order_product['product']['name'] }} <br>
                                        @foreach ($order_product['options'] as $product_option)
                                            {{ $product_option['option']->option['name'] }},
                                        @endforeach
                                        <h4 style=" margin-right: 16px;">
                                            &times; {{ $order_product->quantity }}
                                        </h4>
                                    </div>
                                </td>
                                <td>{{ price($order_product->product_price + $order_product->site_commission + $order_product->commission) }}
                                </td>
                                <td>{{ @$order_product['product']['weight'] }}</td>
                                {{-- <td>{{ $order_product->quantity }}</td> --}}
                                <td>{{ price($order_product->total_product_price_with_site_commission_and_marketer) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->

        <div class="row">
            <div class="col-6">
                <div class="table-responsive" style="justify-items: center;">
                    <table class="table text-center" style="width: 40%;">
                        <tr>
                            <th colspan="4" style="font-size:16px;background-color:#E0E0E0">{{ __('Order Summary') }}
                            </th>
                        </tr>
                        <tr>
                            <th colspan="2" style="background-color:#F8F8F8">{{ __('Subtotal') }}:</th>
                            <td colspan="2" style="background-color:#F8F8F8">
                                {{-- {{ price($order->total_order_product_with_commission_and_marketer) }}</td> --}}
                                {{ price($order->subtotal) }}
                        </tr>

                        <tr>
                            <th colspan="2" style="background-color:#F8F8F8">{{ __('Shipping') }}:</th>
                            <td colspan="2" style="background-color:#F8F8F8">{{ price($order->shipping) }}</td>
                        </tr>
                        <tr>
                            <th colspan="2" style="background-color:#F8F8F8">{{ __('Overweight Total Price') }}:</th>
                            <td colspan="2" style="background-color:#F8F8F8">{{ price($order->overweight_price) }}
                            </td>
                        </tr>
                        <tr>
                            <th colspan="2" style="background-color:#F8F8F8">{{ __('Total') }}:</th>
                            {{-- <td colspan="2" style="background-color:#F8F8F8">{{ price($order->total_order_price) }} --}}
                            <td colspan="2" style="background-color:#F8F8F8">{{ price($order->total) }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    {{-- @20250416 --}}

    @include('admin.pages.orders.status_modal')

@endsection



@section('scripts')

    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>

    <!-- DATA TABES SCRIPT -->

    <script src="{{ URL::asset('assets/admin/plugins/datatables/jquery.dataTables.js') }}" type="text/javascript">
    </script>

    <script src="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.js') }}" type="text/javascript">
    </script>

    @include('admin.pages.orders.order_js')

@endsection
