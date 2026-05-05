@extends('admin.layout')
@section('title',__('dashboard'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
      {{$category->name}}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/categories') }}"><i class="fa fa-list"></i> {{__('Categories')}}</a></li>
    <li class="active">{{$category->name}}</li>

  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ $category->name }}</h3>
              <button type="button" class="btn btn-primary" onclick="create_modal_subcategory('{{$category->id}}')" style="@if(app()->getLocale()=='ar') float:left @else float:right;@endif">
                  {{__('Create')}}
              </button>
            </div><!-- /.box-header -->
            <div class="box-body">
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
                    @foreach($category->subCategories as $subcategory)
                    <tr>
                        <td>{{$subcategory->id}}</td>
                        <td>{{$subcategory->name_ar}}</td>
                        <td>{{$subcategory->name_en}}</td>
                        <td>
                            <label class="switch">
                                  <input type="checkbox" name="active" @if($subcategory->active) checked  @endif onclick="change_status('{{$subcategory->id}}')">
                                  <span class="slider round"></span>
                              </label>
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" onclick="edit_modal('{{$subcategory}}')"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_category('{{$subcategory->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('categories.destroy',$subcategory->id)}}" id="delete-{{$subcategory->id}}">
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