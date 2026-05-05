@extends('front.layout')
@section('title')
   {{__('page not found')}}
@endsection
@section('content')
<main>
<div id="error_page">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-7 col-lg-9">
                    <img src="{{url('assets/front/img/404.svg')}}" alt="" class="img-fluid" width="400" height="212">
                    <br>
                    <br>
                    <a class="btn btn_1" href="{{url('/')}}">{{__('Home')}} <i class="ti-arrow-right"></i></a>
                </div>
            </div>
            <!-- /row -->
        </div>
        <!-- /container -->
    </div>
    <br>
</main>

@endsection