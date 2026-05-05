@extends('admin.layout')
@section('title',__('Edit page'))
@section('css')

@endsection
@section('breadcrump')
  <h1>
    {{ __('Pages') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/pages') }}"><i class="fa fa-shopping-bag"></i> {{__('Pages')}}</a></li>
    <li class="active">{{__('Edit page')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Edit page') }}</h3>
            </div><!-- /.box-header -->
            <form action="{{route('pages.update',$page->id)}}" method="POST" id="page_form">
                @csrf
                @method('put')
                @include('admin.pages.pages._form')
            </form>
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
  @include('admin.pages.pages.page_js')
@endsection