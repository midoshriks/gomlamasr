<!DOCTYPE html>
<html>
  <head>
    @include('merchant.partials.head')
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

    <div class="wrapper">
      @include('merchant.partials.header')
      <!-- Left side column. contains the logo and sidebar -->
      @include('merchant.partials.sidebar')

      <!-- Right side column. Contains the navbar and content of the page -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          @yield('breadcrump')
        </section>

        <!-- Main content -->
        <section class="content">
          @include('merchant.partials.error')
           @yield('content')
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
      @include('merchant.partials.footer')
    </div><!-- ./wrapper -->


    <link rel="stylesheet" type="text/css"  href="https://cdn.datatables.net/1.10.15/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" type="text/css"  href="https://cdn.datatables.net/buttons/1.4.0/css/buttons.dataTables.min.css" />



    @include('merchant.partials.scripts')
    @yield('scripts')

  </body>
</html>
