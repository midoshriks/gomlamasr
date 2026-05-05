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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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

        #social-links ul {
            display: inline-block;
            margin: 0;
            padding: 0;
        }

        #social-links ul li {
            display: inline-block;
        }

        #social-links ul li a {
            padding: 0px 15px;
            margin: 2px;
            font-size: 20px;
            color: rgb(46, 41, 114);
            background-color: #f4f4f4;
            border: 1px solid #ddd;
            border-radius: 3px;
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

                <div id="social-links" class="float-right">
                    <button type="button" class="btn btn-default" onclick="printOnly('.print-section');"><i
                            class="fa fa-print"></i> {{ __('Print') }}</button>
                    <button type="button" class="btn btn-default" onclick="printHello();">
                        <i class="fa fa-bluetooth" aria-hidden="true"></i>
                        {{ __('Print test') }}
                    </button>

                    <button type="button" class="btn btn-default" onclick="printWithRawBT();">
                        <i class="fa fa-bluetooth" aria-hidden="true"></i>
                        {{ __('Print via RawBT') }}
                    </button>

                    {!! $buttons !!}
                </div>

                <a class="btn btn-primary" href="{{ route('orders.edit', $order->id) }}"
                    style="@if (app()->getLocale() == 'en') float:right @else float:left; @endif"><i
                        class="fa fa-edit"></i> {{ __('Edit') }}</a>

            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h2 class="page-header direction">
                    <i class="fa fa-globe"></i> {{ __('Order Receipt') }} #{{ $order->order_id }}
                    <small
                        class="@if (app()->getLocale() == 'ar') pull-left @else pull-right @endif">{{ __('Created at') }}:
                        {{ date('d/m/Y', strtotime($order->created_at)) }} :
                        {{-- @20250605 --}}
                        {{-- {{ date('h:i', strtotime($order->created_at)) }}</small> --}}
                        {{ date('h:i', strtotime($order->created_at->setTimezone('Africa/Cairo')->toDateTimeString())) }}</small>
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


        </div><!-- /.row -->


        <hr>
        <!-- Table row -->

        <div class="row">

            <div class="table-responsive">

                <table class="table order_products table-sm table-bordered">

                    <thead>
                        <th width="20%">{{ __('Product') }}</th>
                        <th width="30%">
                            {{ __('Description') }}
                        </th>
                        <th width="10%">{{ __('ProductID') }}</th>
                        <th width="">{{ __('Weight') }}</th>
                        <th width="">{{ __('Quantity') }}</th>
                        <th width="10%">{{ __('Price') }}</th>
                        <th width="">{{ __('Return quantity') }}</th>
                        <th width="15%">{{ __('Subtotal') }}</th>
                    </thead>

                    <tbody>
                        @foreach ($order->order_products as $key => $order_product)
                            <tr>
                                <td>{{ @$order_product['product']['name'] }}</td>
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
                                {{-- @dd(
                                    @$order_product['product']['InventoryId'],
                                    @$order_product['product']['barcodes'],
                                    @$order_product['product']['serial_number']
                                ) --}}
                                <td>{{ @$order_product['product']['InventoryId'] }}</td>
                                <td>{{ @$order_product['product']['weight'] }}</td>

                                <td>{{ $order_product->quantity }}</td>
                                <td>{{ price($order_product->product_price + $order_product->site_commission + $order_product->commission) }}
                                </td>
                                <td>{{ $order_product->return_quantity }}</td>

                                <td>{{ price($order_product->total_product_price_with_site_commission_and_marketer) }}</td>

                            </tr>
                        @endforeach

                    </tbody>
                    <tfoot>

                        <tr>
                            <th colspan="6" style="font-size:16px;background-color:#E0E0E0">{{ __('Order Summary') }}
                            </th>
                        </tr>

                        <tr>
                            <th colspan="3" style="background-color:#F8F8F8">{{ __('Subtotal') }}:</th>
                            <td colspan="3" style="background-color:#F8F8F8">
                                {{ price($order->total_order_product_with_commission_and_marketer) }}
                            </td>
                        </tr>


                        <tr>
                            <th colspan="3" style="background-color:#F8F8F8">{{ __('Shipping') }}:</th>
                            <td colspan="3" style="background-color:#F8F8F8">{{ price($order->shipping) }}</td>
                        </tr>

                        <tr>
                            <th colspan="3" style="background-color:#F8F8F8">{{ __('Overweight Total Price') }}:</th>
                            <td colspan="3" style="background-color:#F8F8F8">{{ price($order->overweight_price) }}</td>
                        </tr>

                        <tr>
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


    <section class="print-section invoice direction" id='DivIdToPrint' style="display: none">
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
                <b>{{ __('Order date') }}:</b>
                {{-- @20250605 --}}
                {{-- {{ date('d/m/Y  h:i', strtotime($order->created_at)) }} --}}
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
                        <th width="350px">{{ __('Product') }}</th>
                        <th width="100px">{{ __('Price') }}</th>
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
    @include('admin.pages.orders.status_modal')

@endsection

<script>
    function printWithRawBT() {
        // 🧾 بيانات الطلب الأساسية
        const orderId = "{{ $order->order_id }}";
        const customerName = "{{ $order->customer->name }}";
        const phone1 = "{{ $order->customer->phone }}";
        const phone2 = "{{ $order->customer->phone_2 }}";
        const address =
            `{{ isset($order->customer['state']) ? $order->customer['state']['name'] : '' }} - {{ isset($order->customer['city']) ? $order->customer['city']['name'] : '' }} - {{ $order->customer->street }} - {{ $order->customer->home }} - {{ $order->customer->flat }}`;
        const total = "{{ price($order->total_order_price) }}";
        const shipping = "{{ price($order->shipping) }}";
        const subtotal = "{{ price($order->total_order_product_with_commission_and_marketer) }}";
        const overweight = "{{ price($order->overweight_price) }}";
        const date =
            "{{ date('d/m/Y h:i', strtotime($order->created_at->setTimezone('Africa/Cairo')->toDateTimeString())) }}";

        // 🛒 بناء تفاصيل المنتجات
        let items = "";
        @foreach ($order->order_products as $order_product)
            items += `{{ $order_product['product']['name'] }} ×{{ $order_product->quantity }}\n`;
            items +=
                `السعر: {{ price($order_product->product_price + $order_product->site_commission + $order_product->commission) }} | الوزن: {{ @$order_product['product']['weight'] }}\n`;
            items += `الإجمالي: {{ price($order_product->total_product_price_with_site_commission_and_marketer) }}\n`;
            items += "--------------------------------------\n";
        @endforeach

        // 🧩 بناء نص الإيصال الكامل
        const receipt = `
==============================
        جملة مصر
==============================
رقم الطلب: #${orderId}
تاريخ الطلب: ${date}

👤 العميل: ${customerName}
📞 الهاتف: ${phone1} | ${phone2}
📍 العنوان: ${address}
------------------------------
المنتجات:
${items}
------------------------------
الملخص:
الإجمالي الفرعي: ${subtotal}
الشحن: ${shipping}
الوزن الزائد: ${overweight}
الإجمالي الكلي: ${total}
==============================
شكراً لتسوقك معنا 💚
`;

        // 🧠 تحويل النص إلى UTF-8 لضمان دعم العربية
        const blob = new Blob([receipt], {
            type: 'text/plain;charset=utf-8'
        });
        const reader = new FileReader();

        reader.onload = function() {
            const encoded = encodeURIComponent(reader.result);
            const rawbtUrl = `rawbt://print?data=${encoded}`;
            window.location.href = rawbtUrl;

            // تنبيه احتياطي في حال التطبيق مش شغال
            setTimeout(() => {
                alert("تأكد أن تطبيق RawBT مثبت ومفتوح على هاتف Android قبل الطباعة.");
            }, 2000);
        };

        reader.readAsText(blob, 'utf-8');
    }
</script>


<script>
    function printHello() {
        const text = encodeURIComponent("Hello from RawBT\nاختبار طباعة عربية\nشكراً 💚");
        const rawbtUrl = `rawbt://print?data=${text}`;

        // يفتح تطبيق RawBT
        window.location.href = rawbtUrl;

        // تنبيه بسيط لو الجهاز مش Android أو التطبيق مش موجود
        setTimeout(() => {
            alert("تأكد أنك تستخدم جهاز Android ومثبت عليه تطبيق RawBT.");
        }, 2000);
    }
</script>

@section('scripts')

    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>

    <!-- DATA TABES SCRIPT -->

    <script src="{{ URL::asset('assets/admin/plugins/datatables/jquery.dataTables.js') }}" type="text/javascript">
    </script>

    <script src="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.js') }}" type="text/javascript">
    </script>

    @include('admin.pages.orders.order_js')

@endsection
