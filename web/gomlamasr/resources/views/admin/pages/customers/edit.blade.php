@extends('admin.layout')

@section('title', 'تعديل بيانات العميل')

@section('breadcrump')
    <h1>تعديل بيانات العميل</h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li><a href="{{ route('customers.index') }}">{{ __('customers') }}</a></li>
        <li class="active">تعديل</li>
    </ol>
@endsection

@section('content')
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">تعديل: {{ $customer->name }}</h3>
            </div>
            <div class="box-body">
                <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>الاسم</label>
                        <input type="text" name="name" class="form-control" value="{{ $customer->name }}" required>
                    </div>
                    <div class="form-group">
                        <label>الموبايل</label>
                        <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}">
                    </div>
                    <div class="form-group">
                        <label>موبايل 2</label>
                        <input type="text" name="phone_2" class="form-control" value="{{ $customer->phone_2 }}">
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" value="{{ $customer->email }}">
                    </div>

                    {{-- المحافظة --}}
                    <div class="form-group">
                        <label>المحافظة</label>
                        <select name="state_id" id="state_id" class="form-control">
                            <option value="">-- اختر --</option>
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}"
                                    {{ $customer->state_id == $state->id ? 'selected' : '' }}>
                                    {{ $state->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- المدينة --}}
                    <div class="form-group">
                        <label>المدينة</label>
                        <select name="city_id" id="city_id" class="form-control">
                            <option value="">-- اختر --</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}"
                                    {{ $customer->city_id == $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>الشارع</label>
                        <input type="text" name="street" class="form-control" value="{{ $customer->street }}">
                    </div>
                    <div class="form-group">
                        <label>ملاحظة</label>
                        <textarea name="note" class="form-control" rows="3">{{ $customer->note }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-default">إلغاء</a>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $('#state_id').change(function() {
            var state_id = $(this).val();
            $('#city_id').empty().append('<option value="">-- اختر --</option>');

            if (state_id) {
                $.get('{{ url('get_cities') }}/' + state_id, function(data) {
                    $.each(data, function(index, city) {
                        $('#city_id').append(
                            '<option value="' + city.id + '">' + city.name_ar + '</option>'
                        );
                    });
                });
            }
        });
    </script>
@endsection

{{-- @extends('admin.layout')

@section('title', 'تعديل بيانات العميل')

@section('breadcrump')
    <h1>تعديل بيانات العميل</h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li><a href="{{ route('customers.index') }}">{{ __('customers') }}</a></li>
        <li class="active">تعديل</li>
    </ol>
@endsection

@section('content')
    <div class="col-xs-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">تعديل: {{ $customer->name }}</h3>
            </div>
            <div class="box-body">
                <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>الاسم</label>
                        <input type="text" name="name" class="form-control" value="{{ $customer->name }}" required>
                    </div>
                    <div class="form-group">
                        <label>الموبايل</label>
                        <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}">
                    </div>
                    <div class="form-group">
                        <label>موبايل 2</label>
                        <input type="text" name="phone_2" class="form-control" value="{{ $customer->phone_2 }}">
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" value="{{ $customer->email }}">
                    </div>
                    <div class="form-group">
                        <label>المحافظة</label>
                        <select name="state_id" class="form-control">
                            <option value="">-- اختر --</option>
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}" {{ $customer->state_id == $state->id ? 'selected' : '' }}>
                                    {{ $state->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>الشارع</label>
                        <input type="text" name="street" class="form-control" value="{{ $customer->street }}">
                    </div>
                    <div class="form-group">
                        <label>ملاحظة</label>
                        <textarea name="note" class="form-control" rows="3">{{ $customer->note }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-default">إلغاء</a>
                </form>
            </div>
        </div>
    </div>
@endsection --}}
