<div class="row">
    <div class="col-lg-12">
        <div class="box box-primary">
            <div class="box-header">
                {{ __('Edit Return request') }}
                <div style="@if (app()->getLocale() == 'ar') float:left @else float:right @endif">
                    @if ($order_return['status'])
                        <a href="{{ route('order_returns.change_status', $order_return['id']) }}" class="btn btn-danger">
                            <i class="fa fa-times"></i> {{ __('Cancel') }}
                        </a>
                    @else
                        <a href="{{ route('order_returns.change_status', $order_return['id']) }}" class="btn btn-success">
                            <i class="fa fa-check"></i> {{ __('Approve') }}
                        </a>
                    @endif
                </div>
            </div>
            <div class="box-body">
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
                                        {{ __('Quantity') }}
                                    </th>
                                    <th>
                                        {{ __('Price') }}
                                    </th>
                                    <th>
                                        {{ __('Commission') }}
                                    </th>
                                    <th>
                                        {{ __('Return quantity') }}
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
                                                @foreach ($product->options as $product_option)
                                                {{-- @dd($product->option->option) --}}
                                                    <li>
                                                        {{-- @dump($product_option['option']) --}}
                                                        <strong> {{ $product_option['option']->option['attribute']['name'] }}:</strong>
                                                        {{ $product_option['option']->option['name'] }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td>
                                            {{ $product->quantity }}
                                        </td>
                                        <td>
                                            <p class="product_price">{{ formated_price($product->price) }}</p>
                                        </td>
                                        <td>
                                            <p class="product_price">{{ formated_price($product->commission) }}</p>
                                        </td>
                                        <td>
                                            <input type="number" name="product[{{ $product['id'] }}][quantity]"
                                                min="1" max="{{ $product['quantity'] }}"
                                                value="{{ $product['return']['quantity'] }}" class="form-control"
                                                required>
                                        </td>
                                        <td>
                                            <textarea name="product[{{ $product['id'] }}][reason]" placeholder="{{ __('Return reason') }}" class="form-control"
                                                rows="5" required>{{ $product['return']['reason'] }}</textarea>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button class="btn btn-success">
                    <i class="fa fa-check"></i> {{ __('Save') }}
                </button>
            </div>
        </div>
    </div>
</div>
