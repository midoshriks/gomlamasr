@extends('merchant.layout')
@section('title', __('Create product'))
@section('css')
    <style>
        .tab-pane {
            border-top: none;
        }

        .nav-tabs .active a {
            font-weight: 600;
            background-color: #3c8dbc !important;
            color: white !important;
        }

        .nav-tabs a {
            color: black
        }
    </style>
@endsection
@section('breadcrump')
    <h1>
        {{ __('Settings') }}
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ url('merchant/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li class="active"><i class="fa fa-gear"></i> {{ __('edit') }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="box box-primary">
                <div class="box-header">
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#info">{{ __('Info merchant') }}</a></li>
                        <li><a data-toggle="tab" href="#storehouses">{{ __('Storehouses') }}</a></li>
                    </ul>
                </div>
                <div class="box-body">
                    <!-- form start -->
                    <form action="{{ url('merchant/settings/update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="tab-content">
                            <div class="box box-primary tab-pane fade in active" id="info">
                                <div class="box-body">
                                    <div class="form-group">
                                        <div class="row text-center">
                                            <div class="col-sm-2">
                                                <label>{{ __('Photo') }}</label><br>
                                            </div>
                                            <div class="col-sm-6">
                                                <img class="img-responsive m-2"
                                                    src="{{ merchant_photo(Auth::guard('merchant')->user()->photo) }}"
                                                    alt="" width="100" height="100">
                                                <input type="file" class="form-control" name="photo" accept="image/*">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label for="name">{{ __('Name') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" id="name" name="name"
                                                    value="{{ Auth::guard('merchant')->user()->name }}" required disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label for="shop_name">{{ __('Shop Name') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" id="shop_name" name="shop_name"
                                                    value="{{ Auth::guard('merchant')->user()->shop_name }}" required
                                                    disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label for="email">{{ __('Email') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" id="email" name="email"
                                                    value="{{ Auth::guard('merchant')->user()->email }}" required disabled
                                                    style="direction:rtl">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label for="phone">{{ __('Phone') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="phone" class="form-control" id="phone" name="phone"
                                                    value="{{ Auth::guard('merchant')->user()->phone }}" required disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label for="phone">{{ __('State') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <select class="form-control" name="state_id" id="state" required
                                                    disabled>
                                                    @foreach ($states as $state)
                                                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label for="phone">{{ __('City') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <select class="form-control" name="city_id" id="city" required
                                                    disabled></select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label for="area">{{ __('Area') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <select class="form-control" name="area_id" id="area"
                                                    required disabled></select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label for="address">{{ __('Address') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" id="address" name="address"
                                                    value="{{ Auth::guard('merchant')->user()->address }}" required>
                                            </div>
                                        </div>
                                    </div>

                                </div><!-- /.box-body -->
                            </div><!-- /.box -->

                            <div class="box box-primary tab-pane fade in" id="storehouses">
                                <div class="box-body">
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <label
                                                    for="private_warhouses_address">{{ __('Private store address') }}</label>
                                            </div>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" id="private_warhouses_address"
                                                    name="private_warhouses_address"
                                                    value="{{ Auth::guard('merchant')->user()->private_warhouses_address }}"
                                                    required>
                                            </div>
                                        </div>
                                    </div>

                                </div><!-- /.box-body -->
                            </div><!-- /.box -->


                        </div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">{{ __('save') }}</button>
                </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>
    <script>
        $('#city').select2({
            width: '100%'
        });
        $('#area').select2({
            width: '100%'
        });

        $('#state').change(function() {
            state_id = $(this).val();
            $.ajax({
                url: "{{ url('get_cities') }}" + '/' + state_id,
                success: function(data) {
                    var html = "";
                    html += `<option selected disabled>{{ __('Select city') }}</option>`;
                    for (i = 0; i < data.length; i++) {
                        html += `<option value="` + data[i].id + `">` + data[i].name + `</option>`;
                    }
                    $('#city').html(html);
                    $('#area').html(`<option selected disabled>{{ __('Select area') }}</option>`);
                    $('#city').val('{{ Auth::guard('merchant')->user()->city_id }}').trigger('change');
                }
            });
        });

        $('#city').change(function() {
            city_id = $(this).val();
            $.ajax({
                url: "{{ url('get_areas') }}" + '/' + city_id,
                success: function(data) {
                    var html = "";
                    html += `<option selected disabled>{{ __('Select area') }}</option>`;
                    for (i = 0; i < data.length; i++) {
                        html += `<option value="` + data[i].id + `">` + data[i].name + `</option>`;
                    }
                    $('#area').html(html);
                    $('#area').val('{{ Auth::guard('merchant')->user()->area_id }}');
                }
            });
        });

        $('#state').select2({
            width: "100%"
        });
        $('#state').val('{{ Auth::guard('merchant')->user()->state_id }}').trigger('change');

       
    </script>

@endsection
