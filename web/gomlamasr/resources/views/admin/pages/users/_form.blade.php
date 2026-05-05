
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('assets/front/css/style.css') }}">
@endsection

<!-- Modal -->
<div class="modal fade" id="user_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row">
                    <div class="col-sm-10">
                        <h5 class="modal-title">{{ __('User form') }}</h5>
                    </div>
                    <div class="col-sm-2">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
            <form action="" method="POST" class="user_form">
                @csrf
                <div class="modal-body">
                    <div id="action">
                    </div>
                    <input type="hidden" name="user_id" id="user_id">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="name">{{ __('Name') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="name" id="name" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{ __('Email') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="email" class="form-control" name="email" id="email" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{ __('Phone') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="phone" id="phone" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="state">{{ __('State') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <select name="state_id" class="form-control select2" id="state">
                                    <option disabled selected>{{ __('Select state') }}</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="city">{{ __('city') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <select name="city_id" class="form-control select2" id="city">
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{ __('Address') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="address" id="address" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{ __('Brand') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="brand" id="brand" required>
                                {{-- data-role="tagsinput"  --}}
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{ __('Note for admin') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <textarea class="form-control" name="note" id="note"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="password">{{ __('Password') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="password" class="form-control" name="password" id="password"
                                    autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="password_confirmation">{{ __('Password confirmation') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="password" class="form-control" name="password_confirmation"
                                    id="password_confirmation" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h3>{{ __('Store setting') }}</h3>


                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="store_name_en">{{ __('Store active') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="store_active"
                                        id="inlineRadio1" value="1">
                                    <label class="form-check-label" for="inlineRadio1">{{ __('Active') }}</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="store_active"
                                        id="inlineRadio2" value="0">
                                    <label class="form-check-label" for="inlineRadio2">{{ __('Unactive') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="expire_date">{{ __('Expire date') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="date" class="form-control" name="expire_date" id="expire_date"
                                    autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="store_name_en">{{ __('Store name english') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="store_name_en" id="store_name_en"
                                    autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="store_address">{{ __('Store address') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="store_address" id="store_address"
                                    autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="store_outlet">{{ __('Store outlet') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="store_outlet" id="store_outlet"
                                    autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="pickup_points">{{ __('Pickup points') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="pickup_points" id="pickup_points"
                                    autocomplete="off">
                            </div>
                        </div>
                    </div>

                    {{--  @20250529 --}}
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="possibility_edit">{{ __('possibility edit') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <label class="switch">
                                    <input type="hidden" name="can_edit" value="0">
                                    <input type="checkbox" name="can_edit" id="can_edit" value="1">
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    {{--  @20250529 --}}

                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="areas_active">{{ __('Areas Active') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <label class="switch">
                                    <input type="hidden" name="areas_active" value="0">
                                    <input type="checkbox" name="areas_active" id="areas_active" value="1">
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="store_commission">{{ __('Store commission') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="number" class="form-control" name="store_commission"
                                    id="store_commission" autocomplete="off">
                            </div>
                            {{--  @20250529  stopped --}}
                            {{-- <label class="switch">
                                <input type="hidden" name="can_edit" value="0">
                                <input type="checkbox" name="can_edit" id="can_edit">
                                <span class="slider round"></span>
                            </label> --}}
                            {{--  @20250529 --}}
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="meta_title">{{ __('Meta title') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <textarea class="form-control" name="meta_title" id="meta_title"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="meta_description">{{ __('Meta description') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <textarea class="form-control" name="meta_description" id="meta_description"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{ __('Facebook link') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="facebook_link" id="facebook_link">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{ __('Telegram link') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="telegram_link" id="telegram_link">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="whatsapp_link">{{ __('Whats app link') }}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="whatsapp_link" id="whatsapp_link"
                                    autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>

                  <div class="col-md-12">
                    <div class="box box-solid box-primary">
                        <div class="box-header">
                            <h4 class="">{{ __('Custom Categories') }}</h4>
                            <p class="h6">{{ __('Only selected Categories will be shown in your store') }}</p>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <?php $categories_user =  []; ?>
                                @foreach ($categories_show as $category)
                                    <div class="col-xs-12 col-md-6 ">
                                        <div class="box_general summary">
                                            <div class="grid_ item">
                                                <div class="step">
                                                    <h5>
                                                        <input type="checkbox" name="temp_input"
                                                            value="{{ $category->id }}"   @if (!empty(Auth::user()->store_name_en)) disabled @endif
                                                            id="category_{{ $category->id }}" class="" />
                                                        <label
                                                            for="category_{{ $category->id }}">{{ $category->name }}</label>
                                                    </h5>
                                                </div>

                                            </div>

                                            <ul class="subcategories"
                                                style="list-style-type: none;padding-inline-start: 20px;">
                                                @foreach ($category->subcategories as $subcategory)
                                                    <li>
                                                        <input type="checkbox" name="categories_id[]"  @if (!empty(Auth::user()->store_name_en)) disabled @endif
                                                            value="{{ $subcategory->id }}"
                                                            id="subcategory_{{ $subcategory->id }}"
                                                            class="category_{{ $category->id }}"
                                                            {{ in_array($subcategory->id, $categories_user) ? 'checked' : 'aaaa' }} />
                                                        <label
                                                            for="subcategory_{{ $subcategory->id }}">{{ $subcategory->name }}</label>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <!-- /grid_item -->
                                    </div>
                                @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">{{ __('close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
