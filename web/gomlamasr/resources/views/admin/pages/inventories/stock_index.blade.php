@extends('admin.layout')
@section('title', 'تعديل المخزون')
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('assets/admin/plugins/dropzone/dropzone.css') }}">
@endsection
@section('breadcrump')
    <h1>
        المخزون
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/Dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li><a href="{{ url('admin/Products') }}"><i class="fa fa-shopping-bag"></i> {{ __('Products') }}</a></li>
        <li class="active">{{ 'تعديل المخزون' }}</li>
    </ol>
@endsection

@section('content')
    @include('admin.pages.inventories.stock')
@endsection

