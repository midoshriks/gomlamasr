<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ __('Login to Dashboard') }}</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/vendor/bootstrap/css/bootstrap.min.css')}}">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/fonts/font-awesome-4.7.0/css/font-awesome.min.css')}}">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/vendor/animate/animate.css')}}">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/vendor/css-hamburgers/hamburgers.min.css')}}">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/vendor/animsition/css/animsition.min.css')}}">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/vendor/select2/select2.min.css')}}">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/vendor/daterangepicker/daterangepicker.css')}}">
<!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/css/util.css')}}">
	<link rel="stylesheet" type="text/css" href="{{URL::asset('assets/admin/login/css/main.css')}}">
<!--===============================================================================================-->
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
            <form class="login100-form validate-form p-l-55 p-r-55 p-t-178" method="POST" action="{{url('merchant/login')}}">
                    @csrf
					<span class="login100-form-title">
						{{ __('Login to Dashboard') }}
                    </span>
                    
                    @if(Session::has('failed'))
                      <div class="alert alert-danger">
                          <p>{{Session::get('failed')}}</p>
                      </div>
                    @endif

					<div class="wrap-input100 validate-input m-b-16" data-validate="Please enter email">
                        <input class="input100" type="text" name="email" placeholder="{{__('Email')}}">
						<span class="focus-input100"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate = "Please enter password">
						<input class="input100" type="password" name="password" placeholder="{{__('password')}}">
						<span class="focus-input100"></span>
					</div>

					<br>
					<div class="container-login100-form-btn">
						<button class="login100-form-btn">
                          {{ __('login') }}
						</button>
                    </div>
                    <br>
				</form>
			</div>
		</div>
	</div>
	
</body>
</html>