@extends('admin.layout')
@section('title',__('Admins'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Admins') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Admins')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Admins table') }}</h3>
              <a href="{{route('admins.create')}}" type="button" class="btn btn-primary"  style="float:@if(app()->getLocale()=='ar') left @else right @endif">
                  {{__('Create')}}
              </a>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{__('Roles')}}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                    <tr>
                        <td>{{$admin->id}}</td>
                        <td>{{$admin->username}}</td>
                        <td>
                            @foreach($admin->roles as $role)
                              {{optional($role->role)->name}},
                            @endforeach
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{route('admins.edit',$admin['id'])}}"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_admin('{{$admin->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('admins.destroy',$admin->id)}}" id="delete-{{$admin->id}}">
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
  <!-- DATA TABES SCRIPT -->
  @include('admin.pages.admins.scripts')
@endsection
