@extends('admin.layout')
@section('title',__('Product change request'))
@section('css')

@endsection
@section('breadcrump')
  <h1>
    {{ __('Product change request') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/product_change_request') }}"><i class="fa fa-envelope"></i> {{__('Product change request')}}</a></li>
    <li class="active">{{__('Show Product change request')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">

            <div class="box-header">
              <h3 class="box-title">{{ __('Product change request') }}</h3>
              <!-- <a href="{{route('products.show',$product_change_request['product_id'])}}" class="btn btn-primary" style="@if(app()->getLocale()=='ar')float:left @else float:right @endif;margin-left:5px;">
                {{__('Product details')}}
              </a> -->
              <a href="{{route('merchants.show',$product_change_request['merchant_id'])}}" class="btn btn-primary" style="@if(app()->getLocale()=='ar')float:left @else float:right @endif;margin-left:5px;">
                {{__('Merchant')}}
              </a>
            </div><!-- /.box-header -->


            <div class="box-body">
                <div class="row">
                    <div class="col-lg-12">
                        <h4>{{__('Details')}}</h4>
                        <p>{{$product_change_request['details']}}</p>
                        <br>
                        <div style="width:70%">
                          <img style="max-width: 100%;" src="{{url('uploads/product_change_request') .'/'. $product_change_request['image']}}" alt="">
                        </div>
                    </div>
                </div>
        
            </div>

          </div><!-- /.box -->

          <!-- <div class="box box-primary">
                <div class="row">
                        
                        <form method="POST" action="{{route('product_change_request.update',$product_change_request['id'])}}">
                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 direction">
                              <div class="box box-info">
                                  <div class="box-header">
                                    <i class="fa fa-check"></i>
                                    <h3 class="box-title">{{__('Problem Solution')}}</h3>
                                  </div>
                                    @csrf
                                    @method('put')
                                    <div class="box-body">
                                        
                                        <div>
                                          <textarea name="solution" class="textarea" placeholder="{{__('Problem Solution')}}" style="width: 100%; height: 125px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;" required>{{$product_change_request['solution']}}</textarea>
                                        </div>
                                      
                                    </div>
                                  <div class="box-footer clearfix">
                                    <button class="pull-right btn btn-success" id="sendEmail">{{__('Save')}}</button>
                                  </div>
                                </div>
                          </div>
                        </form>
                  </div>
          </div> -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
    @include('admin.pages.product_change_request.scripts')
@endsection