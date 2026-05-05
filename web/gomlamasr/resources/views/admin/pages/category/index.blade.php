@extends('admin.layout')
@section('title',__('Categories'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Categories') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Categories')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Categories table') }}</h3>
              <button type="button" class="btn btn-primary" onclick="create_modal()" style="float:@if(app()->getLocale()=='ar') left @else right @endif">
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
                    <th>{{ __('Subcategories') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>{{$category->id}}</td>
                        <td>{{$category->name_ar}}</td>
                        <td>{{$category->name_en}}</td>
                        <td>
                          <a href="{{route('categories.show',$category->id)}}" class="btn btn-info"><i class="fa fa-list"></i></a>
                        </td>
                        <td>
                              <label class="switch">
                                  <input type="checkbox" name="active" @if($category->active) checked  @endif onclick="change_status('{{$category->id}}')">
                                  <span class="slider round"></span>
                              </label>
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" onclick="edit_modal('{{$category}}')"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_category('{{$category->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('categories.destroy',$category->id)}}" id="delete-{{$category->id}}">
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
@include('admin.pages.category._form')      
@endsection

@section('scripts')
  @include('admin.pages.category.category_js')
@endsection