@extends('front.layout')
@section('title')
{{__('Forget password')}}
@endsection
@section('content')
<main class="bg_gray">
<div class="container margin_30">
		<div class="page_header">
			<div class="breadcrumbs">
				<ul>
					<li><a href="{{url('/')}}">{{__('Home')}}</a></li>
					<li>{{__('Forget password')}}</li>
				</ul>
		</div>
	</div>
	<!-- /page_header -->
			<div class="row justify-content-center">
			<div class="col-md-6 col-offset-3">
				<div class="box_account">
					<div class="form_container">
                        @if(session()->has('failed'))
                        <div class="alert alert-danger">
                                <b style="padding:40px">
                                    {{session()->get('failed')}}
                                </b>
                        </div>
                        @endif
                        @if(session()->has('success'))
                        <div class="alert alert-success">
                                <b style="padding:40px">
                                    {{session()->get('success')}}
                                </b>
                        </div>
                        @endif
                        <br>
						<h4 class="text-center">{{__('Forget password')}}</h4>
						
                        <form method="POST" action="{{route('forgetPasswordSubmit')}}" id="forget_password">
                            @csrf
                            <div class="form-group">
                                <input type="email" class="form-control" name="email" id="email" placeholder="{{__('Your Email')}}">
                            </div>                            
                            <div class="text-center"><input type="submit" value="{{__('Send')}}" class="btn_1 full-width"></div>
                        </form>
					</div>
					<!-- /form_container -->
				</div>

			</div>
		</div>
		<!-- /row -->
        </div>
</main>
@endsection

@section('scripts')
  @include('front.pages.auth.auth_script')
@endsection