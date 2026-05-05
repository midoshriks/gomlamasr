@extends('admin.layout')
@section('title',__('Show Payment request receipt'))
@section('css')
  <style>
      .mt-20{
        margin-top: 20px
      }
      
  </style>
  @if(app()->getLocale()=='ar')
  <style>
      .align{
          text-align: right;
      }
  </style>
  @else 
  <style>
    .align{
        text-align: left;
    }
  </style>
  @endif
@endsection
@section('breadcrump')
  <h1>
    {{ __('Merchant Payments') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Dashboard')}}</a></li>
    <li><a href="{{ url('admin/payments') }}"><i class="fa fa-dashboard"></i> {{__('Merchant Payments')}}</a></li>
    <li class="active">{{__('Show Payment request receipt')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">{{ __('Show Payment request receipt') }}</h3>
                <form method="POST" action="{{route('payments_merchants.update',$payment_request['id'])}}" class="no-print" style="display: inline">
                    @csrf
                    @method('put')
                    @if($payment_request['paid'])
                      <button type="submit" class="btn btn-danger btn-sm" style="float:@if(app()->getLocale()=='ar') left @else right @endif">
                       <i class="fa fa-times"></i> {{__('Unpay')}}
                      </button>
                    @else 
                      <button type="submit" class="btn btn-success btn-sm" style="float:@if(app()->getLocale()=='ar') left @else right @endif">
                        <i class="fa fa-check"></i> {{__('Pay')}}
                      </button>
                    @endif
                </form>
                @if(isset($payment_request['merchant']))
                    <a href="{{route('merchants.show',$payment_request->merchant_id)}}" class="btn btn-info btn-sm no-print" style="float:@if(app()->getLocale()=='ar') left @else right @endif;margin-left:5px;margin-right:5px">
                    <i class="fa fa-eye"></i> {{$payment_request['merchant']['name']}}
                    </a>
                @endif
            </div><!-- /.box-header -->
            <div class="box-body" style="font-size: 18px">
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th width="10px" style="white-space: nowrap">{{__('Payment request no.')}} :</th>
                                    <td class="align">
                                        #{{$payment_request['id']}}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="10px" style="white-space: nowrap">{{__('User')}} :</th>
                                    <td class="align">
                                        @if(isset($payment_request['merchant']))
                                            {{$payment_request['merchant']['name']}}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th width="10px" style="white-space: nowrap">
                                        {{__('Amount')}} : 
                                    </th>
                                    <td class="align">
                                        {{formated_price($payment_request['amount'])}}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="10px" style="white-space: nowrap">
                                        {{__('Payment status')}} : 
                                    </th>
                                    <td class="align">
                                        @if($payment_request['paid'])
                                            <span class="text-success">{{__('paid')}}</span>
                                        @else 
                                            <span class="text-danger">{{__('unpaid')}}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th width="10px" style="white-space: nowrap">
                                        {{__('Payment Method')}} :
                                    </th>
                                    <td class="align">
                                        @if(isset($payment_request['payment_method']))
                                            {{__($payment_request['payment_method']['name'])}}
                                        @endif
                                    </td>
                                </tr>
                                @if($payment_request['payment_method_id']==1)
                                    <tr>
                                        <th width="10px" style="white-space: nowrap">
                                            {{__('Bank Name')}} :
                                        </th>
                                        <td class="align">
                                            @if(isset($payment_request['merchant_payment_method']))
                                                {{__($payment_request['merchant_payment_method']['bank_name'])}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th width="10px" style="white-space: nowrap">
                                            {{__('Account Owner Name')}} :
                                        </th>
                                        <td class="align">
                                            @if(isset($payment_request['merchant_payment_method']))
                                                {{__($payment_request['merchant_payment_method']['name'])}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th width="10px" style="white-space: nowrap">
                                            {{__('Account Number')}} :
                                        </th>
                                        <td class="align">
                                            @if(isset($payment_request['merchant_payment_method']))
                                                {{__($payment_request['merchant_payment_method']['account_number'])}}
                                            @endif
                                        </td>
                                    </tr>
                                @elseif($payment_request['payment_method_id']==2)
                                    <tr>
                                        <th width="10px" style="white-space: nowrap">
                                            {{__('Phone Number')}} :
                                        </th>
                                        <td class="align">
                                            @if(isset($payment_request['merchant_payment_method']))
                                                {{__($payment_request['merchant_payment_method']['phone_number'])}}
                                            @endif
                                        </td>
                                    </tr>
                                @elseif($payment_request['payment_method_id']==3)
                                    <tr>
                                        <th width="10px" style="white-space: nowrap">
                                            {{__('ID Card')}} :
                                        </th>
                                        <td class="align">
                                            @if(isset($payment_request['merchant_payment_method']))
                                                <img src="{{url('uploads/cards/'.$payment_request['merchant_payment_method']['id_card'])}}" alt="" width="100%">
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button onclick="print()" class="btn btn-warning no-print">
                  <i class="fa fa-print"></i> {{__('Print')}}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection