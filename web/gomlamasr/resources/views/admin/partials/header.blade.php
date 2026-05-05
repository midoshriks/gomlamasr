<header class="main-header">
    <!-- Logo -->
    <a href="{{ url('/') }}" class="logo"><b>{{ __('Admin Dashboard') }}</b></a>
    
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
                    <a href="{{url('admin/changeLocale/ar')}}" class="header"><img src="{{url('imgs/arabic.png')}}"><span style="padding:10px">{{__('Arabic')}}</span></a>
                  </li>
                  <li>
                    <a href="{{url('admin/changeLocale/en')}}" class="header"><img src="{{url('imgs/english.png')}}"><span style="padding:10px">{{__('English')}}</span></a>                 
                  </li>
                </ul>
              </li>
          <!-- Messages: style can be found in dropdown.less-->
          {{-- <li class="dropdown messages-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-envelope-o"></i>
              @if(count($message_notifications))<span class="label label-success">{{count($message_notifications)}}</span>@endif
            </a>
            <ul class="dropdown-menu">
              <li class="header">{{__('You have')}} {{count($message_notifications)}} {{__('unread messages')}}</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  @foreach($message_notifications as $notification)
                  <li><!-- start message -->
                    <a href="{{route('messages',$notification->id)}}">
                      <h4>
                        {{$notification->name}}
                        <small><i class="fa fa-clock-o"></i> {{$notification->diffforHumans()}}/small>
                      </h4>
                    </a>
                  </li><!-- end message -->
                  @endforeach
                </ul>
              </li>
              <li class="footer"><a href="{{route('messages.index')}}">{{__('See All Messages')}}</a></li>
            </ul>
          </li> --}}

          @can('view_order')
          <!-- Notifications: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-bell-o"></i>
              @if(count($pending_order_notifications))
              <span class="label label-warning">{{count($pending_order_notifications)}}</span>
              @endif
            </a>
            <ul class="dropdown-menu">
              <li class="header">{{__('You have')}} {{count($pending_order_notifications)}} {{__('pending orders')}}</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  @foreach($pending_order_notifications as $order)
                  <li>
                    <a href="{{route('orders.show',$order->id)}}">
                      <i class="fa fa-users text-aqua"></i> {{$order['user']['name']}}
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li>
              <li class="footer"><a href="{{route('orders.index')}}">{{__('View all')}}</a></li>
            </ul>
          </li>
          @endcan

          @can('view_product_change_request')
          <!-- Notifications: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-edit"></i>
              @if(count($product_change_request_notifications))
              <span class="label label-warning">{{count($product_change_request_notifications)}}</span>
              @endif
            </a>
            <ul class="dropdown-menu">
              <li class="header">{{__('You have')}} {{count($product_change_request_notifications)}} {{__('Product change request')}}</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  @foreach($product_change_request_notifications as $product_change_request)
                  <li>
                    <a href="{{route('product_change_request.show',$product_change_request->id)}}">
                      <i class="fa fa-users text-aqua"></i> {{$product_change_request['merchant']['name']}}
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li>
              <li class="footer"><a href="{{route('orders.index')}}">{{__('View all')}}</a></li>
            </ul>
          </li>
          @endcan


          @can('view_support')
          <!-- Notifications: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-life-ring"></i>
              @if(count($support_notifications))
              <span class="label label-warning">{{count($support_notifications)}}</span>
              @endif
            </a>
            <ul class="dropdown-menu">
              <li class="header">{{__('You have')}} {{count($support_notifications)}} {{__('Support requests')}}</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  @foreach($support_notifications as $support)
                  <li>
                    <a href="{{route('support.show',$support->id)}}">
                      <i class="fa fa-users text-aqua"></i> {{$support['user']['name']}}
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li>
              <li class="footer"><a href="{{route('orders.index')}}">{{__('View all')}}</a></li>
            </ul>
          </li>
          @endcan
          
          
          @can('view_payment')
          <!-- Notifications: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-usd"></i>
              @if(count($payment_request_notifications))
              <span class="label label-warning">{{count($payment_request_notifications)}}</span>
              @endif
            </a>
            <ul class="dropdown-menu"> 
              <li class="header">{{__('You have')}} {{count($payment_request_notifications)}} {{__('Payment requests')}}</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  @foreach($payment_request_notifications as $payment_request_notification)
                  <li>
                    <a href="{{route('payments.index')}}">
                    <i class="fa fa-users text-aqua"></i> {{optional($payment_request_notification['user'])->name}} {{optional($payment_request_notification['merchant'])->name}}
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li>
              <li class="footer"><a href="{{route('payments.index')}}">{{__('View all')}}</a></li>
            </ul>
          </li>
          @endcan
          
          @can('view_order_return')
          <!-- Notifications: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-undo"></i>
              @if(count($order_return_notifications))
              <span class="label label-warning">{{count($order_return_notifications)}}</span>
              @endif
            </a>
            <ul class="dropdown-menu">
              <li class="header">{{__('You have')}} {{count($order_return_notifications)}} {{__('Return waiting requests')}}</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  @foreach($order_return_notifications as $order_return_notification)
                  <li>
                    <a href="{{route('order_returns.index')}}">
                      <i class="fa fa-users text-aqua"></i> {{$order_return_notification['user']['name']}}
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li>
              <li class="footer"><a href="{{route('order_returns.index')}}">{{__('View all')}}</a></li>
            </ul>
          </li>
          @endcan

          @can('view_product')
           <!-- Notifications: style can be found in dropdown.less -->
           <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-shopping-bag"></i>
              @if(count($running_out_products))
              <span class="label label-warning">{{count($running_out_products)}}</span>
              @endif
            </a>
            <ul class="dropdown-menu">
              <li class="header">{{__('You have')}} {{count($running_out_products)}} {{__('Running out products')}}</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  @foreach($running_out_products as $running_out_product)
                  <li>
                    <a href="{{route('products.edit',$running_out_product['id'])}}">
                      <i class="fa fa-users text-aqua"></i> {{$running_out_product['name']}}
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li>
              <li class="footer"><a href="{{route('products.index')}}">{{__('View all')}}</a></li>
            </ul>
          </li>
          @endcan
          
          @can('view_document')
          <!-- Notifications: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="fa fa-book"></i>
              @if(count($document_notifications))
              <span class="label label-warning">{{count($document_notifications)}}</span>
              @endif
            </a>
            <ul class="dropdown-menu">
              <li class="header">{{__('You have')}} {{count($document_notifications)}} {{__('Documents sent')}}</li>
              <li>
                <!-- inner menu: contains the actual data -->
                <ul class="menu">
                  @foreach($document_notifications as $document_notification)
                  <li>
                    <a href="{{route('documents.show',$document_notification['id'])}}">
                      <i class="fa fa-users text-aqua"></i> {{$document_notification['user']['name']}}
                    </a>
                  </li>
                  @endforeach
                </ul>
              </li>
              <li class="footer"><a href="{{route('documents.index')}}">{{__('View all')}}</a></li>
            </ul>
          </li>
          @endcan

          
          
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown tasks-menu">
            <a style="cursor:pointer;" onclick="document.getElementById('logoutForm').submit()">
                <i class="fa fa-sign-out" style="color:red"></i>  {{ __('Logout') }}
            </a>
              {{-- <button type="button" onclick="document.getElementById('logoutForm').submit()" class="btn btn-danger">
                  <i class="fa fa-sign-out"></i>  {{ __('Logout') }}
              </button> --}}
            <form method="POST" action="{{url('admin/logout')}}" id="logoutForm">
                @csrf
            </form>
          </li>
        </ul>
      </div>
    </nav>
  </header>