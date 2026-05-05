<!-- Modal -->
<div class="modal fade" id="adjust_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row">
                    <div class="col-sm-10">
                        <h5 class="modal-title">{{ __('Adjust form') }}</h5>
                    </div>
                    <div class="col-sm-2">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
            <form action="" method="POST" id="adjust_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div id="action">
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="customer_id">{{ __('Merchant') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <select class="select2" name="customer_id">
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}">
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="amount">{{ __('Amount') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <input class="form-control" name="amount" id="amount" required>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="operation">{{ __('Operation') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <select class="select2" name="operation">
                                    <option value="add">
                                        {{ __('Add') }}
                                    </option>
                                    <option value="sub">
                                        {{ __('Sub') }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-xs-3">
                                <label for="reason">{{ __('Reason') }}<label>
                            </div>
                            <div class="col-xs-9">
                                <textarea name="reason" id="reason" style="width: 100%"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="customer_type" id="customer_type" value="{{request()->query("customer")}}">

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
