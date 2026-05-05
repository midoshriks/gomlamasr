@extends('admin.layout')
@section('title',__('Roles'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Roles') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Roles')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Roles table') }}</h3>
              <a href="{{route('roles.create')}}" type="button" class="btn btn-primary"  style="float:@if(app()->getLocale()=='ar') left @else right @endif">
                  {{__('Create')}}
              </a>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Name') }}</th>
                    <!-- <th>{{__('Permissions')}}</th> -->
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>{{$role->id}}</td>
                        <td>{{$role->name}}</td>
                        <!-- <td>
                            @if(!empty($role['permissions']))
                                @foreach($role['permissions'] as $permission)
                                    @lang($permission['permission']['name']),
                                @endforeach
                            @endif
                        </td> -->
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{route('roles.edit',$role['id'])}}"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_role('{{$role->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('roles.destroy',$role->id)}}" id="delete-{{$role->id}}">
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
  @include('admin.pages.roles.scripts')
@endsection
