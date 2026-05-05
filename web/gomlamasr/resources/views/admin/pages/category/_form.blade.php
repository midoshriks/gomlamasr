<!-- Modal -->
<div class="modal fade" id="category_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
                <div class="row">
                  <div class="col-sm-10">
                          <h5 class="modal-title">{{__('Category form')}}</h5>
                    </div>
                    <div class="col-sm-2">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                    </div>
              </div>
            </div>
            <form action="" method="POST" id="category_form" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                        <div id="action">
                        </div>
                        <div class="form-group">
                            <div class="row">
                                    <div class="col-xs-3">
                                            <label for="name_ar">{{__('Name arabic')}}<label>
                                    </div>
                                    <div class="col-xs-9">
                                            <input class="form-control" name="name_ar" id="name_ar" required>
                                    </div>
                                </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-3">
                                    <label for="name_en">{{__('Name english')}}<label>
                                </div>
                                <div class="col-xs-9">
                                    <input class="form-control" name="name_en" id="name_en" required>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="form-group">
                            <div class="row">
                                <div class="col-xs-3">
                                    <label for="image">{{__('Photo')}} <br>[1350 x 550]<label>
                                </div>
                                <div class="col-xs-9">
                                    <div id="view_image"></div>
                                    <input type="file" class="form-control" name="image" id="image">
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <input type="hidden" name="parent_id" id="parent_id" value="0">
                </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">{{__('close')}}</button>
              <button type="submit" class="btn btn-primary">{{__('save')}}</button>
            </div>
           </form>
          </div>
        </div>
      </div>