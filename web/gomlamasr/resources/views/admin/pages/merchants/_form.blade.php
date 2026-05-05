<!-- Modal -->
<div class="modal fade" id="merchant_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row">
                    <div class="col-sm-10">
                        <h5 class="modal-title">{{__('Merchant form')}}</h5>
                    </div>
                    <div class="col-sm-2">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
            <form action="" method="POST" class="merchant_form">
                @csrf
                <div class="modal-body">
                    <div id="action">
                    </div>
                    <input type="hidden" name="merchant_id" id="merchant_id">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="name">{{__('Name')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="name" id="name" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="shop_name">{{__('Shop Name')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="shop_name" id="shop_name" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{__('Email')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="email" class="form-control" name="email" id="email" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{__('Phone')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="phone" id="phone" required>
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
                                <label for="state">{{__('State')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <select name="state_id" class="form-control select2" id="state">
                                    <option disabled selected>{{__('Select state')}}</option>
                                    @foreach($states as $state)
                                    <option value="{{$state->id}}">{{$state->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="city">{{__('city')}}<label>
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
                                <label for="area">{{__('Area')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <select name="area_id" class="form-control select2" id="area">
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{__('Address')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="address" id="address">
                            </div>
                        </div>
                    </div>
                    <!-- <div class="form-group">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <label for="email">{{__('Brand')}}<label>
                                    </div>
                                    <div class="col-xs-6">
                                        <input type="text" class="form-control" name="brand" id="brand" > {{-- data-role="tagsinput"  --}}
                                    </div>
                                </div>
                            </div> -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{__('Facebook link')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="facebook_link" id="facebook_link">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{__('Telegram link')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="text" class="form-control" name="telegram_link" id="telegram_link">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="email">{{__('Note for admin')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <textarea class="form-control" name="note" id="note"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="password">{{__('Password')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="password" class="form-control" name="password" id="password" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="password_confirmation">{{__('Password confirmation')}}<label>
                            </div>
                            <div class="col-xs-6">
                                <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{__('close')}}</button>
                    <button type="submit" class="btn btn-primary">{{__('save')}}</button>
                </div>
            </form>
        </div>
    </div>
</div>