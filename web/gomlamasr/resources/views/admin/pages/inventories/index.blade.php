@extends('admin.layout')
@section('title',__('Products'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="{{URL::asset('assets/admin/plugins/dropzone/dropzone.css')}}">
@endsection
@section('breadcrump')
  <h1>
    {{ __('Products') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Products')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Products table') }}</h3>
              <a href="{{route('products.create')}}" class="btn btn-primary"  style="float:@if(app()->getLocale()=='ar') left @else right @endif">
                  {{__('Create')}}
              </a>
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
                    <th>{{ __('Merchant') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Serial Number') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Storehouse') }}</th>
                    <th>{{ __('Total Stock') }}</th>
                    <th>{{ __('Stock') }}</th>
                    <th>{{ __('Selling times') }}</th>
                    <th>{{ __('Hold times') }}</th>
                    <th>{{ __('Pending times') }}</th>                    
                    <th>{{ __('Canceled times') }}</th>                    
                    <th>{{ __('Provider') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Offer') }}</th>
                    <th>{{ __('Change status') }}</th>
                    <th>{{ __('Status')}}</th>

                    <th width="150px">{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{$product->id}}</td>
                        <td>
                          @if($product['merchant'])
                          <a href="{{route('merchants.show',$product->merchant['id'])}}" class="btn btn-default">
                            <i class="fa fa-eye"></i> {{$product->merchant['name']}}
                          </a>
                          @endif
                        </td>
                       <td>{{$product->name_ar}}</td>
                        <td>{{$product->serial_number}}</td>
                        <td>{{$product->type}}</td>
                        <td>{{__($product->storehouse)}}</td>
                        <td>{{$product->total_stock()}}</td>
                        <td>{{$product->stock}}</td>
                        <td>{{$product->selling_times()}}</td>
                        <td>{{$product->hold_times()}}</td>
                        <td>{{$product->pending_times()}}</td>
                        <td>{{$product->canceled_times()}}</td>
                        <td>{{$product->provider}}</td>
                        <td>{{formated_price($product->price)}}</td>
                        <td>{{formated_price($product->offer)}}</td>
                        <td> 
                            <label class="switch">
                                <input type="checkbox" name="active" @if($product->active) checked  @endif onclick="change_status('{{$product->id}}')">
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td>
                          @if($product['active'])
                          <span class="text-success">{{__('Active')}}</span>
                          @else 
                          <span class="text-danger">{{__('Unactive')}}</span>
                          @endif
                        </td>

                        <td>
                            <a class="btn btn-primary btn-sm" href="{{route('products.edit',$product->id)}}"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_product('{{$product->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('products.destroy',$product->id)}}" id="delete-{{$product->id}}">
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
  @include('admin.pages.products.product_index_js')
@endsection