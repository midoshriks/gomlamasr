<meta charset="UTF-8">
<title>{{__('Dashboard')}} | @yield('title')</title>
<meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
<meta name="twitter:card" content="summary">
<meta property="og:title" content="جمله مصر">
<meta property="og:description" content="جمله مصر">
<meta property="og:image" content="{{asset('imgs/logo.png')}}">
<meta property="og:url" content="https://gomlamasr.com/">

<link rel="icon" type="image/png" href="{{url('imgs/logo.png')}}" />
<link rel="shortcut icon" href="img/favicon.ico" type="{{url('imgs/logo.png')}}">
<link rel="apple-touch-icon" type="image/x-icon" href="{{url('imgs/logo.png')}}">
<link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="{{url('imgs/logo.png')}}">
<link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="{{url('imgs/logo.png')}}">
<link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="{{url('imgs/logo.png')}}">


<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@if(app()->getLocale()=='ar')
<!-- Bootstrap 3.3.6 -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/bootstrap/css/bootstrap.min.css')}}">
<!-- Theme style -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/dist/css/AdminLTE.min.css')}}">
<!-- AdminLTE Skins. Choose a skin from the css/skins
          folder instead of downloading all of them to reduce the load. -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/dist/css/skins/_all-skins.min.css')}}">
<!-- iCheck -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/plugins/iCheck/flat/blue.css')}}">
<!-- Morris chart -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/plugins/morris/morris.css')}}">
<!-- jvectormap -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/plugins/jvectormap/jquery-jvectormap-1.2.2.css')}}">
<!-- Date Picker -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/plugins/datepicker/datepicker3.css')}}">
<!-- Daterange picker -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/plugins/daterangepicker/daterangepicker-bs3.css')}}">
<!-- bootstrap wysihtml5 - text editor -->
<link rel="stylesheet" href="{{asset('assets/admin-rtl/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css')}}">

<link href="https://fonts.googleapis.com/css?family=Changa&display=swap" rel="stylesheet">

@else
<!-- Bootstrap 3.3.2 -->
<link href="{{URL::asset('assets/admin/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
<!-- Theme style -->
<link href="{{URL::asset('assets/admin/dist/css/AdminLTE.min.css')}}" rel="stylesheet" type="text/css" />
<!-- AdminLTE Skins. Choose a skin from the css/skins
               folder instead of downloading all of them to reduce the load. -->
<link href="{{URL::asset('assets/admin/dist/css/skins/_all-skins.min.css')}}" rel="stylesheet" type="text/css" />
<!-- iCheck -->
<link href="{{URL::asset('assets/admin/plugins/iCheck/flat/blue.css')}}" rel="stylesheet" type="text/css" />
<!-- Morris chart -->
<link href="{{URL::asset('assets/admin/plugins/morris/morris.css')}}" rel="stylesheet" type="text/css" />
<!-- jvectormap -->
<link href="{{URL::asset('assets/admin/plugins/jvectormap/jquery-jvectormap-1.2.2.css')}}" rel="stylesheet" type="text/css" />
<!-- Date Picker -->
<link href="{{URL::asset('assets/admin/plugins/datepicker/datepicker3.css')}}" rel="stylesheet" type="text/css" />
<!-- Daterange picker -->
<link href="{{URL::asset('assets/admin/plugins/daterangepicker/daterangepicker-bs3.css')}}" rel="stylesheet" type="text/css" />
@endif
<link href="https://cdn.jsdelivr.net/bootstrap.tagsinput/0.8.0/bootstrap-tagsinput.css" rel="stylesheet" />
<!-- FontAwesome 4.3.0 -->
<link href="{{URL::asset('assets/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css" />
<!-- toastr css -->
<link rel="stylesheet" href="{{ URL::asset('assets/css/toastr.min.css')}}">
<link rel="stylesheet" href="{{ URL::asset('assets/css/select2.css')}}">
@yield('css')