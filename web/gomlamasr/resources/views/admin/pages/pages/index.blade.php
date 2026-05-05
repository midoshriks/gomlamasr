@extends('admin.layout')
@section('title',__('Pages'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="{{URL::asset('assets/admin/plugins/dropzone/dropzone.css')}}">
@endsection
@section('breadcrump')
  <h1>
    {{ __('Pages') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Pages')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Pages table') }}</h3>
              <a href="{{route('pages.create')}}" class="btn btn-primary"  style="float:@if(app()->getLocale()=='ar') left @else right @endif">
                  {{__('Create')}}
              </a>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Name arabic') }}</th>
                    <th>{{ __('Name english') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($pages as $page)
                    <tr>
                        <td>{{$page->id}}</td>
                        <td>{{$page->name_ar}}</td>
                        <td>{{$page->name_en}}</td>
                        <td>
                            <label class="switch">
                                <input type="checkbox" name="active" @if($page->active) checked  @endif onclick="change_status('{{$page->id}}')">
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{route('pages.edit',$page->id)}}"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_page('{{$page->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('pages.destroy',$page->id)}}" id="delete-{{$page->id}}">
                              @csrf
                              @method('delete')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
              </table>
            </div><!-- /.box-body -->
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  @include('admin.pages.pages.page_js')
@endsection