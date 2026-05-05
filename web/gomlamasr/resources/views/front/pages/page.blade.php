@extends('front.layout')
@section('title')
    {{$page->name}}
@endsection
@section('content')
<main>
<div class="container margin_60_35 add_bottom_30">
        <div class="main_title">
            <h2>{{$page->name}}</h2>
        </div>
    {!! $page->body !!}
</div>
</main>
@endsection