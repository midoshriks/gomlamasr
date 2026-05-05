@extends('admin.layout')
@section('title',__('Edit Document'))
@section('css')

@endsection
@section('breadcrump')
  <h1>
    {{ __('Edit Document') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/documents') }}"><i class="fa fa-shopping-bag"></i> {{__('Documents')}}</a></li>
    <li class="active">{{__('Edit Document')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Edit Document') }}</h3>
            </div><!-- /.box-header -->
            <form action="{{route('documents.update',$document['id'])}}" method="POST" id="document_form">
                @csrf
                @method('put')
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