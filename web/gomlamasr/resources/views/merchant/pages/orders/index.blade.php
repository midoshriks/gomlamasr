@extends('merchant.layout')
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
    <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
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
              <div class="row">
                <div class="col-lg-4">
                  <label for="status">{{__('Status')}}</label>
                  <br>
                  <select name="" id="status" class="form-control">
                    <option value="">{{__('All')}}</option>
                    <option value="{{__('Pending')}}">{{__('Pending')}}</option>
                    <option value="{{__('Hold')}}">{{__('Hold')}}</option>
                    <option value="{{__('Confirmed')}}">{{__('Confirmed')}}</option>
                    <option value="{{__('Sending')}}">{{__('Sending')}}</option>
                    <option value="{{__('Delivered')}}">{{__('Delivered')}}</option>
                    <option value="{{__('Canceled')}}">{{__('Canceled')}}</option>
                    <option value="{{__('The price is being received')}}">{{__('The price is being received')}}</option>
                  </select>
                </div>
              </div>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Customer Name') }}</th>
                    <th>{{ __('State') }}</th>
                    <th>{{ __('Products') }}</th>
                    <th>{{ __('Total') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Order date') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{$order->order_id}}</td>
                        <td>
                          {{$order->customer->name}}
                        </td>
                        <td>
                          @if(isset($order->customer->state))
                            {{$order->customer->state->name}}
                          @endif
                        </td>
                        <td>
                          @foreach($order->order_products as $order_product)
                            @if(@$order_product->product->merchant_id == auth()->guard('merchant')->user()->id)
                            <p>• <small>{{ $order_product->product->name }}</small></p>
                            @endif
                          @endforeach
                        </td>
                        <td>{{formated_price($order->total)}}</td>
                        <td><span  class="btn  btn-sm" style="background-color:{{$order->statusColor()}};color:white;" >{!! $order->getStatus() !!}</span></td>
                        <td>{{date('d-m-Y',strtotime($order->created_at))}}</td>
                        <td>
                            <a class="btn btn-info btn-sm" href="{{route('merchant.orders.show',$order->id)}}"><i class="fa fa-eye"></i></a>
                            <!-- <a class="btn btn-warning btn-sm" href="{{route('merchant.orders.receipt',$order->id)}}"><i class="fa fa-print"></i></a> -->
                            <!-- <a class="btn btn-primary btn-sm" href="{{route('merchant.orders.edit',$order->id)}}"><i class="fa fa-edit"></i></a> -->
                            <!-- <button type="button" class="btn btn-danger btn-sm" onclick="delete_order('{{$order->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('merchant.orders.destroy',$order->id)}}" id="delete-{{$order->id}}">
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
      @include('merchant.pages.orders.status_modal')
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  @include('merchant.pages.orders.order_js')
@endsection
