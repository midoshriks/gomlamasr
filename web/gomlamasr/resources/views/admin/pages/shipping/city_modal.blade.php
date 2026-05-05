<!-- Modal -->
<div class="modal fade" id="city_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row">
                    <div class="col-sm-10">
                        <h5 class="modal-title">{{ __('City form') }}</h5>
                    </div>
                    <div class="col-sm-2">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
            <form action="" method="POST" id="city_form">
                @csrf
                <div class="modal-body">
                    <div id="method">
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="name_ar">{{ __('Name arabic') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <input type="text" class="form-control" name="name_ar" id="name_ar" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="name_en">{{ __('Name english') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <input type="text" class="form-control" name="name_en" id="name_en" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="price">{{ __('Price') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <input type="number" class="form-control" name="price" id="price" required>
                            </div>
                        </div>
                    </div>
                    {{-- @20250517 --}}
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="price">{{ __('Max Weight') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <input type="number" class="form-control" name="max_weight" id="max_weight" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="price">{{ __('Overweight Price') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <input type="number" class="form-control" name="overweight_price" id="overweight_price"
                                    required>
                            </div>
                        </div>
                    </div>
                    {{-- @20250517 --}}
                    <input type="hidden" name="state_id" value="{{ $state->id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
