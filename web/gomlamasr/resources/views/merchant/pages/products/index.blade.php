@extends('merchant.layout')
@section('title', __('Products'))
@section('css')
    <!-- DATA TABLES -->
    <link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet"
        type="text/css" />
    <link rel="stylesheet" href="{{ URL::asset('assets/admin/plugins/dropzone/dropzone.css') }}">
@endsection
@section('breadcrump')
    <h1>
        {{ __('Products') }}
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li class="active">{{ __('Products') }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">{{ __('Products table') }}</h3>
                    <a href="{{ url('merchant/products/select') }}" class="btn btn-primary"
                        style="float:@if (app()->getLocale() == 'ar') left @else right @endif">
                        {{ __('Create') }}
                    </a>
                </div><!-- /.box-header -->
                <div class="box-body" style="overflow-x:auto">
                    <div class="row">
                        <div class="col-lg-4">
                            <label for="">{{ __('Status') }}</label>
                            <select name="" id="status" class="form-control">
                                <option value="">{{ __('All') }}</option>
                                <option value="{{ __('Active') }}">{{ __('Active') }}</option>
                                <option value="{{ __('Unactive') }}">{{ __('Unactive') }}</option>
                            </select>
                        </div>
                    </div>
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Serial Number') }}</th>
                                <th>{{ __('Storehouse') }}</th>
                                <th>{{ __('Total Stock') }}</th>
                                <th>{{ __('Stock') }}</th>
                                <th>{{ __('Selling times') }}</th>
                                <th>{{ __('Hold times') }}</th>
                                <th>{{ __('Pending times') }}</th>
                                <th>{{ __('Canceled times') }}</th>
                                <th>{{ __('Price') }}</th>
                                <th>{{ __('Offer') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th width="150px">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inventories as $inventory)
                                <tr>
                                    <td>{{ $inventory->id }}</td>
                                    <td>{{ $inventory->product->name_ar }}</td>
                                    <td>{{ $inventory->serial_number }}</td>
                                    {{-- mido@20250528 --}}
                                    {{-- <td>{{$inventory->type_inventory}}</td> --}}
                                    {{-- @20250517 --}}
                                    {{-- <td>{{$inventory->product->type}}</td> --}}
                                    <td>{{ __($inventory->storehouse) }}</td>
                                    <td>{{ $inventory->total_stock() }}</td>
                                    <td>{{ $inventory->stock }}</td>
                                    <td>{{ $inventory->selling_times() }}</td>
                                    <td>{{ $inventory->hold_times() }}</td>
                                    <td>{{ $inventory->pending_times() }}</td>
                                    <td>{{ $inventory->canceled_times() }}</td>
                                    {{-- @20250517 --}}
                                    {{-- <td>{{$inventory->product->provider}}</td> --}}
                                    <td>{{ formated_price($inventory->price) }}</td>
                                    <td>{{ formated_price($inventory->offer) }}</td>
                                    <td>
                                        @if ($inventory['active'])
                                            <span class="text-success">{{ __('Active') }}</span>
                                        @else
                                            <span class="text-danger">{{ __('Unactive') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="btn btn-primary btn-sm"
                                            href="{{ route('merchant.products.edit', $inventory->id) }}"><i
                                                class="fa fa-eye"></i></a>
                                        <a class="btn btn-primary btn-sm" data-toggle="modal"
                                            data-target="#product_change_request_modal"
                                            onclick="product_change_request({{ $inventory->id }},{{ auth()->guard('merchant')->user()->id }})"><i
                                                class="fa fa-edit"></i></a>
                                        {{-- @20250430 --}}
                                        <a class="btn btn-danger btn-sm" href="#"
                                            onclick="event.preventDefault(); if(confirm('Are you sure?')){document.getElementById('delete-{{ $inventory->product->id }}').submit();}"><i
                                                class="fa fa-trash"></i></a>
                                        <form method="POST"
                                            action="{{ route('merchant.products.destroy', $inventory->id) }}"
                                            id="delete-{{ $inventory->product->id }}">
                                            @csrf
                                            @method('delete')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div><!-- /.col -->
    </div><!-- /.row -->
    @include('merchant.pages.products.product_change_request_modal')
@endsection

@section('scripts')
    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>
    @include('merchant.pages.products.product_index_js')
@endsection
