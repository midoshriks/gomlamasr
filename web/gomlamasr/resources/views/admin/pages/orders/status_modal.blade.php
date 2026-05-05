<div id="status_modal" class="modal fade  bd-example-modal-md" role="dialog">
        <div class="modal-dialog modal-md">
        <form action=""  method="POST" id="status_form">
          @csrf
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header bg-info">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">{{__('Change order status')}}</h4>
            </div>
            <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                              
                          <div class="col-sm-12">
                              <label>{{__('Status')}}</label>
                          </div>
  
                          <div class="col-sm-12">
                              <div class="form-group">
                                <select class="form-control select2" name="status" id="order_status" required>
                                  @foreach($statuses as $status)
                                    <option value="{{$status['id']}}" @cannot('edit_status_' . $status['id']) disabled @endcan >{{__($status['name'])}}</option>
                                  @endforeach
                                </select>
                              </div>
                          </div>

                          <div class="col-sm-12">
                            <div class="form-group">
                              <label for="comment">{{__('Comment')}}</label>
                              <textarea name="comment" id="comment"  rows="4" class="form-control"></textarea>
                            </div>
                          </div>

                        </div>
                    </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">{{__('Close')}}</button>
              <button type="submit" class="btn btn-success">{{__('Save')}}</button>
            </div>
          </div>
        </form>
      
        </div>
      </div>