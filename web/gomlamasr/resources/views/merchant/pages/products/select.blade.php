@extends('merchant.layout')
@section('title', __('Products'))
@section('breadcrump')
    <h1>
        {{ __('Products') }}
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li><a href="{{ url('merchant/products') }}"><i class="fa fa-shopping-bag"></i> {{ __('Products') }}</a></li>
        <li class="active">{{ __('Create product') }}</li>
    </ol>
@endsection
@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title">{{ __('Create product') }}</h3>
                </div><!-- /.box-header -->

                <form action="{{ url('merchant/products/select') }}" method="POST" id="product_form"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="box-body">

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
                                    <select class="form-control select2" id="subcategory" name="subcategory_id"
                                        required></select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="brand">إختيار منتج من منتجات جمله مصر</label>
                                    <select class="form-control select2" name="product_id" id="product" required>
                                      
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <a href="https://wa.me/201122127701?text=يرجى التواصل معنا لاضافة المنتج" class="btn btn-default">
                            إنشاء منتج
                            غير متواجد</a>
                        <button type="submit" class="btn btn-info">{{ __('save') }}</button>
                    </div>

                </form>

            </div><!-- /.box -->
        </div><!-- /.col -->
    </div><!-- /.row -->
@endsection
@section('scripts')
    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>
    <script src="{{ URL::asset('assets/admin/plugins/dropzone/dropzone.js') }}"></script>
    <script>
        $('.select2').select2({
            width: '100%'
        });

        $('#category').change(function() {
            id = $(this).val();
            $.ajax({
                url: `{{ url('admin/categories/getSubcategoies') }}` + `/` + id,
                success: function(data) {
                    subcategories =
                        '<option>{{ trans('select subcategory') }}</option>';
                    for (i = 0; i < data.length; i++) {
                        subcategories += `<option id="subcategory-` + data[i].id +
                            `" value="` + data[i].id + `">` + data[i].name + `</option>`;
                    }
                    $('#subcategory').html(subcategories);
                    $('#product').html('');
                }
            });
        });


        $('#subcategory').change(function() {
            id = $(this).val();
            $.ajax({
                url: `{{ url('admin/categories/subcategoies/getproducts') }}` + `/` + id,
                success: function(data) {
                    products =
                        '<option disabled>{{ trans('select product') }}</option>';
                    for (i = 0; i < data.length; i++) {
                        products += `<option id="product-` + data[i].id +
                            `" value="` + data[i].id + `">` + data[i].name + `</option>`;
                    }
                    $('#product').html(products);
                }
            });
        });
    </script>
@endsection
