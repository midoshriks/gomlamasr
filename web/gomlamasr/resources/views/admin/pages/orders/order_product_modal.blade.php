<div id="order_product" class="modal fade  bd-example-modal-sm" role="dialog">
    <div class="modal-dialog ">
    <form action=""  method="POST" id="order_product_form">
      @csrf
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header bg-info">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">{{__('Order Product')}}</h4>
        </div>
        <div class="modal-body">
                <div class="form-group">
                    <div class="row">
                         <div class="col-sm-3">
                             <label>{{__('Product')}}</label>
                         </div>
                         <div class="col-sm-9">
                            <input class="form-control" type="text"  id="product_name" readonly>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                        <div class="row">
                             <div class="col-sm-3">
                                <label>{{__('Quantity')}}</label>
                             </div>
                             <div class="col-sm-9">
                                <input class="form-control" type="number" name="quantity" id="product_quantity" step="1" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                            <div class="row">
                                 <div class="col-sm-3">
                                    <label>{{__('price')}}</label>
                                 </div>
                                 <div class="col-sm-9">
                                    <input class="form-control" type="text"  id="product_price" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                                <div class="row">
                                        <div class="col-sm-3">
                                            <label>{{__('Subtotal')}}</label>
                                        </div>
                                        <div class="col-sm-9">
                                            <input class="form-control" type="text" id="product_subtotal" readonly>
                                        </div>
                                </div>
                            </div>    
                        
                        <div class="form-group">
                                <div class="row">
                                        <div class="col-sm-3">
                                            <label>{{__('Commission')}}</label>
                                        </div>
                                        <div class="col-sm-9">
                                            <input class="form-control" name="commission" type="text" id="product_commission" required>
                                        </div>
                                </div>
                            </div>    
                            <div class="form-group">
                                    <div class="row">
                                            <div class="col-sm-3">
                                                <label>{{__('Total commission')}}</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input class="form-control" type="text" id="product_total_commission" readonly>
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