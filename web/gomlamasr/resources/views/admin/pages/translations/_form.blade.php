<div id="edit_translation" class="modal fade  bd-example-modal-sm" role="dialog">
    <div class="modal-dialog ">
    <form action=""  method="POST" id="translation_form">
      @csrf
      @method('put')
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-info">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">{{__('Edit translation')}}</h4>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <div class="row">
                        <div class="col-sm-3">
                            <label>{{__('Key')}}</label>
                        </div>
                        <div class="col-sm-9">
                        <input class="form-control" type="text" name="key"  id="key" readonly>
                    </div>
                </div>
            </div>    
            <div class="form-group">
                    <div class="row">
                            <div class="col-sm-3">
                                <label>{{__('Translation')}}</label>
                            </div>
                            <div class="col-sm-9">
                            <input class="form-control" type="text" name="value"  id="value">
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