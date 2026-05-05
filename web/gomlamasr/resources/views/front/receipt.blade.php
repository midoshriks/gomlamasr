@extends('front.layout')
@section('title')
{{ __('Your bills are at your fingertips at any time') }}
@endsection
@section('css')
<link href="{{ url('assets/front/css/cart.css') }}" rel="stylesheet">
<link href="{{ url('assets/front/css/checkout.css') }}" rel="stylesheet">
<style>
    .invoice {
    position: relative;
    background: #fff;
    border: 1px solid #f4f4f4;
    padding: 20px;
    margin: 10px 25px;
}
.direction {
    direction: rtl;
}
.page-header {
    padding-bottom: 9px;
    margin: 40px 0 20px;
    border-bottom: 1px solid #eee;
    text-align: right;
}
.page-header {
    margin: 10px 0 20px 0;
    font-size: 22px;
}
b, strong {
    font-weight: bold;
}
</style>
@endsection
@section('content')
<main class="bg_gray">
    <div class="container margin_30">
        <!-- /page_header -->
        <div class="row rtl" style="background-color: white;padding:30px;">
            <button type="button" class="btn btn-default" onclick="printOnly('.print-section');"><i class="fa fa-print"></i>
                {{ __('Print') }}</button>
        </div>
        <br>
        <!-- /cart_actions -->
        <div id="print" style="background-color: white;font-weight: bold">
            <div class="row rtl " style="background-color: white;padding:30px;">
                <div style="display: contents;">
                    <div class="col-md-6">
                        <h4 class="page-header direction">
                            <p>{{ __('Order Receipt') }} #{{ $order->order_id }}</p>
                        </h4>
                    </div><!-- /.col -->
                    <div class="col-md-6">
                        <h4 class="page-header direction">
                            <small
                                class="@if (app()->getLocale() == 'ar') pull-left @else pull-right @endif">{{ __('Created at') }}
                                : {{ date('d/m/Y', strtotime($order->created_at)) }} :
                                {{ date('h:i', strtotime($order->created_at)) }}</small>
                        </h4>
                    </div><!-- /.col -->
                </div>

                <table class="table table-dark" style="18px:18px;font-weight:bold;">
                    <tbody>
                        <tr>
                            <th colspan="2" class="text-center">
                                {{ $order['user']['brand'] }}
                            </th>
                        </tr>
                        <tr>
                            <th colspan="2" style="background-color:#F5F5F5 !important;">{{ __('Customer Info') }}
                            </th>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('Name') }}:</th>
                            <td>{{ $order->customer->name }}</td>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('Phone') }}:</th>
                            <td>{{ $order->customer->phone }}</td>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('Alternative Phone') }}:</th>
                            <td>{{ $order->customer->phone_2 }}</td>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('State') }}:</th>
                            <td>
                                @if (isset($order->customer->state->name))
                                {{ $order->customer->state->name }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('City') }}:</th>
                            <td>
                                @if (isset($order['customer']['city']))
                                {{ $order->customer->city['name'] }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('Street') }}:</th>
                            <td>{{ $order->customer->street }}</td>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('House') }}:</th>
                            <td>{{ $order->customer->home }}</td>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('Flat') }}:</th>
                            <td>{{ $order->customer->flat }}</td>
                        </tr>
                        <tr>
                            <th style="width:250px;">{{ __('notes') }}:</th>
                            <td>{{ $order->customer->note }}</td>
                        </tr>
                    </tbody>

                </table>
                <div class="col-md-12 mt-4">
                    <table class="table order_products" style="18px:18px;font-weight:bold; text-align: center">
                        <thead style="background-color:#ccc">
                            <th>{{ __('Product') }}</th>
                            <th width="200px">
                                {{ __('Description') }}
                            </th>
                            <th>{{ __('ProductID') }}</th>
                            <th>{{ __('Weight') }}</th>
                            <th >{{ __('Quantity') }}</th>
                            <th >{{ __('Price') }}</th>
                            <th >{{ __('Return quantity') }}</th>
                            <th >{{ __('Subtotal') }}</th>
                        </thead>
                        <tbody>
                            @foreach ($order->order_products as $order_product)
                            <tr>
                                <td>{{ $order_product['product']['name'] }}</td>
                                <td>
                                    <dl>
                                        @foreach ($order_product['options'] as $product_option)
                                            <li>
                                                {{ @$product_option['option']->option['attribute']['name'] }} :
                                                {{ @$product_option['option']->option['name'] }}
                                            </li>
                                        @endforeach
                                    </dl>
                                </td>

                                <td>{{ $order_product['product']['InventoryId'] }}</td>
                                <td>{{ $order_product['product']['weight'] }}</td>

                            
                                <td>{{ $order_product->quantity }}</td>
                                <td>{{ price($order_product->product_price + $order_product->site_commission + $order_product->commission) }}
                                </td>
                                <td>{{ $order_product->return_quantity }}</td>
                                <td>{{ price($order_product->total_product_price_with_site_commission_and_marketer) }}</td>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
                <div class="col-md-12 mt-4" style="18px:18px;font-weight:bold;">
                    <div class="step last">
                        <h3 class="cart-title"
                            style="18px:18px;font-weight:bold;background-color:#E0E0E0;color: #333;font-weight: bold;">
                            {{ __('Order summary') }}
                        </h3>
                        <div class="box_general summary">
                            <ul>
                                <li class="clearfix" style="font-weight: bold;font-size: 18px">
                                    <strong>{{ __('Subtotal') }}</strong>
                                    <span
                                        id="subtotal">{{ price($order->total_order_product_with_commission_and_marketer) }}</span>
                                </li>
                                <li class="clearfix" style="font-weight: bold;font-size: 18px">
                                    <strong>{{ __('Shipping') }}</strong>
                                    <span class="shipping">{{ formated_price($order->shipping) }}</span>
                                </li>
                                <li class="clearfix" style="font-weight: bold;font-size: 18px">
                                    <strong>{{ __('Overweight Total Price') }}</strong>
                                    <span
                                        class="overweight_price">{{ formated_price($order->overweight_price) }}</span>
                                </li>
                            </ul>
                            <div class="total clearfix">{{ __('TOTAL') }} <span
                                    id="total">{{ formated_price($order->total_order_price) }}</span>
                            </div>
                        </div>
                        <!-- /box_general -->
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- /container -->

      <section class="print-section invoice direction" id='DivIdToPrint' style="display: none;">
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
                <b>{{ __('Order date') }}:</b> {{ date('d/m/Y  h:i', strtotime($order->created_at)) }}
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
                {{-- <table class="table order_products"> --}}
                <table class="table table-striped">

                    <thead class="text-center" style="text-align: center; margin: auto;">
                        <th width="200px">{{ __('ProductID') }}</th>
                        <th width="400px">{{ __('Product') }}</th>
                        <th width="200px">{{ __('Price') }}</th>
                        <th width="50px">{{ __('Weight') }}</th>
                        <!-- <th width="200px">{{ __('Quantity') }}</th> -->
                        <th width="200px">{{ __('Subtotal') }}</th>
                    </thead>
                    <tbody class="text-center">
                        @foreach ($order->order_products as $order_product)
                            <tr>
                                <td>{{ $order_product['product']['InventoryId'] }}</td>
                                <td>
                                    {{-- @20250616 --}}
                                    <div class="d-flex justify-content-center">
                                        {{ $order_product['product']['name'] }} <br>
                                        @foreach ($order_product['options'] as $product_option)
                                            {{ $product_option['option']->option['name'] }},
                                        @endforeach
                                        <h5 class="mr-3">
                                            &times; {{ $order_product->quantity }}
                                        </h5>
                                    </div>
                                    
                                </td>
                                <td>{{ price($order_product->product_price + $order_product->site_commission + $order_product->commission) }}
                                </td>
                                <td>{{ @$order_product['product']['weight'] }}</td>
                                <!-- <td>{{ $order_product->quantity }}</td> -->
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
            <div class="col-12">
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
                                {{ price($order->total_order_product_with_commission_and_marketer) }}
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
                            <td colspan="2" style="background-color:#F8F8F8">{{ price($order->total_order_price) }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
</main>
@endsection
@section('scripts')
    <script>
        function print_order() {
            var divContents = $('#print').html();
            var a = window.open('', '', 'height=500, width=500');
            a.document.write('<html><head>');
            a.document.write(
                '<link href="{{ url('assets/front/css/bootstrap.custom.min.css') }}" rel="stylesheet"><link href="https://cdn.jsdelivr.net/bootstrap.tagsinput/0.8.0/bootstrap-tagsinput.css" rel="stylesheet"/><link href="{{ url('assets/front/css/style.css') }}" rel="stylesheet"><link href="{{ url('assets/front/css/cart.css') }}" rel="stylesheet"><link rel="stylesheet" href="{{ url('assets/front/css/checkout.css') }}"/><link href="{{ url('assets/front/css/rtl.css') }}" rel="stylesheet">'
                );
            a.document.write('</head><body>');
            a.document.write(divContents);
            a.document.write('</body></html>');
            a.document.close();
            setTimeout(function() {
                a.print();
            }, 1000);
            return null;
        }

        function printOnly(selector) {
            const originalContent = document.body.innerHTML;
            const printContent = document.querySelector(selector).innerHTML;

            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
            location.reload(); // optional: reload to restore JS state
        }
    </script>
@endsection