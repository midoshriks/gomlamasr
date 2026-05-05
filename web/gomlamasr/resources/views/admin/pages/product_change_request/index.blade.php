@extends('admin.layout')
@section('title',__('Product change request'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Product change request') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Product change request')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Product change request table') }}</h3>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Merchant') }}</th>
                    <th>{{ __('Product') }}</th>
                    <th>{{ __('Details') }}</th>
                    <th>{{ __('Image') }}</th>
                    <th>{{ __('Date') }}</th>
                    <!-- <th>{{ __('Solved') }}</th> -->
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($product_change_requests as $request)
                    @php
                    //dd($request->product->name);
                    @endphp
                    <tr style="{{($request->seen == 0)?'background:#e0ffd9;':''}}">
                        <td>{{$request->id}}</td>
                        <td>
                            <a href="{{route('merchants.show',$request['merchant_id'])}}" class="btn btn-primary">
                                <i class="fa fa-eye"></i> {{optional($request->merchant)->name}}
                            </a>
                        </td>
                        <td>
                            <a href="{{route('products.edit',$request['product_id'])}}" class="btn btn-primary">
                                <i class="fa fa-edit"></i> {{optional($request->product)->name}}
                            </a>
                        </td>
                        <td> {{$request['details']}}</td>
                        <td> <img class="img-thumbnail" src="{{url('uploads/product_change_request') .'/'. $request['image']}}" alt=""></td>

                        <td>{{date('d-m-Y H:i',strtotime($request->created_at))}}</td>
                        <!-- <td>
                            @if($request->solution)
                                <i class="fa fa-check" style="color:green"></i>
                            @else 
                                <i class="fa fa-times" style="color:red"></i>
                            @endif
                        </td> -->
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{route('product_change_request.show',$request->id)}}"><i class="fa fa-eye"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_message('{{$request->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('product_change_request.destroy',$request->id)}}" id="delete-{{$request->id}}">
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
  @include('admin.pages.messages.scripts')
@endsection