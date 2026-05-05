@extends('front.layout')
@section('title')
    {{ __('Merchant Register') }}
@endsection

{{--  @20250421 --}}
@section('scripts')
    <!-- Load reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection
{{--  @20250421 --}}

@section('content')
    <main class="bg_gray">
        <div class="container margin_30">
            <div class="page_header">
                <div class="breadcrumbs">
                    <ul>
                        <li><a href="{{ url('/') }}">{{ __('Home') }}</a></li>
                        <li>{{ __('Merchant Register') }}</li>
                    </ul>
                </div>
            </div>
            <!-- /page_header -->
            <div class="row justify-content-center">

                <div class="col-xl-6 col-lg-6 col-md-8">
                    <div class="box_account">
                        <div class="form_container">
                            <h4 class="text-center">{{ __('Merchant Sign Up') }}</h4>
                            <!-- <div class="row">
           <div class="col-lg-12">
            <div class="col-lg-12">
             <button  class="loginBtn text-center loginBtn--facebook login_facebook">
             {{ __('Login with facebook') }}
             </button>
            </div>
            <div class="col-lg-12 text-center">
             <strong>{{ __('OR') }}</strong>
            </div>
            <div class="col-lg-12">
             <button class="loginBtn text-center loginBtn--google login_google">
             {{ __('Login with google') }}
             </button>
            </div>
           </div>
          </div> -->
                            <form action="{{ url('merchant-register') }}" method="POST" id="register_form"
                                autocomplete="off">
                                @csrf
                                <div class="form-group">
                                    <input type="text" class="form-control" name="name" id="new_name"
                                        placeholder="{{ __('Name') }}" required>
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="shop_name" id="shop_name"
                                        placeholder="{{ __('Shop Name') }}" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" name="email" id="new_email" required
                                        placeholder="{{ __('Email') }}">
                                    <span class="error" id="email_exist"></span>
                                    <input type="hidden" id="check_email_exist">
                                </div>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="phone" id="new_phone"
                                        placeholder="{{ __('Phone') }}" inputmode="numeric"
                                            oninput="convertToEnglishNumbers(this)" required>
                                    <span class="error" id="phone_exist"></span>
                                    <input type="hidden" id="check_phone_exist">
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control" name="password" id="new_password"
                                        autocomplete="off" placeholder="{{ __('Password') }}" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control" name="password_confirmation"
                                        id="new_password_confirmation" autocomplete="off"
                                        placeholder="{{ __('Password Confirmation') }}" required>
                                </div>
                                <div class="form-group">
                                    {{-- @20350704 --}}
                                    <label class="container_check"> <a href="{{ url('page/terms-conditions') }}"
                                            target="_blank">{{ __('Accept terms and conditions') }}</a>
                                        {{-- @20350704 --}}
                                        {{-- <label class="container_check"> <a href="{{url('page/terms_conditions')}}" target="_blank">{{__('Accept terms and conditions')}}</a> --}}
                                        <input type="checkbox" name="accept_terms" required>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>

                                {{--  @20250421 --}}
                                <br>
                                <!-- reCAPTCHA widget -->
                                {{-- @dd(config('services.recaptcha.key'),'6LescR0rAAAAALHQoXD3ZBxOkKtL3Ajc_HiJZUT1',) --}}
                                <div class="form-group" style="justify-self: anchor-center;">
                                    <div class="g-recaptcha" data-sitekey="6LdWbCArAAAAAIH3BGhOz4OPPdKyiSnGtDO9c9aG"></div>
                                    @error('g-recaptcha-response')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <div>
                                        {{--  @20250421 --}}

                                        <br>
                                        <div class="form-group">
                                            <div class="text-center">
                                                <input type="submit" value="{{ __('Sign Up') }}" class="btn_1 full-width">
                                            </div>
                                        </div>
                            </form>
                            <div class="row" style="padding:20px;">
                                <a href="{{ url('merchant/login') }}" style="margin:auto">
                                    <h6>{{ __('Have account already ? sign in') }}</h6>
                                </a>
                            </div>
                        </div>
                        <!-- /form_container -->
                    </div>
                    <!-- /box_account -->
                </div>
            </div>
            <!-- /row -->
        </div>
    </main>
@endsection

@section('scripts')
    @include('front.pages.auth.auth_merchant_script')
@endsection
