@extends('merchant.layout')
@section('title',__('Edit merchant'))
@section('css')

@endsection
@section('breadcrump')
  <h1>
    {{ __('Edit merchant') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('merchant/merchants') }}"><i class="fa fa-tasks"></i> {{__('Merchants')}}</a></li>
    <li class="active">{{__('Edit merchant')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Edit merchant') }}</h3>
            </div><!-- /.box-header -->
            <form action="{{route('merchants.update',$merchant['id'])}}" method="POST" id="page_form">
                @csrf
                @method('put')
                <input type="hidden" id="user_roles" value="{{$merchant['roles']}}">
                @include('merchant.pages.merchants._form')
            </form>
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
    @include('merchant.pages.merchants.scripts')
@endsection