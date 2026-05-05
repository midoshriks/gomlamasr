<div class="box-body">

    @if (isset($product) && $product->select == true)
    <input type="hidden" class="attribute-option" name="product_id" value="{{ $product->id }}">
    <input type="hidden" class="attribute-option" name="product_selected" value="true">
    @endif
    <div class="row">
        <div class="col-sm-3">
            <div class="form-group">
                <label for="name_ar">{{ __('Name arabic') }}</label>
                <input type="text" class="form-control" id="name_ar" name="name_ar"
                    placeholder="{{ __('Enter name arabic') }}"
                    @if (isset($product)) value="{{ $product->name_ar }}" @endif required>
            </div>
        </div>

        {{-- <div class="col-sm-3">
            <div class="form-group">
                <label for="name_en">{{ __('Name english') }}</label>
        <input type="text" class="form-control" id="name_en" name="name_en"
            placeholder="{{ __('Enter name english') }}"
            @if (isset($product)) value="{{ $product->name_en }}" @endif required>
    </div>
</div> --}}

{{-- @20250430 --}}


<div class="col-sm-3">
    <div class="form-group">
        <label for="stock">{{ __('Stock') }}</label>
        <input type="number" class="form-control" id="stock" name="stock" min="1" step="any"
            placeholder="{{ __('Stock') }}"
            @if (isset($inventory)) value="{{ $inventory->stock }}" @else value="1" @endif required>
    </div>
</div>
    <div class="col-sm-3">
        <div class="form-group">
            <label for="price">{{ __('Price') }}</label>
            <input type="number" min="0" step='any' class="form-control" id="price" name="price"
                placeholder="{{ __('Enter price') }}"
                @if (isset($inventory)) value="{{ $inventory->price }}" @endif step="0.0001"
                required>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label for="commission">{{ __('Commission') }}</label>
            <input type="number" min="0"  step=0.01 class="form-control inventory-option" id="commission"
                name="commission" placeholder="{{ __('Enter suggested commission') }}"
                @if (isset($inventory)) value="{{ $inventory->commission }}" @endif required>
        </div>
    </div>
<!-- <div class="col-sm-2">
                    <div class="form-group">
                        <label for="name_en">{{ __('Status') }}</label><br>
                        <label class="switch">
                                <input type="checkbox" name="active" @if (isset($product)) @if ($product->active) checked @endif @endif>
                                <span class="slider round"></span>
                            </label>
                    </div>
            </div> -->
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="description_ar">{{ __('Description arabic') }}</label>
            <textarea class="form-control" name="description_ar" id="description_ar"
                placeholder="{{ __('Enter product description in arabic') }}" rows="5" required>
                @if (isset($product)){{ $product->description_ar }}@endif
                </textarea>
        </div>
    </div>
</div>

{{-- <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                <label for="description_en">{{ __('Description english') }}</label>
<textarea class="form-control" name="description_en" id="description_en"
    placeholder="{{ __('Enter product description in english') }}" rows="5" required>
@if (isset($product)){{ $product->description_en }}@endif
</textarea>
</div>
</div>
</div> --}}

<div class="row">
    <div class="col-sm-6">
        <div class="form-group">
            <label for="barcodes">{{ __('Barcodes') }}</label>
            <input type="number" min="0"  step='any' class="form-control inventory-option" id="barcodes"
                name="barcodes" placeholder="{{ __('Enter barcodes') }}"
                @if (isset($inventory)) value="{{ $inventory->barcodes }}" @endif>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label for="serial_number">{{ __('Serial number') }}</label>
            <input type="number" min="0"  step='any' class="form-control inventory-option" id="serial_number"
                name="serial_number" placeholder="{{ __('Enter serial number') }}"
                @if (isset($inventory)) value="{{ $inventory->serial_number }}" @endif>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">
        <div class="form-group">
            <label for="weight">{{ __('Weight') }} ( {{ __('KG') }} )</label>
            <input type="number" min="0"  step='any' class="form-control" id="weight" name="weight"
                placeholder="{{ __('Weight') }}"
                @if (isset($product)) value="{{ $product->weight }}" @endif>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label for="height">{{ __('Height') }} ( {{ __('CM') }} )</label>
            <input type="number" min="0"  step='any' class="form-control" id="height" name="height"
                placeholder="{{ __('Height') }}"
                @if (isset($product)) value="{{ $product->height }}" @endif>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label for="width">{{ __('Width') }} ( {{ __('CM') }} )</label>
            <input type="number" min="0"  step='any' class="form-control" id="width" name="width"
                placeholder="{{ __('Width') }}"
                @if (isset($product)) value="{{ $product->width }}" @endif>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label for="length">{{ __('Length') }} ( {{ __('CM') }} )</label>
            <input type="number" min="0" step='any' class="form-control" id="length" name="length"
                placeholder="{{ __('Length') }}"
                @if (isset($product)) value="{{ $product->length }}" @endif>
        </div>
    </div>
</div>

{{-- 20250505 --}}
<div class="row">
    <div class="col-sm-4">
        <div class="form-group">
            <label for="name_en">{{ __('Type') }}</label>
            <input type="text" class="form-control" id="type" name="type"
                placeholder="{{ __('Enter type') }}"
                @if (isset($inventory)) value="{{ $inventory->type_inventory }}" @endif>
            {{-- @if (isset($product)) value="{{ $product->type }}" @endif required> --}}
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label for="offer">{{ __('Offer') }}</label>
            <input type="number" min="0"  class="form-control" id="offer" name="offer"
                placeholder="{{ __('Enter offer') }}"
                @if (isset($inventory)) value="{{ $inventory->offer }}" @endif step="0.0001">
        </div>
    </div>
    <div class="col-sm-2">
        <div class="form-group">
            <label for="offer_limit">{{ __('offer limit') }}</label>
            <input type="number" min="0"  class="form-control attribute-option" id="offer_limit" name="offer_limit"
                placeholder="{{ __('Enter offer') }}"
                @if (isset($inventory)) value="{{ $inventory->offer_limit }}" @endif>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label for="offer">{{ __('Offer Date Ends') }}</label>
            <input type="date" class="date-picker form-control attribute-option" id="offer"
                name="offer_end_date" placeholder="{{ __('Enter offer End date') }}"
                @if (isset($inventory)) value="{{ $inventory->offer_end_date }}" @endif>
        </div>
    </div>
</div>

{{-- <div class="row">
        <div class="col-sm-3">
            <div class="form-group">
                <label for="price">{{ __('Price') }}</label>
<input type="number" step='any' class="form-control" id="price" name="price"
    placeholder="{{ __('Enter price') }}"
    @if (isset($inventory)) value="{{ $inventory->price }}" @endif step="0.0001" required>
</div>
</div>
<div class="col-sm-3">
    <div class="form-group">
        <label for="offer">{{ __('Offer') }}</label>
        <input type="number" class="form-control" id="offer" name="offer"
            placeholder="{{ __('Enter offer') }}"
            @if (isset($inventory)) value="{{ $inventory->offer }}" @endif step="0.0001"
            required>
    </div>
</div>
<div class="col-sm-3">
    <div class="form-group">
        <label for="offer">{{ __('Offer Date Ends') }}</label>
        <input type="date" class="date-picker form-control attribute-option" id="offer"
            name="offer_end_date" placeholder="{{ __('Enter offer End date') }}"
            @if (isset($inventory)) value="{{ $inventory->offer_end_date }}" @endif>
    </div>
</div>
<div class="col-sm-3">
    <div class="form-group">
        <label for="commission">{{ __('Commission') }}</label>
        <input type="number" step=0.01 class="form-control inventory-option" id="commission"
            name="commission" placeholder="{{ __('Enter suggested commission') }}"
            @if (isset($inventory)) value="{{ $inventory->commission }}" @endif required>
    </div>
</div>
</div> --}}
{{-- 20250505 --}}


<div class="row">
    <div class="col-sm-4">
        <div class="form-group">
            <label for="brand">{{ __('Brand') }}</label>
            <select class="form-control select2 inventory-option" name="brand_id" id="brand" required>
                <option selected disabled>{{ __('Select brand') }}</option>
                @foreach ($brands as $brand)
                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label for="category">{{ __('category') }}</label>
            <select class="form-control select2" id="category" name="category_id" required>
                <option selected disabled>{{ __('Select category') }}</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label for="subcategory">{{ __('subcategory') }}</label>
            <select class="form-control select2" id="subcategory" name="subcategory_id" required></select>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm-4">
        <div class="form-group">
            <label for="stock">{{ __('Product storage place') }}</label>
            <div class="form-check">
                <label class="form-check-label" for="storehouse_main">{{ __('Storehouse main') }}</label>
                <input class="form-check-input inventory-option" type="radio" name="storehouse"
                    id="storehouse_main" value="main" @if (isset($inventory) && $inventory->storehouse == 'main') checked @endif>
            </div>
            <div class="form-check">
                <label class="form-check-label" for="storehouse_private">{{ __('Storehouse private') }}</label>
                <input class="form-check-input inventory-option" type="radio" name="storehouse"
                    id="storehouse_private" value="private" @if (isset($inventory) && $inventory->storehouse == 'private') checked @endif>
            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-lg-12">
        <div class="form-group">
            <label class="switch">
                <input type="checkbox" name="breakable"
                    @if (isset($product)) @if ($product->breakable) checked @endif
                @endif>
                <span class="slider round"></span>
            </label>
            <label for="breakable">{{ __('This product is breakable') }}</label>
        </div>
    </div>
</div>
<hr>

{{-- @20250430 --}}
<div class="row">
    <div class="col-lg-12">
        <div class="form-group">
            <label for="provider">{{ __('Provider') }}</label>
            <textarea name="provider" id="provider" cols="30" rows="5" class="form-control inventory-option">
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
                    <label class="switch inventory-option"
                        style="@if (app()->getLocale() == 'ar') float:left;@else float:right @endif">
                        <input type="checkbox" name="video_active" class="inventory-option" id="video_active"
                            @if (isset($inventory)) @if ($inventory->video_active) checked @endif
                        @endif>
                        <span class="slider round inventory-option"></span>
                    </label>
                </h4>

            </div>
            <div class="box-body">
                <div class="col-lg-8">
                    <div class="form-group">
                        <label for="video ">{{ __('Product video') }}</label>
                        <input type="file" name="video" id="video" accept="video/*"
                            class="form-control inventory-option">
                    </div>
                </div>
                {{-- @20250428 --}}
                @if (isset($inventory) && isset($inventory['video']))
                <div class="col-lg-4 text-center">
                    <div class="form-group">
                        <video width="100%" preload="none" controls>
                            <source src="{{ url('uploads/inventories/' . $inventory['video']) }}"
                                type="video/mp4">
                        </video>
                    </div>
                    {{-- @20250428 --}}
                    <div class="form-group">
                        <label for="video">{{ __('Delete video') }}</label>
                        <input type="checkbox" name="delete_video" id="delete_video"
                            @if (isset($inventory)) @if ($inventory->video_active) @endif
                        @endif>
                        <span>{{ __('Delete video') }}</span>

                    </div>
                </div>
                @endif

                {{-- @if (isset($inventory) && isset($inventory['video']))
                        <div class="col-lg-4 text-center">
                            <div class="form-group">
                                <video width="100%" preload="none" controls>
                                    <source src="{{ url('uploads/inventoriess/' . $inventory['video']) }}"
                type="video/mp4">
                </video>
            </div>
        </div>
        @endif --}}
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
                                            class="form-control original_attribute_select attribute-option">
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
                                {{-- @dd($attributes) --}}
                                @if (isset($inventory))
                                @php
                                $count_attribute = 0;
                                @endphp
                                @foreach ($inventory->attributes as $attribute)
                                @php
                                $count_option = 0;
                                $count_attribute++;
                                @endphp
                                <tr style="text-align:left" count="{{ $count_attribute }}">
                                    <td>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label>{{ __('Name arabic') }}</label>
                                                <input type="text"
                                                    name="attribute[{{ $count_attribute }}][name_ar]"
                                                    class="form-control"
                                                    value="{{ $attribute->name_ar }}" required>

                                                <input type="hidden" class="crud" value="insert"
                                                    name="attribute[{{ $count_attribute }}][status]"
                                                    id="">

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
                                                        name="attribute[{{ $count_attribute }}][options][{{ $count_option }}][name_ar]"
                                                        class="form-control select2">
                                                        @foreach ($attribute->options as $attribute_option)
                                                        <option
                                                            {{ $option->pivot->attribute_option_id == $attribute_option->id ? 'selected' : '' }}
                                                            value="{{ $attribute_option->id }}">
                                                            {{ $attribute_option->name_ar }}
                                                        </option>
                                                        @endforeach
                                                    </select>

                                                    <input type="hidden" class="crud"
                                                        value="insert"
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
                            <?php $inventory_user = isset($inventory) ? $inventory->users->pluck('id')->toArray() : []; ?>
                            <select class="select2" name="users_id[]" multiple="multiple">
                                @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ in_array($user->id, $inventory_user) ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    <hr>

</div><!-- /.box-body -->
<div class="box-footer">
    <button type="submit" class="btn btn-info">{{ __('save') }}</button>
</div>