@extends('front.pages.account.index')
@section('account_title')
   {{__('Notes')}}
@endsection
@section('account_css')

@endsection
@section('account_content')
<main>
<div class="content">
    <h4 class="pb-3 title_heading">{{__('Notes')}}</h4> 
    {!! $notes->body !!}
</div>
</main>
@endsection
@section('account_scripts')
<script>
  $(document).ready(function(){
      $('#notes').addClass('active');
     
  });

</script>
@endsection