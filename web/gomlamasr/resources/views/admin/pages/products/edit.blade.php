@extends('admin.layout')
@section('title',__('Edit product'))
@section('css')
<link rel="stylesheet" href="{{URL::asset('assets/admin/plugins/dropzone/dropzone.css')}}">
@endsection
@section('breadcrump')
  <h1>
    {{ __('Products') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/Dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/Products') }}"><i class="fa fa-shopping-bag"></i> {{__('Products')}}</a></li>
    <li class="active">{{__('Edit product')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Edit product') }}</h3>
            </div><!-- /.box-header -->
            <form action="{{route('products.update',$product->id)}}" method="POST" id="product_form" enctype="multipart/form-data">
                @csrf
                @method('put')
                @include('admin.pages.products._form')
            </form>
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  <script src="{{URL::asset('assets/admin/plugins/dropzone/dropzone.js')}}"></script>
  @include('admin.pages.products.product_js')
@endsection