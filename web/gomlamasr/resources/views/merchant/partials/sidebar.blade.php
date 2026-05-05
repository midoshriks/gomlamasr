<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar @if(app()->getLocale()=='ar') direction @endif">      
        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{url('assets/admin/dist/img/user2-160x160.jpg')}}" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p>{{Auth::guard('merchant')->user()['username']}}</p>
                <a href="#"><i class="fa fa-circle text-success"></i> {{__('Online')}}</a>
            </div>
        </div>
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        <li class="header">{{ __('Dashboard navigation') }}</li>
        <li class="treeview">
         <a href="{{url('/merchant/dashboard')}}">
            <i class="fa fa-dashboard"></i> <span>{{ __('Dashboard') }}</span>
          </a>
        </li>
        <li class="treeview">
            <a href="{{route('merchant.products.index')}}">
                <i class="fa fa-shopping-bag"></i> <span>{{ __('Products') }}</span>
            </a>
        </li>
        <li class="treeview">
            <a href="{{route('merchant.orders.index')}}">
                <i class="fa fa-shopping-cart"></i> <span>{{ __('Orders') }}</span>
            </a>
        </li>
        <li class="treeview">
            <a href="{{route('merchant.payments.index')}}">
                <i class="fa fa-credit-card"></i> <span>{{ __('Payment') }}</span>
            </a>
        </li>

        <li class="treeview">
            <a href="{{url('merchant/settings/edit')}}">
                <i class="fa fa-gear"></i> <span>{{ __('Settings') }}</span>
            </a>
        </li>

        <li class="treeview">
            <a href="{{url('merchant/settings/change_password')}}">
                <i class="fa fa-key"></i>  <span>{{__('Change password')}} </span>                                                  
            </a>
        </li>
        
        <!-- @can('view_category')
        <li class="treeview">
            <a href="{{route('categories.index')}}">
                <i class="fa fa-list"></i> <span>{{ __('Categories') }}</span>
            </a>
        </li>
        @endcan
        @can('view_brand')
        <li class="treeview">
            <a href="{{route('brands.index')}}">
                <i class="	fa fa-apple"></i> <span>{{ __('Brands') }}</span>
            </a>
        </li>
        @endcan 
        @can('view_product')
        <li class="treeview">
            <a href="{{route('products.index')}}">
                <i class="fa fa-shopping-bag"></i> <span>{{ __('Products') }}</span>
            </a>
        </li>
        @endcan
        @can('view_user')
        <li class="treeview">
            <a href="{{route('users.index')}}">
                <i class="fa fa-user"></i> <span>{{ __('Users') }}</span>
            </a>
        </li>
        @endcan
        @can('view_order')
        <li class="treeview">
            <a href="{{route('orders.index')}}">
                <i class="fa fa-shopping-cart"></i> <span>{{ __('Orders') }}</span>
            </a>
        </li>
        @endcan 
        @can('view_order_return')
        <li class="treeview">
            <a href="{{route('order_returns.index')}}">
                <i class="fa fa-undo"></i> <span>{{ __('Order returns') }}</span>
            </a>
        </li>
        @endcan 
        @can('view_state')
        <li class="treeview">
            <a href="{{route('states.index')}}">
                <i class="fa fa-truck"></i> <span>{{ __('Shipping') }}</span>
            </a>
        </li>
        @endcan
        @can('view_payment')
        <li class="treeview">
                <a href="{{route('payments.index')}}">
                    <i class="fa fa-credit-card"></i> <span>{{ __('Payment') }}</span>
                </a>
        </li>
        @endcan 
        @can('view_page')
        <li class="treeview">
                <a href="{{route('pages.index')}}">
                    <i class="fa fa-television"></i> <span>{{ __('Pages') }}</span>
                </a>
        </li>
        @endcan 
        {{-- <li class="treeview">
                <a href="{{route('messages.index')}}">
                    <i class="fa fa-envelope"></i> <span>{{ __('Messages') }}</span>
                </a>
        </li> --}}
        @can('view_support')
        <li>
            <a href="{{route('support.index')}}">
                <i class="fa fa-life-ring" aria-hidden="true"></i>
                <span>{{ __('Support') }}</span>
            </a>
        </li>
        @endcan 
        @can('edit_setting')
        <li class="treeview">
            <a href="{{url('merchant/settings/edit')}}">
                <i class="fa fa-gear"></i> <span>{{ __('Settings') }}</span>
            </a>
        </li>
        @endcan 
        @can('view_document')
        <li class="treeview">
            <a href="{{route('documents.index')}}">
                <i class="fa fa-book"></i> <span>{{ __('Documents') }}</span>
            </a>
        </li>
        @endcan
        @can('view_translation')
        <li class="treeview">
            <a href="{{route('translations.index')}}">
                <i class="fa fa-book"></i> <span>{{ __('Translations') }}</span>
            </a>
        </li>
        @endcan
        @can('view_role')
        <li class="treeview">
            <a href="{{route('roles.index')}}">
                <i class="fa fa-tasks"></i> <span>{{ __('Roles') }}</span>
            </a>
        </li>
        @endcan 
        @can('view_merchant')
        <li class="treeview">
            <a href="{{route('merchants.index')}}">
                <i class="fa fa-user-secret"></i> <span>{{ __('Merchants') }}</span>
            </a>
        </li>
        @endcan -->

      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>