@extends('admin.layout')

@section('title', __('Edit user'))

@section('css')
    <link rel="stylesheet" href="{{ URL::asset('assets/admin/plugins/dropzone/dropzone.css') }}">

    <style>
        .user-update-box {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, #ffffff 0%, #f7faff 100%);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            transition: all 0.3s ease;
        }

        .user-update-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.12);
        }

        .user-update-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3c8dbc, #00c0ef, #00a65a);
        }

        .user-update-box .box-header {
            border-bottom: 1px solid #eef2f7;
            background: transparent;
            padding: 20px 25px 10px;
        }

        .user-update-box .box-header h4 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
            letter-spacing: 0.3px;
        }

        .user-update-box .box-header .h6 {
            margin-top: 8px;
            margin-bottom: 0;
            color: #7f8c8d;
            font-size: 13px;
            line-height: 1.7;
        }

        .user-update-box .box-body {
            padding: 22px;
        }

        .user-update-box .box_general.summary {
            border: none;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 6px 18px rgba(60, 141, 188, 0.08);
            padding: 14px 16px;
            margin-bottom: 18px;
            transition: all 0.25s ease;
        }

        .user-update-box .box_general.summary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(60, 141, 188, 0.14);
        }

        .user-update-box .step h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #34495e;
            align-items: center;
            gap: 8px;
        }

        .user-update-box .step input[type="checkbox"] {
            transform: scale(1.15);
            accent-color: #3c8dbc;
            cursor: pointer;
        }

        .user-update-box .step label,
        .user-update-box .subcategories label {
            cursor: pointer;
            margin-bottom: 0;
        }

        .user-update-box .subcategories {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px dashed #dfe6ee;
        }

        .user-update-box .subcategories li {
            padding: 8px 10px;
            margin-bottom: 8px;
            border-radius: 10px;
            background: #f8fbff;
            transition: all 0.2s ease;
        }

        .user-update-box .subcategories li:hover {
            background: #eef7ff;
            padding-left: 14px;
        }

        .user-update-box .subcategories input[type="checkbox"] {
            margin-right: 8px;
            transform: scale(1.05);
            accent-color: #00a65a;
            cursor: pointer;
        }

        .user-update-box .subcategories label {
            color: #555;
            font-weight: 500;
        }
    </style>
@endsection

@section('breadcrump')
    <h1>{{ __('Users') }}</h1>
    <ol class="breadcrumb direction">
        <li>
            <a href="{{ url('admin/Dashboard') }}">
                <i class="fa fa-dashboard"></i> {{ __('Home') }}
            </a>
        </li>
        <li>
            <a href="{{ url('admin/Users') }}">
                <i class="fa fa-users"></i> {{ __('Users') }}
            </a>
        </li>
        <li class="active">{{ __('Edit user') }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title">{{ __('Edit user') }}</h3>
                </div>

                <form action="{{ url('admin/users/' . $user->id) }}" method="POST" class="user_form">
                    @csrf
                    @method('put')

                    <div id="action"></div>

                    <div class="box-body">
                        <input type="hidden" name="user_id" id="user_id" value="{{ $user->id ?? '' }}">

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="name">{{ __('Name') }}</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        value="{{ old('name', $user->name ?? '') }}" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="email">{{ __('Email') }}</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                        value="{{ old('email', $user->email ?? '') }}" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="phone">{{ __('Phone') }}</label>
                                    <input type="text" class="form-control" name="phone" id="phone"
                                        value="{{ old('phone', $user->phone ?? '') }}" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="state">{{ __('State') }}</label>
                                    <select name="state_id" class="form-control select2" id="state">
                                        <option disabled
                                            {{ empty(old('state_id', $user->state_id ?? '')) ? 'selected' : '' }}>
                                            {{ __('Select state') }}
                                        </option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}"
                                                {{ old('state_id', $user->state_id ?? '') == $state->id ? 'selected' : '' }}>
                                                {{ $state->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="city">{{ __('City') }}</label>
                                    <select name="city_id" class="form-control select2" id="city">
                                        @if (!empty($cities))
                                            <option disabled>{{ __('Select city') }}</option>
                                            @foreach ($cities as $city)
                                                <option value="{{ $city->id }}"
                                                    {{ old('city_id', $user->city_id ?? '') == $city->id ? 'selected' : '' }}>
                                                    {{ $city->name }}
                                                </option>
                                            @endforeach
                                        @elseif (!empty($user->city))
                                            <option value="{{ $user->city->id }}" selected>
                                                {{ $user->city->name }}
                                            </option>
                                        @else
                                            <option disabled selected>{{ __('Select city') }}</option>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="address">{{ __('Address') }}</label>
                                    <input type="text" class="form-control" name="address" id="address"
                                        value="{{ old('address', $user->address ?? '') }}" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="brand">{{ __('Brand') }}</label>
                                    <input type="text" class="form-control" name="brand" id="brand"
                                        value="{{ old('brand', $user->brand ?? '') }}" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="note">{{ __('Note for admin') }}</label>
                                    <textarea class="form-control" name="note" id="note" rows="4">{{ old('note', $user->note ?? '') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">{{ __('Password') }}</label>
                                    <input type="password" class="form-control" name="password" id="password"
                                        autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation">{{ __('Password confirmation') }}</label>
                                    <input type="password" class="form-control" name="password_confirmation"
                                        id="password_confirmation" autocomplete="off">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h3>{{ __('Store setting') }}</h3>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>{{ __('Store active') }}</label>
                                    <div>
                                        <label class="radio-inline">
                                            {{ __('Active') }} &nbsp;
                                            <input type="radio" name="store_active" id="inlineRadio1" value="1"
                                                {{ old('store_active', $user->store_active ?? 0) == 1 ? 'checked' : '' }}>
                                        </label>

                                        <label class="radio-inline">
                                            {{ __('Unactive') }} &nbsp;
                                            <input type="radio" name="store_active" id="inlineRadio2" value="0"
                                                {{ old('store_active', $user->store_active ?? 0) == 0 ? 'checked' : '' }}>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="expire_date">{{ __('Expire date') }}</label>
                                    <input type="date" class="form-control" name="expire_date" id="expire_date"
                                        value="{{ old('expire_date', $user->expire_date ?? '') }}" autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="store_commission">{{ __('Store commission') }}</label>
                                    <input type="number" class="form-control" name="store_commission"
                                        id="store_commission"
                                        value="{{ old('store_commission', $user->store_commission ?? '') }}"
                                        autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="store_name_en">{{ __('Store name english') }}</label>
                                    <input type="text" class="form-control" name="store_name_en" id="store_name_en"
                                        value="{{ old('store_name_en', $user->store_name_en ?? '') }}"
                                        autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="store_address">{{ __('Store address') }}</label>
                                    <input type="text" class="form-control" name="store_address" id="store_address"
                                        value="{{ old('store_address', $user->store_address ?? '') }}"
                                        autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="store_outlet">{{ __('Store outlet') }}</label>
                                    <input type="text" class="form-control" name="store_outlet" id="store_outlet"
                                        value="{{ old('store_outlet', $user->store_outlet ?? '') }}" autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="pickup_points">{{ __('Pickup points') }}</label>
                                    <input type="text" class="form-control" name="pickup_points" id="pickup_points"
                                        value="{{ old('pickup_points', $user->pickup_points ?? '') }}"
                                        autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="can_edit">{{ __('Possibility edit') }}</label>
                                    <div>
                                        <label class="switch">
                                            <input type="hidden" name="can_edit" value="0">
                                            <input type="checkbox" name="can_edit" id="can_edit" value="1"
                                                {{ old('can_edit', $user->can_edit ?? 0) == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="areas_active">{{ __('Areas Active') }}</label>
                                    <div>
                                        <label class="switch">
                                            <input type="hidden" name="areas_active" value="0">
                                            <input type="checkbox" name="areas_active" id="areas_active" value="1"
                                                {{ old('areas_active', $user->areas_active ?? 0) == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="meta_title">{{ __('Meta title') }}</label>
                                    <textarea class="form-control" name="meta_title" id="meta_title" rows="4">{{ old('meta_title', $user->meta_title ?? '') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="meta_description">{{ __('Meta description') }}</label>
                                    <textarea class="form-control" name="meta_description" id="meta_description" rows="4">{{ old('meta_description', $user->meta_description ?? '') }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="facebook_link">{{ __('Facebook link') }}</label>
                                    <input type="text" class="form-control" name="facebook_link" id="facebook_link"
                                        value="{{ old('facebook_link', $user->facebook_link ?? '') }}"
                                        autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="telegram_link">{{ __('Telegram link') }}</label>
                                    <input type="text" class="form-control" name="telegram_link" id="telegram_link"
                                        value="{{ old('telegram_link', $user->telegram_link ?? '') }}"
                                        autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="whatsapp_link">{{ __('Whats app link') }}</label>
                                    <input type="text" class="form-control" name="whatsapp_link" id="whatsapp_link"
                                        value="{{ old('whatsapp_link', $user->whatsapp_link ?? '') }}"
                                        autocomplete="off">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="box box-solid box-primary user-update-box">
                                    <div class="box-header">
                                        <h4><i class="fa fa-user-circle"></i> {{ __('فئات المستخدم') }}</h4>
                                    </div>

                                    <div class="box-body">
                                        <div class="row">
                                            @php
                                                $categories_user =
                                                    isset($user) && $user->categories
                                                        ? $user->categories->pluck('id')->toArray()
                                                        : [];
                                            @endphp

                                            @foreach ($categories_show as $category)
                                                <div class="col-xs-12 col-md-4">
                                                    <div class="box_general summary">
                                                        <div class="grid_ item">
                                                            <div class="step">
                                                                <label for="category_{{ $category->id }}"
                                                                    style="display: block">
                                                                    <div style="">
                                                                        <h5>{{ $category->name }} &nbsp;
                                                                            <input type="checkbox" name="temp_input"
                                                                                value="{{ $category->id }}"
                                                                                id="category_{{ $category->id }}">
                                                                        </h5>
                                                                    </div>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <ul class="subcategories"
                                                            style="list-style-type: none; padding-inline-start: 20px;">
                                                            @foreach ($category->subcategories as $subcategory)
                                                                <li>
                                                                    <label for="subcategory_{{ $subcategory->id }}"
                                                                        style="display: block">
                                                                        {{ $subcategory->name }} &nbsp;
                                                                        <input type="checkbox" name="categories_id[]"
                                                                            value="{{ $subcategory->id }}"
                                                                            id="subcategory_{{ $subcategory->id }}"
                                                                            class="category_{{ $category->id }}"
                                                                            @if (!empty(Auth::user()->store_name_en)) disabled @endif
                                                                            {{ in_array($subcategory->id, old('categories_id', $categories_user)) ? 'checked' : '' }}>
                                                                    </label>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div style="margin-top: 20px;">
                            <button type="submit" class="btn btn-primary">
                                {{ __('save') }}
                            </button>
                        </div>
                    </div> {{-- END .box-body --}}
                </form>
            </div> {{-- END .box --}}
        </div> {{-- END .col-xs-12 --}}
    </div> {{-- END .row --}}
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $("input[name=temp_input]").change(function() {
                $("input:checkbox[class=category_" + $(this).val() + "]").prop('checked', this.checked);
            });
        });
    </script>
@endsection
