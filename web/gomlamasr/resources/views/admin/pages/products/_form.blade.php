<div class="box-body">

    <div class="row">
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="stock">{{ __('Gomlamasr Commission') }}</label>
                <div class="form-check">
                    <label class="form-check-label" for="percentage">{{ __('Percentage') }}</label>
                    <input class="form-check-input" type="radio" name="commission_type" value="percentage"
                        id="percentage" @if (isset($product) && $product->commission_type == 'percentage') checked @endif>
                </div>
                <div class="form-check">
                    <label class="form-check-label" for="fixed">{{ __('Fixed amount') }}</label>
                    <input class="form-check-input" type="radio" name="commission_type" value="fixed" id="fixed"
                        @if (isset($product) && $product->commission_type == 'fixed') checked @endif>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="commission_value">{{ __('Commission value') }}</label>
                <input type="number" class="form-control" id="commission_value" name="commission_value"
                    placeholder="{{ __('Enter Commission value') }}"
                    @if (isset($product)) value="{{ $product->commission_value }}" @endif step="0.0001"
                    required>
            </div>
        </div>

    </div>


    <hr style="width:100%;height:2px; background:#ccc;">
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group">
                <label for="name_ar">{{ __('Name arabic') }}</label>
                <input type="text" class="form-control" id="name_ar" name="name_ar"
                    placeholder="{{ __('Enter name arabic') }}"
                    @if (isset($product)) value="{{ $product->name_ar }}" @endif required>
            </div>
        </div>


        <div class="col-sm-4">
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


    <div class="row">
        <div class="col-sm-3">
            <div class="form-group">
                <label for="weight">{{ __('Weight') }} ( {{ __('KG') }} )</label>
                <input type="number" step='any' class="form-control" id="weight" name="weight"
                    placeholder="{{ __('Weight') }}"
                    @if (isset($product)) value="{{ $product->weight }}" @endif>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="height">{{ __('Height') }} ( {{ __('CM') }} )</label>
                <input type="number" step='any' class="form-control" id="height" name="height"
                    placeholder="{{ __('Height') }}"
                    @if (isset($product)) value="{{ $product->height }}" @endif>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="width">{{ __('Width') }} ( {{ __('CM') }} )</label>
                <input type="number" step='any' class="form-control" id="width" name="width"
                    placeholder="{{ __('Width') }}"
                    @if (isset($product)) value="{{ $product->width }}" @endif>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="form-group">
                <label for="length">{{ __('Length') }} ( {{ __('CM') }} )</label>
                <input type="number" step='any' class="form-control" id="length" name="length"
                    placeholder="{{ __('Length') }}"
                    @if (isset($product)) value="{{ $product->length }}" @endif>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-sm-6">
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
        <div class="col-sm-6">
            <div class="form-group">
                <label for="subcategory">{{ __('subcategory') }}</label>
                <select class="form-control select2" id="subcategory" name="subcategory_id" required></select>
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
                                    <source src="{{ url('uploads/products/' . $product['video']) }}"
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
        <div class="col-lg-12">
            <div class="box box-solid box-primary">
                <div class="box-header text-center">
                    <h4 class="box-title">{{ __('Images') }}</h4>
                    <p class="text-center">{{ __('Drang and drop images') }}</p>
                    <div class="box-tools pull-right">
                        <button class="btn btn-primary btn-sm" data-widget="collapse"><i
                                class="fa fa-minus"></i></button>
                        <button class="btn btn-primary btn-sm" data-widget="remove"><i
                                class="fa fa-times"></i></button>
                    </div>
                </div>
                <div class="box-body">
                    <div id="dropzone" class="dropzone"></div>
                </div>
            </div>
        </div>
    </div><!-- /.box-body -->
    <div class="box-footer">
        <button type="submit" class="btn btn-info">{{ __('save') }}</button>
    </div>
