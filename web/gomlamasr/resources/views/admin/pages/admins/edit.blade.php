@extends('admin.layout')
@section('title',__('Edit admin'))
@section('css')
<style>
    fieldset.scheduler-border {
        border: 1px groove #ddd !important;
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 0 0 1.5em 0 !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
        box-shadow: 0px 0px 0px 0px #000;
        direction:rtl;
        width: fit-content;
    }

    legend.scheduler-border {
        font-size: 1.2em !important;
        font-weight: bold !important;
        width: auto;
        padding: 0 10px;
        border-bottom: none;
    }

    label.form-check-label {
        width: 400px;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        padding: 4px 2px;
    }
    label input {
        width: 17px;
        height: 17px;
    }
</style>
@endsection
@section('breadcrump')
  <h1>
    {{ __('Edit admin') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/admins') }}"><i class="fa fa-tasks"></i> {{__('Admins')}}</a></li>
    <li class="active">{{__('Edit admin')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Edit admin') }}</h3>
            </div><!-- /.box-header -->
            <form action="{{route('admins.update',$admin['id'])}}" method="POST" id="page_form">
                @csrf
                @method('put')
                @include('admin.pages.admins._form')
            </form>
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
    <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
    @include('admin.pages.admins.scripts')
@endsection
