@extends('admin.layout')
@section('title',__('Translations'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Translations') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Translations')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Translations table') }}</h3>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>{{ __('Key') }}</th>
                    <th>{{ __('Translation') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($translations as $key=>$value)
                    <tr>
                        <td>{{$key}}</td>
                        <td>{{$value}}</td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm" onclick="edit_row('{{$key}}','{{$value}}')"><i class="fa fa-edit"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
              </table>
            </div><!-- /.box-body -->
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
  @include('admin.pages.translations._form')

@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  @include('admin.pages.translations.translation_js')
@endsection