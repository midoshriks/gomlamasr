@extends('admin.layout')
@section('title',__('States'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('States') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active"><i class="fa fa-truck"></i> {{__('States')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('States table') }}</h3>
              <button type="button" class="btn btn-primary" onclick="create_state()" style="float:@if(app()->getLocale()=='ar') left @else right @endif">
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
                    <th>{{ __('Cities') }}</th>
                    <th>{{ __('Active') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($states as $state)
                    <tr>
                        <td>{{$state->id}}</td>
                        <td>{{$state->name_ar}}</td>
                        <td>{{$state->name_en}}</td>
                        <td><a class="btn btn-sm btn-info" href="{{route('states.show',$state->id)}}"><i class="fa fa-eye"></i></a></td>
                        <td>
                          <label class="switch">
                            <input type="checkbox" name="active" @if($state->active) checked  @endif onclick="change_status('{{$state->id}}')">
                            <span class="slider round"></span>
                          </label>
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" onclick="edit_state('{{$state}}')"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_state('{{$state->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('states.destroy',$state->id)}}" id="delete-{{$state->id}}">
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
      @include('admin.pages.shipping.state_modal')
@endsection

@section('scripts')
  @include('admin.pages.shipping.state_js')
@endsection