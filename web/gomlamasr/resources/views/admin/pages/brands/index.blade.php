@extends('admin.layout')
@section('title',__('Brands'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
  <link href="{{URL::asset('assets/css/select2.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Brands') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Brands')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Brands table') }}</h3>
              <button type="button" class="btn btn-primary" onclick="create_modal()" style="@if(app()->getLocale()=='ar') float:left @else float:right;@endif">
                  {{__('Create')}}
              </button>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Name arabic') }}</th>
                    <th>{{ __('Name english') }}</th>
                    {{-- <th>{{ __('Status') }}</th> --}}
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($brands as $brand)
                    <tr>
                        <td>{{$brand->id}}</td>
                        <td>{{$brand->name_ar}}</td>
                        <td>{{$brand->name_en}}</td>
                        {{-- <td>
                              <label class="switch">
                                  <input type="checkbox" name="active" @if($brand->active) checked  @endif onclick="change_status('{{$brand->id}}')">
                                  <span class="slider round"></span>
                              </label>
                        </td> --}}
                        <td>
                            <a class="btn btn-primary btn-sm" onclick="edit_modal('{{$brand}}')"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_brand('{{$brand->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('brands.destroy',$brand->id)}}" id="delete-{{$brand->id}}">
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
@include('admin.pages.brands._form')      
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  @include('admin.pages.brands.brand_js')
@endsection