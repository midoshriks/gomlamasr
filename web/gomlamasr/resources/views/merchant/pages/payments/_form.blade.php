<!-- Modal -->
<div class="modal fade" id="payment_modal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <div class="row">
                    <div class="col-sm-10">
                            <h5 class="modal-title">{{__('Payment form')}}</h5>
                      </div>
                      <div class="col-sm-2">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                      </div>
              </div>
            </div>
            <form action="" method="POST"  class="payment_form" id="payment_form">
                @csrf
                <div class="modal-body">
                        <div id="action">
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-3">
                                    <label for="user">{{__('User')}}<label>
                                </div>
                                <div class="col-xs-6">
                                    <div id="user">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-3">
                                    <label for="amount">{{__('Amount')}}<label>
                                </div>
                                <div class="col-xs-6">
                                    <input type="number" class="form-control" name="amount" id="amount" required>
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