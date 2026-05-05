<div class="box-body">

    <div class="row">
        <div class="col-sm-4">
            <a class="btn btn-info" target="_blank" href="{{ route('products.edit', $product->product->id) }}">
                {{ $product->name }}
                <i class="fa fa-eye"></i>
            </a>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                <label for="merchant">{{ __('Merchant') }}</label>
                <select class="form-control select2" id="merchant" name="merchant_id" required>
                    <option selected disabled>{{ __('Select merchant') }}</option>
                    @foreach ($merchants as $merchant)
                        <option value="{{ $merchant->id }}">{{ $merchant->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                <label for="stock">{{ __('Product storage place') }}</label>
                <div class="form-check">
                    <label class="form-check-label" for="storehouse_main">{{ __('Storehouse main') }}</label>
                    <input class="form-check-input" type="radio" name="storehouse" value="main" id="storehouse_main"
                        @if (isset($product) && $product->storehouse == 'main') checked @endif>
                </div>
                <div class="form-check">
                    <label class="form-check-label" for="storehouse_private">{{ __('Storehouse private') }}</label>
                    <input class="form-check-input" type="radio" name="storehouse" value="private"
                        id="storehouse_private" @if (isset($product) && $product->storehouse == 'private') checked @endif>
                </div>
            </div>
        </div>
    </div>


    <hr style="width:100%;height:2px; background:#ccc;">
    <div class="row">



    </div>

    <div class="row">

        <div class="col-sm-3">
            <div class="form-group">
                <label for="stock">{{ __('Stock') }}</label>
                <input type="number" class="form-control" id="stock" name="stock"
                    placeholder="{{ __('Stock') }}"
                    @if (isset($product)) value="{{ $product->stock }}" @else value="1" @endif required>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="barcodes">{{ __('Barcodes') }}</label>
                <input type="number" step='any' class="form-control" id="barcodes" name="barcodes"
                    placeholder="{{ __('Enter barcodes') }}"
                    @if (isset($product)) value="{{ $product->barcodes }}" @endif>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="serial_number">{{ __('Serial number') }}</label>
                <input type="number" step='any' class="form-control" id="serial_number" name="serial_number"
                    placeholder="{{ __('Enter serial number') }}"
                    @if (isset($product)) value="{{ $product->serial_number }}" @endif>
            </div>
        </div>
        <div class="col-sm-1">
            <div class="form-group">
                <label for="name_en">{{ __('Status') }}</label><br>
                <label class="switch">
                    <input type="checkbox" name="active"
                        @if (isset($product)) @if ($product->active) checked @endif @endif>
                    <span class="slider round"></span>
                </label>
            </div>
        </div>
    </div>

    {{-- < !-- 20250505--> --}}

    <div class="row">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="price">{{ __('Price') }}</label>
                <input type="number" step='any' class="form-control" id="price" name="price"
                    placeholder="{{ __('Enter price') }}"
                    @if (isset($product)) value="{{ $product->price }}" @endif step="0.0001" required>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="commission">{{ __('Commission') }}</label>
                <input type="number" step=0.01 class="form-control product-option" id="commission" name="commission"
                    placeholder="{{ __('Enter suggested commission') }}"
                    @if (isset($product)) value="{{ $product->commission }}" @endif required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group">
                <label for="name_en">{{ __('Type') }}</label>
                <input type="text" class="form-control" id="type" name="type"
                    placeholder="{{ __('Enter type') }}"
                    @if (isset($product)) value="{{ $product->type_inventory }}" @endif>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="offer">{{ __('Offer') }}</label>
                <input type="number" class="form-control" id="offer" name="offer"
                    placeholder="{{ __('Enter offer') }}"
                    @if (isset($product)) value="{{ $product->offer }}" @endif step="0.0001">
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="offer_limit">{{ __('offer limit') }}</label>
                <input type="number" class="form-control" id="offer_limit" name="offer_limit"
                    placeholder="{{ __('Enter offer') }}"
                    @if (isset($product)) value="{{ $product->offer_limit }}" @endif>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="offer">{{ __('Offer Date Ends') }}</label>
                <input type="date" class="date-picker form-control attribute-option" id="offer"
                    name="offer_end_date" placeholder="{{ __('Enter offer End date') }}"
                    @if (isset($product)) value="{{ $product->offer_end_date }}" @endif>
            </div>
        </div>
    </div>

    {{-- 
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group">
                <label for="price">{{ __('Price') }}</label>
                <input type="number" step='any' class="form-control" id="price" name="price"
                    placeholder="{{ __('Enter price') }}"
                    @if (isset($product)) value="{{ $product->price }}" @endif step="0.0001" required>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="offer">{{ __('Offer Price') }}</label>
                <input type="number" class="form-control" id="offer" name="offer"
                    placeholder="{{ __('Enter offer') }}"
                    @if (isset($product)) value="{{ $product->offer }}" @endif step="0.0001" required>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="offer">{{ __('Offer Date Ends') }}</label>
                <input type="date" class="date-picker form-control" id="offer" name="offer_end_date"
                    placeholder="{{ __('Enter offer End date') }}"
                    @if (isset($product)) value="{{ $product->offer_end_date }}" @endif step="0.0001">
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="commission">{{ __('Commission') }}</label>
                <input type="number" class="form-control" id="commission" name="commission"
                    placeholder="{{ __('Enter suggested commission') }}"
                    @if (isset($product)) value="{{ $product->commission }}" @endif step="0.0001"
                    required>
            </div>
        </div>
    </div> 
    --}}

    {{-- < !-- 20250505--> --}}

    <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <label for="brand">{{ __('Brand') }}</label>
                <select class="form-control select2" name="brand_id" id="brand" required>
                    <option selected disabled>{{ __('Select brand') }}</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>


    <hr>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="provider">{{ __('Provider') }}</label>
                <textarea name="provider" id="provider" cols="30" rows="5" class="form-control">
@if (isset($product)){{ $product['provider'] }}@endif
</textarea>
            </div>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-lg-12">
            <div class="box box-solid box-primary">
                <div class="box-header text-center">
                    <h4>
                        {{ __('Product video') }}
                        <label class="switch"
                            style="@if (app()->getLocale() == 'ar') float:left;@else float:right @endif">
                            <input type="checkbox" name="video_active"
                                @if (isset($product)) @if ($product->video_active) checked @endif
                                @endif>
                            <span class="slider round"></span>
                        </label>
                    </h4>

                </div>
                <div class="box-body">
                    <div class="col-lg-8">
                        <div class="form-group">
                            <label for="video">{{ __('Product video') }}</label>
                            <input type="file" name="video" id="video" accept="video/*"
                                class="form-control">
                        </div>
                    </div>
                    @if (isset($product) && isset($product['video']))
                        <div class="col-lg-4 text-center">
                            <div class="form-group">
                                <video width="100%" preload="none" controls>
                                    <source src="{{ url('uploads/inventories/' . $product['video']) }}"
                                        type="video/mp4">
                                </video>
                            </div>
                            <div class="form-group">
                                <label for="video">{{ __('Delete video') }}</label>
                                <input type="checkbox" name="delete_video"
                                    @if (isset($product)) @if ($product->video_active) @endif
                                    @endif>
                                <span>{{ __('Delete video') }}</span>

                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="box box-solid box-primary">
        <div class="box-header text-center">
            <h4 class="box-title">{{ __('Images') }}</h4>
            <p class="text-center">{{ __('Drang and drop images') }}</p>
            <div class="box-tools pull-right">
                <button class="btn btn-primary btn-sm" data-widget="collapse"><i class="fa fa-minus"></i></button>
                <button class="btn btn-primary btn-sm" data-widget="remove"><i class="fa fa-times"></i></button>
            </div>
        </div>
        <div class="box-body">
            <div id="dropzone" class="dropzone"></div>
        </div>
    </div>

    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="box box-solid box-primary">
                <div class="box-header">
                    <h4 class="text-center">{{ __('Attributes') }}</h4>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <div class="form-group">
                                <button type="button" class="btn btn-success" onclick="add_attribute()">
                                    <i class="fa fa-plus"></i> {{ __('Add attribute') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered attributes_table">
                                <thead>
                                    <tr>
                                        <th>{{ __('Attribute') }}</th>
                                        <th>{{ __('Options') }}</th>
                                        <th>
                                            <select style="display: none"
                                                class="form-control original_attribute_select">
                                                @foreach ($attributes as $attribute_value)
                                                    <option value="{{ $attribute_value->id }}">
                                                        {{ $attribute_value->name_ar }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="attributes_table_body">
                                    @if (isset($product))
                                        @php
                                            $count_attribute = 0;
                                        @endphp
                                        @foreach ($product->attributes as $attribute)
                                            @php
                                                $count_option = 0;
                                            @endphp
                                            @php
                                                $count_attribute++;
                                            @endphp
                                            <tr style="text-align:left" count="{{ $count_attribute }}">
                                                <td>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label>{{ __('Name arabic') }}</label>
                                                            <input type="hidden" class="crud" value="update"
                                                                name="attribute[{{ $count_attribute }}][status]"
                                                                id="">

                                                            <select name="attribute[{{ $count_attribute }}][name_ar]"
                                                                class="form-control select2 attribute_select">
                                                                @foreach ($attributes as $attribute_value)
                                                                    <option value="{{ $attribute_value->id }}"
                                                                        {{ $attribute->id == $attribute_value->id ? 'selected' : '' }}>
                                                                        {{ $attribute_value->name_ar }}
                                                                    </option>
                                                                @endforeach

                                                            </select>

                                                            <input type="hidden"
                                                                name="attribute[{{ $count_attribute }}][attribute_inventory_id]"
                                                                class="form-control attribute-option"
                                                                value="{{ $attribute->attribute_inventory_id }}"
                                                                required>

                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td class="text-center" colspan="3">
                                                                <a class="btn btn-success add_option">
                                                                    <i class="fa fa-plus"></i>
                                                                </a>
                                                            </td>
                                                        </tr>

                                                        @foreach ($attribute->attribute_inventory_options($attribute->attribute_inventory_id, true) as $option)
                                                            @php
                                                                $count_option++;
                                                            @endphp
                                                            <tr>
                                                                <td>
                                                                    <label>{{ __('Name arabic') }}</label>

                                                                    <select
                                                                        class="form-control original_select_option_attribute"
                                                                        style="display:none">
                                                                        @foreach ($attribute_options as $attribute_option)
                                                                            <option
                                                                                class="original_option_attribute option_attribute"
                                                                                data-attributeid="{{ $attribute_option->attribute_id }}"
                                                                                value="{{ $attribute_option->id }}">
                                                                                {{ $attribute_option->name_ar }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>

                                                                    <select
                                                                        name="attribute[{{ $count_attribute }}][options][{{ $count_option }}][name_ar]"
                                                                        class="form-control add-select2 add_original_option_attribute">
                                                                        <option class="oreiginal-value"
                                                                            value="">إختار قيمة الخاصية</option>

                                                                        @foreach ($attribute->options as $attribute_option)
                                                                            <option class="option_attribute"
                                                                                {{ $option->pivot->attribute_option_id == $attribute_option->id ? 'selected' : '' }}
                                                                                value="{{ $attribute_option->id }}">
                                                                                {{ $attribute_option->name_ar }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    <input type="hidden" class="crud"
                                                                        value="update"
                                                                        name="attribute[{{ $count_attribute }}][options][{{ $count_option }}][status]"
                                                                        id="">

                                                                </td>

                                                                <td>
                                                                    <label>{{ __('stock') }}</label>

                                                                    <input type="text"
                                                                        name="attribute[{{ $count_attribute }}][options][{{ $count_option }}][stock]"
                                                                        class="form-control attribute-option"
                                                                        value="{{ $option->pivot->stock }}" required>

                                                                    <input type="hidden"
                                                                        name="attribute[{{ $count_attribute }}][options][{{ $count_option }}][option_id]"
                                                                        class="form-control attribute-option"
                                                                        value="{{ $option->attribute_inventory_option_id }}"
                                                                        required>
                                                                </td>

                                                                <td style="vertical-align:middle">
                                                                    <a class="remove_row"
                                                                        style="color:red;cursor:pointer">
                                                                        <i class="fa fa-trash"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </table>

                                                </td>
                                                <td style="vertical-align:middle">
                                                    <a class="btn btn-danger remove_row" style="cursor:pointer">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <hr>
        <div class="col-md-12">
            <div class="box box-solid box-primary">
                <div class="box-header">
                    <h4 class="text-center">{{ __('Private product') }}</h4>
                    <p class="text-center h6">{{ __('Only selected users will be shown the product') }}</p>
                </div>
                <div class="box-body">

                    <div class="row">
                        <div class="col-md-2">
                            <label for="name_ar">{{ __('Choose Users') }}</label>
                        </div>
                        <div class="col-md-10">
                            <?php $products_user = isset($product) ? $product->users->pluck('id')->toArray() : []; ?>
                            <select class="select2" name="users_id[]" multiple="multiple">
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ in_array($user->id, $products_user) ? 'selected' : '' }}>
                                        {{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div><!-- /.box-body -->
<div class="box-footer">
    <button type="submit" class="btn btn-info">{{ __('save') }}</button>
</div>
