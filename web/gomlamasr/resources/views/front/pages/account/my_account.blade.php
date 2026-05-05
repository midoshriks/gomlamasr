@extends('front.pages.account.index')
@section('account_title')
   {{__('My Account')}}
@endsection
@section('css')
  <link href="{{url('assets/front/css/about.css')}}" rel="stylesheet">
@endsection
@section('account_content')
<main>
<div class="content">
   

    <div class="row justify-content-center" style="margin-top:10px;">
        <div class="col-lg-4 col-md-4">
            <div class="box_feat">
                <h3 style="color:blue">{{__('Total Orders')}}</h3>
                <h3 style="color:blue">{{$total_orders}}</h3>
            </div>
        </div>
        <div class="col-lg-4 col-md-4">
            <div class="box_feat">
                <h3 style="color:#f39c12">{{__('Total Payments')}}</h3>
                <h3 style="color:#f39c12">{{formated_price($total_payments)}}</h3>
            </div>
        </div>
        <div class="col-lg-4 col-md-4">
            <div class="box_feat">
                <h3 style="color:green">{{__('Total Earning')}}</h3>
                <h3 style="color:green">{{formated_price($total_commission)}}</h3>
            </div>
        </div>
    </div>
</div>
</main>
@endsection
@section('account_scripts')
<script>
  $(document).ready(function(){

      $('#my_account').addClass('active');
  });
</script>
@endsection