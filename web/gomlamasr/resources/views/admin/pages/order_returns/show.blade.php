@extends('admin.layout')

@section('title', __('Print Return request'))

@section('css')

    <style>
        table td,
        th {

            font-weight: 1000 !important;

            font-size: 15px;

        }
    </style>

@endsection



@section('breadcrump')

    <h1>

        {{ __('Print Return request') }}

    </h1>

    <ol class="breadcrumb direction">

        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>

        <li><a href="{{ url('admin/orders') }}"><i class="fa fa-shopping-cart"></i> {{ __('Order returns') }}</a></li>

        <li class="active">{{ __('Print Return request') }}</li>

    </ol>

@endsection



@section('content')

    <div class="box box-primary">

        <div class="box-header">

            <div style="@if (app()->getLocale() == 'ar') float:left @else float:right @endif">

                <button class="btn btn-warning no-print" onclick="return window.print()">

                    <i class="fa fa-print"></i> {{ __('Print') }}

                </button>

            </div>

        </div>

        <div class="box-body">

            <div class="row">

                <div class="col-lg-12">

                    <h4 class="text-center">

                        {{ __('Return receipt') }}

                    </h4>



                </div>

            </div>

            <div class="row">

                <div class="col-lg-12">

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

                                    <td>{{ $order_return['order']->customer->name }}</td>

                                </tr>

                                <tr>

                                    <th>{{ __('Phone') }}:</th>

                                    <td>{{ $order_return['order']->customer->phone }}</td>

                                </tr>

                                <tr>

                                    <th>{{ __('Alternative Phone') }}:</th>

                                    <td>{{ $order_return['order']->customer->phone_2 }}</td>

                                </tr>

                                <tr>

                                    <th>{{ __('State') }}:</th>

                                    <td>
                                        @if (isset($order_return['order']->customer['state']))
                                            {{ $order_return['order']->customer['state']['name'] }}
                                        @endif
                                    </td>

                                </tr>

                                <tr>

                                    <th>{{ __('City') }}:</th>

                                    <td>
                                        @if (isset($order_return['order']->customer['city']))
                                            {{ $order_return['order']->customer['city']['name'] }}
                                        @endif
                                    </td>

                                </tr>

                                <tr>

                                    <th>{{ __('Street') }}:</th>

                                    <td>{{ $order_return['order']->customer->street }}</td>

                                </tr>

                                <tr>

                                    <th>{{ __('House') }}:</th>

                                    <td>{{ $order_return['order']->customer->home }}</td>

                                </tr>

                                <tr>

                                    <th>{{ __('Flat') }}:</th>

                                    <td>{{ $order_return['order']->customer->flat }}</td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <div class="row">

                <div class="col-lg-12">

                    <table class="table table-striped table-bordered">

                        <thead>

                            <tr>

                                <th>

                                    {{ __('Product') }}

                                </th>

                                <th>

                                    {{ __('Description') }}

                                </th>

                                <th>

                                    {{ __('Return quantity') }}

                                </th>

                                <th>

                                    {{ __('Price') }}

                                </th>

                                <th>

                                    {{ __('Reason') }}

                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($order_return['order']->order_products as $product)
                                <tr>

                                    <td>

                                        <span class="item_cart product">{{ $product->product->name }}</span>

                                        <input type="hidden" value="{{ $product['id'] }}"
                                            name="product[{{ $product['id'] }}][product]">

                                    </td>

                                    <td>

                                        <ul>
                                            @if (app()->getLocale() == 'en')
                                                {{ $product->product->description_en }}
                                            @else
                                                {{ $product->product->description_ar }}
                                            @endif
                                            @foreach ($product->options as $product_option)
                                                <li>
                                                    <strong>
                                                        {{ $product_option['option']->option['attribute']['name'] }}:</strong>
                                                    {{ $product_option['option']->option['name'] }}
                                                </li>
                                            @endforeach
                                        </ul>

                                    </td>

                                    <td>

                                        {{ $quantity }}
                                        {{-- {{ optional($product['return'])['quantity'] }} --}}

                                    </td>

                                    <td class="text-center">

                                        @php

                                            $return_quantity = $product['return_quantity'];

                                            $commission = $return_quantity * $product['commission'];

                                            $price = $return_quantity * $product['price'];

                                            $product_return_price = $price + $commission;

                                        @endphp

                                        {{ price($product_return_price) }}

                                    </td>

                                    <td>

                                        {{ $reason }}
                                        {{-- {{optional($product['return'])['reason']}} --}}

                                    </td>

                                </tr>
                            @endforeach

                            <tr>

                                <td colspan="5">{{ __('Total return') }}</td>

                            </tr>

                            <tr>

                                <td colspan="5">

                                    {{ price($total_return) }}

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection



@section('scripts')

    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>

@endsection
