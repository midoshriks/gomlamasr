@extends('merchant.layout')
@section('title',__('Merchants'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Merchants') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Merchants')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Merchants table') }}</h3>
              <a href="{{route('merchants.create')}}" type="button" class="btn btn-primary"  style="float:@if(app()->getLocale()=='ar') left @else right @endif">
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
                    @foreach($merchants as $merchant)
                    <tr>
                        <td>{{$merchant->id}}</td>
                        <td>{{$merchant->username}}</td>
                        <td>
                            @foreach($merchant['roles'] as $role)
                              {{$role['role']['name']}},
                            @endforeach
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{route('merchants.edit',$merchant['id'])}}"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_merchant('{{$merchant->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('merchants.destroy',$merchant->id)}}" id="delete-{{$merchant->id}}">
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
  @include('merchant.pages.merchants.scripts')
@endsection