@extends('merchant.layout')
@section('title',__('Create merchant'))
@section('css')

@endsection
@section('breadcrump')
  <h1>
    {{ __('Create merchant') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('merchant/merchants') }}"><i class="fa fa-tasks"></i> {{__('Merchants')}}</a></li>
    <li class="active">{{__('Create merchant')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Create merchant') }}</h3>
            </div><!-- /.box-header -->
            <form action="{{route('merchants.store')}}" method="POST" id="page_form">
                @csrf
                @include('merchant.pages.merchants._form')
            </form>
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
    @include('merchant.pages.merchants.scripts')
@endsection