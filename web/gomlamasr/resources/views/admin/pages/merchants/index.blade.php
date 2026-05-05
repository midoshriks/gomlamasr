@extends('admin.layout')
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
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Merchants')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Merchants table') }}</h3>
              <button type="button" class="btn btn-primary"  style="float:@if(app()->getLocale()=='ar') left @else right @endif" onclick="create_merchant()">
                  {{__('Create')}}
              </button>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <div class="row">
                <div class="col-lg-4">
                  <label for="">{{__('Status')}}</label>
                  <select name="" id="status" class="form-control">
                    <option value="">{{__('All')}}</option>
                    <option value="{{__('Active')}}">{{__('Active')}}</option>
                    <option value="{{__('Unactive')}}">{{__('Unactive')}}</option>
                  </select>
                </div>
              </div>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Phone') }}</th>
                    <th>{{ __('State') }}</th>
                    <th>{{ __('Change status') }}</th>
                    <th>{{ __('Status') }}</th>

                    <th>{{__('Total balance')}}</th>
                    <th>{{__('Confirmed balance')}}</th>
                    <th>{{__('Paid balance')}}</th>

                    <th>{{ __('Created at') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($merchants as $merchant)
                    <tr>
                        <td>{{$merchant->id}}</td>
                        <td>{{$merchant->name}}</td>
                        <td>{{$merchant['phone']}}</td>
                        <td>
                          @if(isset($merchant['state']))
                            {{$merchant['state']['name']}}
                          @endif
                        </td>
                        <td>
                            <label class="switch">
                                <input type="checkbox" name="active" @if($merchant->active) checked  @endif onclick="change_status('{{$merchant->id}}')">
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td>
                          @if($merchant['active'])
                          <span class="text-success">{{__('Active')}}</span>
                          @else
                          <span class="text-danger">{{__('Unactive')}}</span>
                          @endif
                        </td>

                        <td>{{$merchant->total_balance}}</td>
                        <td>{{$merchant->confirmed_balance}}</td>
                        <td>{{$merchant->paid_balance}}</td>

                        <td>{{date('d-m-Y',strtotime($merchant->created_at))}}</td>

                        <td>
                            <a class="btn btn-sm btn-default" href="{{ route('merchant.secretLogin', $merchant['id'] ) }}" data-toggle="tooltip" data-original-title=" Secret Login"><i class="fa fa-sign-in" aria-hidden="true"></i></a>
                            <a class="btn btn-info btn-sm" href="{{route('merchants.show',$merchant->id)}}"><i class="fa fa-eye"></i></a>
                            <a class="btn btn-primary btn-sm" onclick="edit_merchant('{{$merchant['id']}}')"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_merchant('{{$merchant->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('merchants.destroy', $merchant->id)}}" id="delete-{{$merchant->id}}">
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
      @include('admin.pages.merchants._form')
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  @include('admin.pages.merchants.merchants_index_js')
@endsection
