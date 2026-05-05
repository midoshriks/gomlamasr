@extends('admin.layout')
@section('title',__('Create Document'))
@section('css')

@endsection
@section('breadcrump')
  <h1>
    {{ __('Create Document') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/documents') }}"><i class="fa fa-shopping-bag"></i> {{__('Documents')}}</a></li>
    <li class="active">{{__('Create Document')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Create Document') }}</h3>
            </div><!-- /.box-header -->
            <form action="{{route('documents.store')}}" method="POST" id="document_form">
                @csrf
                @include('admin.pages.documents._form')
            </form>
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  <!-- DATA TABES SCRIPT -->
  <script src="{{URL::asset('assets/admin/plugins/datatables/jquery.dataTables.js')}}" type="text/javascript"></script>
  <script src="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.js')}}" type="text/javascript"></script>
  @include('admin.pages.documents.scripts')
@endsection