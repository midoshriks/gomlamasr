<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GomlaMasr | فاتورة الطلب</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="{{ URL::asset('assets/front/css/bootstrap.custom.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
        }

        .invoice {
            background: #fff;
            border: 1px solid #f4f4f4;
            padding: 20px;
            margin: 20px auto;
            max-width: 900px;
        }

        .page-header {
            font-size: 22px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            font-size: 14px;
        }

        table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }

        .order-summary th,
        .order-summary td {
            font-size: 15px;
        }

        .btn {
            margin: 5px;
        }

        .rtl {
            direction: rtl;
        }
    </style>
</head>

<body>
    <div class="invoice rtl">
        <h2 class="page-header">فاتورة الطلب - GomlaMasr</h2>

        <!-- Customer Info -->
        <h4>معلومات العميل</h4>
        <table>
            <tr>
                <th>الاسم</th>
                <td>{{ $order->customer->name }}</td>
            </tr>
            <tr>
                <th>الهاتف</th>
                <td>{{ $order->customer->phone }}</td>
            </tr>
            <tr>
                <th>هاتف بديل</th>
                <td>{{ $order->customer->phone_2 ?? '-' }}</td>
            </tr>
            <tr>
                <th>المحافظة</th>
                <td>{{ $order->customer['state']['name'] ?? '-' }}</td>
            </tr>
            <tr>
                <th>المدينة</th>
                <td>{{ $order->customer['city']['name'] ?? '-' }}</td>
            </tr>
            <tr>
                <th>الشارع</th>
                <td>{{ $order->customer->street ?? '-' }}</td>
            </tr>
            <tr>
                <th>المنزل</th>
                <td>{{ $order->customer->home ?? '-' }}</td>
            </tr>
            <tr>
                <th>الشقة</th>
                <td>{{ $order->customer->flat ?? '-' }}</td>
            </tr>
            <tr>
                <th>العلامة التجارية</th>
                <td>{{ $order->customer->brand ?? ($order->brand ?? '-') }}</td>
            </tr>
            <tr>
                <th>ملاحظات</th>
                <td>{{ $order->customer->note ?? '-' }}</td>
            </tr>
        </table>

        <!-- Products Table -->
        <h4>المنتجات</h4>
        <table>
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الوصف</th>
                    <th>رقم المنتج</th>
                    <th>الوزن</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->order_products as $product)
                    <tr>
                        {{-- @dd($product->product->getAttributes()) --}}
                        {{-- <td>{{ $product['product']['name'] }}</td> --}}
                        <td>{{ $product->product->product->name_ar ?? ($product->product->product->name ?? '-') }}</td>
                        {{-- <td>
                            <ul style="list-style:none; padding:0;">
                                @foreach ($product['options'] as $opt)
                                    <li>{{ @$opt['option']->option['attribute']['name'] }} :
                                        {{ @$opt['option']->option['name'] }}</li>
                                @endforeach
                            </ul>
                        </td> --}}
                        <td>
                            <ul style="list-style:none; padding:0; margin:0;">
                                @forelse ($product->options as $opt)
                                    <li>
                                        {{ $opt->option->option->attribute->name_ar ?? '-' }} :
                                        {{ $opt->option->option->name_ar ?? '-' }}
                                    </li>
                                @empty
                                    <li>-</li>
                                @endforelse
                            </ul>
                        </td>
                        <td>{{ $product['product']['InventoryId'] }}</td>
                        <td>{{ $product['product']['weight'] }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>{{ price($product->product_price + $product->site_commission + $product->commission) }}
                        </td>
                        <td>{{ price($product->total_product_price_with_site_commission_and_marketer) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Order Summary -->
        <h4>ملخص الطلب</h4>
        <table class="order-summary">
            <tr>
                <th>المجموع الفرعي</th>
                <td>{{ price($order->total_order_product_with_commission_and_marketer) }}</td>
            </tr>
            <tr>
                <th>الشحن</th>
                <td>{{ price($order->shipping) }}</td>
            </tr>
            <tr>
                <th>الوزن الزائد</th>
                <td>{{ price($order->overweight_price) }}</td>
            </tr>
            <tr>
                <th>الإجمالي الكلي</th>
                <td>{{ price($order->total_order_price) }}</td>
            </tr>
        </table>

        <button class="btn btn-primary" onclick="window.print()">طباعة الفاتورة</button>
        <button class="btn btn-success" onclick="printThermal()">طباعة حرارية 58mm</button>
    </div>

    <script>
        function printThermal() {
            let receipt = `
========================
       GomlaMasr
========================
Order #: {{ $order->order_id }}
Date: {{ date('d/m/Y h:i', strtotime($order->created_at->setTimezone('Africa/Cairo')->toDateTimeString())) }}

Customer: {{ $order->customer->name }}
Phone: {{ $order->customer->phone }} | {{ $order->customer->phone_2 }}
Address: {{ isset($order->customer['state']) ? $order->customer['state']['name'] : '' }} {{ isset($order->customer['city']) ? '- ' . $order->customer['city']['name'] : '' }} - {{ $order->customer->street }} - {{ $order->customer->home }} - {{ $order->customer->flat }}
------------------------
Products:
@foreach ($order->order_products as $product)
{{ $product['product']['name'] }} x{{ $product->quantity }}
Price: {{ price($product->product_price + $product->site_commission + $product->commission) }}
Subtotal: {{ price($product->total_product_price_with_site_commission_and_marketer) }}
------------------------
@endforeach
Subtotal: {{ price($order->total_order_product_with_commission_and_marketer) }}
Shipping: {{ price($order->shipping) }}
Overweight: {{ price($order->overweight_price) }}
TOTAL: {{ price($order->total_order_price) }}
========================
شكراً لتسوقك معنا 💚
`;
            window.location.href = `rawbt://print?data=${encodeURIComponent(receipt)}`;
        }
    </script>
</body>

</html>
