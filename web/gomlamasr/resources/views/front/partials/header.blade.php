<header class="version_2">
    <div class="layer"></div><!-- Mobile menu overlay mask -->
    <div class="main_header Sticky">
        <div class="container">
            <div class="row small-gutters">
                <div class="col-xl-3 col-lg-3 d-lg-flex align-items-center">
                    <div id="logo" style="margin:auto">
                        <a href="{{url('/')}}"><img src="{{url('imgs/logo.png')}}" alt=""></a>
                    </div>
                </div>
                <nav class="col-xl-9 col-lg-9">
                    <a class="open_close" href="javascript:void(0);">
                        <div class="hamburger hamburger--spin">
                            <div class="hamburger-box">
                                <div class="hamburger-inner"></div>
                            </div>
                        </div>
                    </a>
                    <!-- Mobile menu button -->
                    <div class="main-menu">
                        <div id="header_menu">
                            <a href="{{url('/')}}"><img src="{{url('imgs/logo.png')}}" alt="" width="100" height="35"></a>
                            <a href="#" class="open_close" id="close_in"><i class="ti-close"></i></a>
                        </div>
                        <ul>
                            <li>
                                <a href="{{url('/')}}" class="show-submenu">
                                    <i class="ti-home" aria-hidden="true"></i> {{__('Home')}}
                                </a>
                            </li>
                            @if(Auth::check())
                            <li>
                                <a href="{{route('account')}}" class="show-submenu">
                                    <i class="ti-user" aria-hidden="true"></i> {{__('My Account')}}
                                </a>
                            </li>
                            <li>
                                <a href="{{route('products')}}" class="show-submenu">
                                    <i class="ti-user" aria-hidden="true"></i> {{__('Our products')}}
                                </a>
                            </li>
                            <li>
                                <a href="{{route('wishlist')}}" class="show-submenu">
                                    <i class="ti-heart" aria-hidden="true"></i> {{__('Wishlist')}}
                                </a>
                            </li>
                            <li>
                                <a href="#" class="show-submenu" onclick="document.getElementById('logout_form').submit();">
                                    <i class="ti-lock"></i> {{__('Logout')}}
                                </a>
                            </li>
                            <form id="logout_form" method="POST" action="{{ (session()->get('secretUrl')) ? route('secretLogout') : route('logout')}}" style="display:none">
                                @csrf
                            </form>
                            @else
                            <li>
                                <a href="{{route('login')}}" class="show-submenu">
                                    <i class="fa fa-sign-in" aria-hidden="true"></i> {{__('Login')}}
                                </a>
                            </li>
                            <li>
                                <a href="{{route('register')}}" class="show-submenu">
                                    <i class="ti-user" aria-hidden="true"></i> {{__('Register')}}
                                </a>
                            </li>
                            <li>
                                <a href="{{route('merchant-register')}}" class="show-submenu">
                                    <i class="ti-user" aria-hidden="true"></i> {{__('Merchant Register')}}
                                </a>
                            </li>


                            @endif
                            <li>
                                @if(app()->getLocale()=='ar')
                                <a href="{{route('lang','en')}}" class="show-submenu">
                                    <i class="ti-world"></i> {{__('English')}}
                                </a>
                                @else
                                <a href="{{route('lang','ar')}}" class="show-submenu">
                                    <i class="ti-world"></i> {{__('Arabic')}}
                                </a>
                                @endif
                            </li>

                        </ul>
                    </div>
                    <!--/main-menu -->
                </nav>
            </div>
        </div>
    </div>
    </header>
