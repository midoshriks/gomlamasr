@extends('merchant.layout')
@section('title',__('Edit Return request'))
@section('css')
<style>
.select2{
    text-align: left
}
</style>
@endsection
@section('breadcrump')
  <h1>
    {{ __('Edit Return request') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('merchant/orders') }}"><i class="fa fa-shopping-cart"></i> {{__('Order returns')}}</a></li>
    <li class="active">{{__('Edit Return request')}}</li>
  </ol>
@endsection

@section('content')
    <form method="POST" action="{{route('order_returns.update',$order_return['id'])}}" id="edit_return_form">
        @csrf 
        @method('put')
        @include('merchant.pages.order_returns._form')       
    </form>
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  <script>
    $('#edit_return_form').validate();
  </script>
@endsection