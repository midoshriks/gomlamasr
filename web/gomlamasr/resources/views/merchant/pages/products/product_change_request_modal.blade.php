<div id="product_change_request_modal" class="modal fade  bd-example-modal-md" role="dialog">
        <div class="modal-dialog modal-md">
        <form action="{{url('merchant/products/product_change_request')}}" method="POST" enctype="multipart/form-data" id="product_change_request_form">
          @csrf
          <!-- <input type="hidden" name="_method" value="POST"> -->

          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header bg-info">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">{{__('Product change request')}}</h4>
            </div>
            <div class="modal-body">
                    <div class="form-group">
                        <div class="row">
                              
                          <div class="col-sm-12">
                            <div class="form-group">
                              <label for="details">{{__('Details Text')}}</label>
                              <textarea name="details" id="details" rows="4" class="form-control" placeholder="{{__('Write product change request details')}}"></textarea>
                            </div>
                          </div>

                          <div class="col-sm-12">
                            <div class="form-group">   
                              <label>{{__('Photo')}}</label><br>
                                <!-- <img class="img-responsive m-2" src="{{merchant_photo(Auth::guard('merchant')->user()->photo)}}" alt="" width="100" height="100"> -->
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>
                          </div>

                          <input type="hidden" name="product_id" id="product_id" value="0">
                          <input type="hidden" name="merchant_id" id="merchant_id" value="0">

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


