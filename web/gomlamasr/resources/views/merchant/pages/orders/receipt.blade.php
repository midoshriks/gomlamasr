@extends('merchant.layout')
@section('title', __('Show order'))
@section('css')
    <!-- DATA TABLES -->
    <link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet"
        type="text/css" />
    <style>
        table td,
        th {
            border-radius: 5px;
            text-align: unset;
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
        {{ __('Order') }} #{{ $order->order_id }}
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li><a href="{{ url('merchant/orders') }}"><i class="fa fa-shopping-cart"></i> {{ __('Orders') }}</a></li>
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
                <button type="button" class="btn btn-default" onclick="printOnly('.print-section');"><i class="fa fa-print"></i> {{ __('Print') }}</button>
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
                    <i class="fa fa-globe"></i> {{ __('Order Receipt') }} #{{ $order->order_id }}
                    <small
                        class="@if (app()->getLocale() == 'ar') pull-left @else pull-right @endif">{{ __('Created at') }}:
                        {{ date('d/m/Y', strtotime($order->created_at)) }}</small>
        <small class="@if(app()->getLocale()=='ar') pull-left @else pull-right @endif">{{__('Time')}}: {{date('h:i',strtotime($order->created_at))}}</small>

                </h2>
            </div><!-- /.col -->
        </div>
        <!-- info row -->
        <div class="row invoice-info">
            <div class="col-xs-12">
                <div class="table-responsive">
                    <table class="table table-dark">
                        <thead>
                            <th width="200px" style="white-space: nowrap"></th>
                            <th></th>
                        </thead>
                        <tbody>
                            <tr>
                                <th colspan="2" class="text-center">
                                    {{ $order['user']['brand'] }}
                                </th>
                            </tr>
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
                                        {{ $order->customer->state['name'] }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('City') }}:</th>
                                <td>
                                    @if (isset($order->customer['city']))
                                        {{ $order->customer->city['name'] }}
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
                                <th>{{ __('notes') }}:</th>
                                <td>{{ $order->customer->note }}</td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div><!-- /.col -->

        </div><!-- /.row -->
        <hr>
        <!-- Table row -->
        <div class="row">
            <div class="col-xs-12">
                <table class="table order_products">
                    <thead>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('ProductID') }}</th>
                        <th>{{ __('Serial Number') }}</th>
                        <th>{{ __('Weight') }}</th>
                        <th width="200px">{{ __('Quantity') }}</th>
                        <th width="200px">{{ __('Return quantity') }}</th>
                        <th width="200px">{{ __('Price') }}</th>
                    </thead>
                    <tbody>
                        @foreach ($order->order_products as $order_product)
                            <tr>
                                <td>{{ $order_product['product']['name'] }}</td>
                                <td>{{ $order_product['product']['InventoryId'] }}</td>
                                <td>{{ $order_product['product']['serial_number'] }}</td>
                                <td>{{ $order_product['product']['product']['weight'] }}</td>
                                <td>{{ $order_product->quantity }}</td>
                                <td>{{ $order_product->return_quantity }}</td>
                                <td>{{ price($order_product->total_commission + $order_product->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>
                            <th></th>
                            <th colspan="4" style="font-size:16px;background-color:#E0E0E0">{{ __('Order Summary') }}
                            </th>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <th colspan="2" style="background-color:#F8F8F8">{{ __('Subtotal') }}:</th>
                            <td colspan="2" style="background-color:#F8F8F8">
                                {{ price($order->subtotal + $order->commission) }}</td>
                        </tr>

                        <tr>
                            <td></td>
                            <td></td>
                            <th colspan="2" style="background-color:#F8F8F8">{{ __('Shipping') }}:</th>
                            <td colspan="2" style="background-color:#F8F8F8">{{ price($order->shipping) }}</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <th colspan="2" style="background-color:#F8F8F8">{{ __('Overweight Total Price') }}:</th>
                            <td colspan="2" style="background-color:#F8F8F8">{{ price($order->overweight_price) }}</td>
                        </tr>
                        <tr>

                            <td></td>
                            <td></td>
                            <th colspan="2" style="background-color:#F8F8F8">{{ __('Total') }}:</th>
                            <td colspan="2" style="background-color:#F8F8F8">{{ price($order->total) }}</td>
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
    <section class="print-section invoice direction" style="display: none;" id='DivIdToPrint'>
        <!-- title row -->
        <div class="row">
            <div class="col-sm-6">
                <h2 class="page-header">
                    Gomlamasr.com
                    {{-- <i class="fas fa-globe"></i> --}}
                    <small class="float-right">{{ __('data today') }}: {{ date('Y-m-d') }}</small>
                </h2>
            </div>
            <!-- /.col -->
        </div>
        <!-- info row -->
        <div class="row invoice-info" style="text-align: right;">
            <div class="col-lg-12">
                <div class="col-sm-4 invoice-col">
                    <strong>{{ __('Request data') }}</strong>
                    <address>
                        <b>{{ __('Order date') }}:</b> {{ date('d/m/Y', strtotime($order->created_at)) }}<br>
                        <b>{{ __('Time') }} :</b> {{ date('h:i') }}<br>
                        <b>{{ __('Order Receipt') }}:</b> #{{ $order->order_id }}<br>
                        <b>{{ __('Order time') }} :</b> {{ date('h:i', strtotime($order->created_at)) }}<br>
                        <strong>{{ $order['user']['brand'] }}</strong><br>
                    </address>
                </div>
                <!-- /.col -->
                <div class="col-lg invoice-col" style="text-align: right;">
                    <strong>{{ __('Customer Info') }}</strong>
                    <address style="text-align: right;">
                        <strong>{{ __('Name') }}</strong> : {{ $order->customer->name }}<br>

                        <strong>{{ __('State') }}</strong> : @if (isset($order->customer['state']))
                            {{ $order->customer->state['name'] }}
                        @endif
                        <strong>{{ __('City') }}</strong> : @if (isset($order->customer['city']))
                            {{ $order->customer->city['name'] }}
                        @endif <br>

                        <strong>{{ __('Street') }}</strong> : {{ $order->customer->street }}
                        <strong>{{ __('Flat') }}</strong> : {{ $order->customer->flat }}<br>

                        <strong>{{ __('Phone') }}</strong> :
                        {{ $order->customer->phone }} _-_
                        {{ $order->customer->phone_2 }}<br>
                    </address>
                </div>
                <!-- /.col -->
            </div><!-- /.col -->
        </div>
        <!-- /.row -->

        <!-- Table row -->
        <div class="row">
            <div class="col-12 table-responsive">
                {{-- <table class="table order_products"> --}}
                <table class="table table-striped">

                    <thead>
                        <th>{{ __('ProductID') }}</th>
                        <th width="200px">{{ __('Product') }}</th>
                        {{-- <th width="25%">
                            {{ __('Description') }}
                        </th> --}}
                        <th>{{ __('Weight') }}</th>
                        <th width="200px">{{ __('Quantity') }}</th>
                        <th width="200px">{{ __('Price') }}</th>
                    </thead>
                    <tbody>
                        @foreach ($order->order_products as $order_product)
                            <tr>
                                <td>{{ $order_product['product']['InventoryId'] }}</td>
                                <td>
                                    {{ $order_product['product']['name'] }} <br>
                                    <dl>
                                        @foreach ($order_product['options'] as $product_option)
                                            <li>
                                                {{ $product_option['option']->option['attribute']['name'] }} :
                                                {{ $product_option['option']->option['name'] }}
                                            </li>
                                        @endforeach
                                    </dl>
                                </td>
                                <td>{{ $order_product['product']['product']['weight'] }}</td>
                                <td>{{ $order_product->quantity }}</td>
                                {{-- <td>{{ formated_price($order_product->total_product_price_with_site_commission_and_marketer) }} --}}
                                <td>{{ price($order_product->total_commission + $order_product->subtotal) }}</td>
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
            <!-- accepted payments column -->
            {{-- <div class="col-6">
        <p class="lead">Payment Methods:</p>
        <img src="../../dist/img/credit/visa.png" alt="Visa">
        <img src="../../dist/img/credit/mastercard.png" alt="Mastercard">
        <img src="../../dist/img/credit/american-express.png" alt="American Express">
        <img src="../../dist/img/credit/paypal2.png" alt="Paypal">

        <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
          Etsy doostang zoodles disqus groupon greplin oooj voxy zoodles, weebly ning heekya handango imeem plugg dopplr
          jibjab, movity jajah plickers sifteo edmodo ifttt zimbra.
        </p>
      </div> --}}
            <!-- /.col -->

            <div class="col-6">
                <p class="lead">{{ __('Created at') }}:</b> {{ date('d/m/Y', strtotime($order->created_at)) }}</p>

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
                                {{ price($order->subtotal + $order->commission) }}</td>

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
                            <td colspan="2" style="background-color:#F8F8F8">{{ price($order->total) }}</td>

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


    @include('merchant.pages.orders.status_modal')

@endsection

@section('scripts')
    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>
    <!-- DATA TABES SCRIPT -->
    <script src="{{ URL::asset('assets/admin/plugins/datatables/jquery.dataTables.js') }}" type="text/javascript">
    </script>
    <script src="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.js') }}" type="text/javascript">
    </script>
    @include('merchant.pages.orders.order_js')
@endsection
