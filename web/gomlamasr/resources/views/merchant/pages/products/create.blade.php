@extends('merchant.layout')
@section('title',__('Create product'))
@section('css')
<link rel="stylesheet" href="{{URL::asset('assets/admin/plugins/dropzone/dropzone.css')}}">
@endsection
@section('breadcrump')
  <h1>
    {{ __('Products') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('merchant/products') }}"><i class="fa fa-shopping-bag"></i> {{__('Products')}}</a></li>
    <li class="active">{{__('Create product')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Create product') }}</h3>
            </div><!-- /.box-header -->
            <form action="{{route('merchant.products.store')}}" method="POST" id="product_form" enctype="multipart/form-data">
                @csrf
                @include('merchant.pages.products._form')
            </form>
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  <script src="{{URL::asset('assets/admin/plugins/dropzone/dropzone.js')}}"></script>
  @include('merchant.pages.products.product_js')
@endsection