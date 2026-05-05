@extends('front.pages.account.index')
@section('account_title')
    {{ __('Payments Details') }}
@endsection
@section('css')
    <link href="{{ url('assets/front/css/about.css') }}" rel="stylesheet">
@endsection

@section('account_content')
    <main>

        <div class="row justify-content-center" style="margin-top:10px;">
          <div class="col-lg-12 text-center">
             <h4 class="pb-3 title_heading">{{__('Payments Details')}}</h4>
          </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-striped text-center" id="payments_table">
                     <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Operation') }}</th>
                            <th>{{ __('Reason') }}</th>
                            <th>{{ __('Created_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i=1; @endphp
                        @foreach ($adjustBalances as $adjust_balance)
                            <tr>
                                <td>{{ $i }}</td>

                                <td>{{ $adjust_balance->amount }}</td>
                                <td>{{ $adjust_balance->operation }}</td>
                                <td>{{ $adjust_balance->reason }}</td>
                                <td>{{ $adjust_balance->created_at }}</td>
                            </tr>
                            @php $i++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

@endsection
