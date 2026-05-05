@extends('admin.layout')
@section('title',__('Edit order'))
@section('css')
<style>
.select2{
    text-align: left
}
</style>
@endsection
@section('breadcrump')
  <h1>
    {{ __('Order') }}#{{$order->order_id}}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/orders') }}"><i class="fa fa-shopping-cart"></i> {{__('Orders')}}</a></li>
    <li class="active">{{__('Edit order')}}</li>
  </ol>
@endsection

@section('content')

  @include('admin.pages.orders._form')
  @include('admin.pages.orders.order_product_modal')
  @include('admin.pages.orders.create_order_product')
      
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  @include('admin.pages.orders.edit_js')
@endsection