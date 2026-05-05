@extends('admin.layout')
@section('title', 'تعديل المخزون')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('assets/admin/plugins/dropzone/dropzone.css') }}">
@endsection
@section('breadcrump')
    <h1>
        المخزون
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/Dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li><a href="{{ url('admin/Products') }}"><i class="fa fa-shopping-bag"></i> {{ __('Products') }}</a></li>
        <li class="active">{{ 'تعديل المخزون' }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title">{{ 'تعديل المخزون' }}</h3>
                </div><!-- /.box-header -->
                <form action="{{ route('inventories.update', $product->id) }}" method="POST" id="product_form"
                    enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    @include('admin.pages.inventories._form')
                </form>
            </div><!-- /.box -->
        </div><!-- /.col -->
    </div><!-- /.row -->

    @if ($product->inventoryStockHistories->count() > 0)
        @include('admin.pages.inventories.stock')
    @endif

@endsection

@section('scripts')
    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>
    <script src="{{ URL::asset('assets/admin/plugins/dropzone/dropzone.js') }}"></script>
    @include('admin.pages.inventories.product_js')
@endsection
