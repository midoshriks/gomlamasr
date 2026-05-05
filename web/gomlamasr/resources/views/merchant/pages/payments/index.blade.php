@extends('merchant.layout')
@section('title',__('Payments'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
  <link href="{{url('assets/front/css/about.css')}}" rel="stylesheet">

@endsection
@section('breadcrump')
  <h1>
    {{ __('Payments') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Dashboard')}}</a></li>
    <li class="active">{{__('Payments')}}</li>
  </ol>
@endsection

@section('content')

<div class="content">
   
    <div class="row justify-content-center" style="margin-top:10px;">
          <div class="col-lg-12 text-center">
             <h4 class="pb-3 title_heading">{{__('Balance')}}</h4>
          </div>
          <div class="col-lg-6 col-md-6">
            <div class="box_feat">
              <h4 style="color:#05741f">{{__('Confirmed balance')}}</h4>
              <h4 style="color:#05741f">{{formated_price(auth()->guard('merchant')->user()->confirmed_balance)}}</h4>
            </div>
          </div>
          <div class="col-lg-6 col-md-6">
            <div class="box_feat">
              <h4 style="color:#f39c12">{{__('Hold balance')}}</h4>
              <h4 style="color:#f39c12">{{formated_price(auth()->guard('merchant')->user()->hold_balance)}}</h4>
            </div>
          </div>
          <div class="col-lg-6 col-md-6">
              <div class="box_feat">
                <h4 style="color:#111;">{{__('Paid balance')}}</h4>
                <h4 style="color:#111;">{{formated_price(auth()->guard('merchant')->user()->paid_balance)}}</h4>
              </div>
          </div>
          <div class="col-lg-6 col-md-6">
            <div class="box_feat">
              <h4 style="color:#0073b7">{{__('Available balance')}}</h4>
              <h4 style="color:#0073b7">{{formated_price(Auth::guard('merchant')->user()->total_balance)}}</h4>
            </div>
          </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <a href="{{route('merchant.payment.details')}}" class="btn btn-primary" style="margin-bottom: 5px;"> {{__('Payments Details')}}</a>
          <a href="{{route('merchant.payment_request')}}" class="btn btn-primary" style="margin-bottom: 5px;"><i class="fa fa-usd"></i> {{__('Payment request')}}</a>
          <table class="table table-striped text-center" id="payments_table">
              <thead>
                <tr>
                  <th width="10px">
                      {{__('#')}}
                  </th>
                  <th>
                      {{__('Amount')}}
                  </th>
                  <th>
                      {{__('Payment Method')}}
                  </th>
                  <th>
                      {{__('Payment status')}}
                  </th>
                  <th>
                      {{__('Request date')}}
                  </th>
                </tr>
              </thead>
              <tbody>
                    @if(count($payment_requests))
                      @foreach($payment_requests as $payment_request)
                      <tr>
                        <td>#{{$payment_request->id}}</td>
                        <td>{{formated_price($payment_request->amount)}}</td>
                        <td>{{__(optional($payment_request['payment_method'])['name'])}}</td> 
                        <td>
                          @if($payment_request['paid'])
                            <i class="fa fa-check text-success"></i>
                          @else 
                            <i class="fa fa-times text-danger"></i>
                          @endif
                        </td>
                        <td>{{date('d/m/Y H:i',strtotime($payment_request->created_at))}}</td>
                      </tr>
                      @endforeach  
                    @else 
                     <tr>
                        <td colspan="5">
                          {{__('No Payment requests found')}}
                        </td>
                     </tr>
                    @endif          
              </tbody>
            </table>
        </div>
      </div>
    
      <div class="row" id="pagination">{!! $payment_requests->links() !!}</div>
</div>



 
@endsection

@section('scripts')
  <script>
    $(document).ready(function(){
        $('#payments').addClass('active');
    });
  </script>
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  @include('merchant.pages.payments.index_js')
@endsection
