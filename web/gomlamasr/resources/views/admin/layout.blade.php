<!DOCTYPE html>
<html>
  <head>
    @include('admin.partials.head')
    <style>
      div.dt-buttons{
        float:unset!important;
        text-align:center;
      }
      aside{
        height: 100%;
        overflow: auto;
      }
     
    </style>
  </head>
  <div class="preloader">
  </div>
  <div class="loader"></div>

  <body class="hold-transition skin-blue sidebar-mini">
    {{-- @dd(url('mo2men'), URL::asset('s'), asset('s')) --}}

    <div class="wrapper">
      @include('admin.partials.header')
      <!-- Left side column. contains the logo and sidebar -->
      @include('admin.partials.sidebar')

      <!-- Right side column. Contains the navbar and content of the page -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          @yield('breadcrump')
        </section>

        <!-- Main content -->
        <section class="content">
          @include('admin.partials.error')
           @yield('content')
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      @include('admin.partials.footer')
    </div><!-- ./wrapper -->

    
    <link rel="stylesheet" type="text/css"  href="https://cdn.datatables.net/1.10.15/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" type="text/css"  href="https://cdn.datatables.net/buttons/1.4.0/css/buttons.dataTables.min.css" />
    

    
    @include('admin.partials.scripts')
    @yield('scripts')    

  </body>
</html>