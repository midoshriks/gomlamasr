    <div class="row">
        <form action="{{route('orders.update',$order->id)}}" method="POST" id="order_form">
            @csrf
            @method('put')

            <div class="col-md-6">
                <div class="box box-info">
                    <div class="box-heading">
                        <h4 class="box-title text-center">{{__('Customer Info')}}</h4>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <tbody>
                                    <tr>
                                        <th width="20%">{{ __('Name') }}:</th>
                                        <td>
                                            <input class="form-control" name="name"
                                                value="{{ $order->customer->name }}" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Phone') }}:</th>
                                        <td>
                                            <input class="form-control" name="phone"
                                                value="{{ $order->customer->phone }}" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Alternative Phone') }}:</th>
                                        <td>
                                            <input class="form-control" name="phone_2"
                                                value="{{ $order->customer->phone_2 }}" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('State') }}:</th>
                                        <td>
                                            <select class="form-control select2" name="state_id" id="state"
                                                required>
                                                @foreach ($states as $state)
                                                <option value="{{ $state->id }}">{{ $state->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('City') }}:</th>
                                        <td>
                                            <select class="form-control select2" name="city_id" id="city" required>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Brand') }}:</th>
                                        <td>
                                            <select class="form-control select2" name="brand" id="brand" required>
                                                @foreach ($brands as $brand)
                                                <option value="{{ $brand }}">{{ $brand }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Street') }}:</th>
                                        <td>
                                            <input type="text" class="form-control" name="street"
                                                value="{{ $order->customer->street }}" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('House') }}:</th>
                                        <td>
                                            <input type="text" class="form-control" name="home"
                                                value="{{ $order->customer->home }}" required>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Flat') }}:</th>
                                        <td>
                                            <input type="text" class="form-control" name="flat"
                                                value="{{ $order->customer->flat }}" required>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>{{ __('Notes') }}:</th>
                                        <td>
                                            <input type="text" class="form-control" name="note"
                                                value="{{ $order->customer->note }}">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <button type="submit" class="btn btn-info form-control">{{__('Save')}}</button>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div><!-- /.col -->
            <div class="col-md-6">
                <div class="box box-info">
                    <div class="box-heading">
                        <h4 class="box-title text-center">{{__('Order Summary')}}</h4>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>

                                    <th>{{__('Subtotal')}}:</th>
                                    <td>{{formated_price($order->subtotal)}}</td>
                                </tr>
                                <tr>
                                    <th>{{__('Commission')}}:</th>
                                    <td>{{formated_price($order->commission)}}</td>
                                </tr>
                                <tr>
                                    <th>{{__('Shipping')}}:</th>
                                    <td>{{formated_price($order->shipping)}}</td>
                                    {{-- <td><input type="number" style="display:none" class="shipping_calculate" value="0"></td> --}}
                                </tr>
                                <tr>
                                    <th>{{__('Overweight Total Price')}}:</th>
                                    <td>{{formated_price($order->overweight_price)}}</td>
                                </tr>
                                <tr>
                                    <th>{{__('Total')}}:</th>
                                    <td>{{formated_price($order->total)}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="box box-info">
                    <div class="box-heading">
                        <h4 class="box-title text-center">{{__('Shipping company')}}</h4>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <th width="20%">{{__('Shipping company')}}:</th>
                                    <td>
                                        <input class="form-control" name="shipping_company" value="{{$order->shipping_company}}">
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div><!-- /.col -->
        </form>
    </div><!-- /.row -->
    <div class="box box-info">
        <div class="box-heading">
            <h4 class="box-title text-center">{{__('Order products')}}<button type="button" onclick="create_order_product()" class="btn btn-primary btn-sm" style="float:right"><i class="fa fa-plus"></i> {{__('Add product')}}</button></h4>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <th width="20%">{{__('Product')}}</th>
                                <th width="30%">
                                    {{ __('Description') }}
                                </th>
                                <th width="10%">{{__('Serial Number')}}</th>
                                <th width="10%">{{__('Quantity')}}</th>
                                <th width="10%">{{__('Price')}}</th>
                                <th width="10%">{{__('Subtotal')}}</th>
                                <th width="10%">{{__('Commission')}}</th>
                                <th width="20%">{{__('Total Commission')}}</th>
                                <th width="10%">{{__('Action')}}</th>
                            </thead>
                            <tbody>
                                @foreach($order->order_products as $order_product)
                                <tr>
                                    <td>{{$order_product->product['name']}}</td>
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
                                    <td>{{$order_product->product['serial_number']}}</td>
                                    <td>{{$order_product->real_quantity}}</td>
                                    <td>{{formated_price($order_product->product_price)}}</td>
                                    <td>{{formated_price($order_product->subtotal)}}</td>
                                    <td>{{formated_price($order_product->commission)}}</td>
                                    <td>{{formated_price($order_product->total_commission)}}</td>
                                    <td>
                                        <button class="btn btn-danger btn-sm" onclick="delete_order_product('{{$order_product->id}}')"><i class="fa fa-trash"></i></button>
                                        <button class="btn btn-primary btn-sm" onclick="edit_order_product('{{$order_product->id}}')"><i class="fa fa-edit" style="display:inline"></i></button>
                                        <form action="{{url('admin/orders/delete_product/'.$order_product->id)}}" id="delete-{{$order_product->id}}" method="POST">@csrf</form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>