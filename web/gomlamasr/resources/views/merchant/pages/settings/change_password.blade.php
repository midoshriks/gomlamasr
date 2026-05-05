@extends('merchant.layout')

@section('title',__('change password'))

@section('breadcrump')
  <h1>
    {{ __('Settings') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active"><i class="fa fa-key"></i> {{__('change password')}}</li>
  </ol>
@endsection

@section('content')

<div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">{{ __('change password') }}</h3>
          
        </div><!-- /.box-header -->
        <div class="box-body" style="overflow-x:auto">

        
        @if(Session::has('failed'))
    <div class="alert alert-danger">
        {{Session::get('failed')}}
    </div>
    @endif
    <h4 class="pb-3 title_heading">{{__('Change account password')}}</h4> 
    <form action="{{url('merchant/settings/password_update')}}" method="POST" id="password_update">
    @csrf  
    <div class="form-group">
        <div class="row">
            <div class="col-lg-6">
                <label>{{__('Old password')}}</label>
                <input type="password" class="form-control" name="old_password" id="old_password" required>
            </div>
        </div>
    </div> 
    <div class="form-group">
        <div class="row">
            <div class="col-lg-6">
                <label>{{__('Password')}}</label>
                <input type="password" class="form-control" name="password" id="password" minlength="8" required>
            </div>
        </div>
    </div>
    <div class="form-group">
            <div class="row">
                <div class="col-lg-6">
                    <label>{{__('Password confirmation')}}</label>
                    <input type="password" class="form-control" name="password_confirmation"  minlength="8" id="password_confirmation" required>
                </div>
            </div>
        </div>
    <div class="form-group">
            <div class="row">
                <div class="col-lg-6">
                    <input type="submit" class="btn_1 form-control" value="{{__('Save')}}">
                </div>
            </div>
        </div>
    </form>



        </div><!-- /.box-body -->
      </div><!-- /.box -->
    </div><!-- /.col -->
  </div><!-- /.row -->







@endsection
@section('scripts')
<script>
 $(document).ready(function(){
        $('#change_password').addClass('active');
        $('#password_update').validate({
                rules:{
                    password:{
                        required:true,
                    },
                    password_confirmation:{
                        required:true,
                        equalTo:"#password"
                    }

            },
            messages:{
                password_confirmation:{
                    equalTo:"{{__('password does not match')}}"
                }
            }
        });
 })
</script>
@endsection