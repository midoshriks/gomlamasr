@extends('admin.layout')
@section('title',__('Orders'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Orders') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active"><i class="fa fa-shopping-cart"></i> {{__('Orders')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Orders table') }}</h3>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Created at') }}</th>
                    <th>{{ __('User') }}</th>
                    <th>{{ __('Order') }}</th>
                    <th>{{ __('Change Status') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($order_returns as $return)
                    <tr>
                        <td>{{$return->id}}</td>
                        <td>{{date('d-m-Y',strtotime($return->created_at))}}</td>
                        <td><a href="{{route('users.show',$return['user']['id'])}}" class="btn btn-info"><i class="fa fa-eye"></i> {{$return->user['name']}}</a></td>
                        <td><a href="{{route('orders.show',$return['order']['id'])}}" class="btn btn-info"><i class="fa fa-eye"></i> #{{$return->order['id']}}</a></td>

                        <td>
                            @if($return['status'])
                                <!-- <a href="{{route('order_returns.change_status',$return['id'])}}" class="btn btn-danger">
                                    <i class="fa fa-times"></i> {{__('Cancel')}}
                                </a> -->
                                تم الموافقة
                            @else
                                <a onclick="confirmation_return_order('{{route("order_returns.change_status",$return->id)}}')" href="javascript:void(0)" class="btn btn-success">
                                    <i class="fa fa-check"></i> {{__('Approve')}}
                                </a>
                            @endif
                        </td>
                        <td>
                            <a class="btn btn-info btn-sm" href="{{route('order_returns.show',$return->id)}}"><i class="fa fa-eye"></i></a>
                            @if(!$return['status'])
                            <a class="btn btn-primary btn-sm" href="{{route('order_returns.edit',$return->id)}}"><i class="fa fa-edit"></i></a>
                            @endif

                            <!-- <button type="button" class="btn btn-danger btn-sm" onclick="delete_order('{{$return->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('order_returns.destroy',$return->id)}}" id="delete-{{$return->id}}">
                              @csrf
                              @method('delete')
                            </form> -->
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
  @include('admin.pages.order_returns.scripts')
@endsection
