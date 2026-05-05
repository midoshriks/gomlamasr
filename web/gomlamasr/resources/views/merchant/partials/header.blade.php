<header class="main-header">
    <!-- Logo -->
    <a href="{{ url('/') }}" class="logo"><b>{{ __('Merchant Dashboard') }}</b></a>

    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top" role="navigation">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-globe"></i>
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a href="{{url('merchant/changeLocale/ar')}}" class="header"><img src="{{url('imgs/arabic.png')}}"><span style="padding:10px">{{__('Arabic')}}</span></a>
                  </li>
                  <li>
                    <a href="{{url('merchant/changeLocale/en')}}" class="header"><img src="{{url('imgs/english.png')}}"><span style="padding:10px">{{__('English')}}</span></a>
                  </li>
                </ul>
              </li>
          <!-- Messages: style can be found in dropdown.less-->










          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown tasks-menu">
            <a style="cursor:pointer;" onclick="document.getElementById('logoutForm').submit()">
                <i class="fa fa-sign-out" style="color:red"></i>  {{ __('Logout') }}
            </a>
              {{-- <button type="button" onclick="document.getElementById('logoutForm').submit()" class="btn btn-danger">
                  <i class="fa fa-sign-out"></i>  {{ __('Logout') }}
              </button> --}}
            <form method="POST" action="{{ (session()->get('secretUrl')) ? route('secretLogout') : url('merchant/logout') }}" id="logoutForm">
                @csrf
            </form>
          </li>
        </ul>
      </div>
    </nav>
  </header>
