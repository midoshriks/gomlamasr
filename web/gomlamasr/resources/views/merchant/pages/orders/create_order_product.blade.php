<div id="create_order_product" class="modal fade  bd-example-modal-sm" role="dialog">
        <div class="modal-dialog ">
        <form action="{{url('merchant/orders/create_product/'.$order->id)}}"  method="POST" id="create_order_product_form">
          @csrf
          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header bg-info">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">{{__('Create order product')}}</h4>
            </div>
            <div class="modal-body">
                    <input type="hidden" name="order_id" value="{{$order->id}}">
                    <div class="form-group">
                        <div class="row">
                             <div class="col-sm-3">
                                 <label>{{__('Product')}}</label>
                             </div>
                             <div class="col-sm-9">
                                <select class="form-control" id="create_product" name="product_id" required></select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                            <div class="row">
                                 <div class="col-sm-3">
                                    <label>{{__('Quantity')}}</label>
                                 </div>
                                 <div class="col-sm-9">
                                    <input class="form-control" type="number" name="quantity" id="create_product_quantity" step="1" min="0" required> 
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                                <div class="row">
                                     <div class="col-sm-3">
                                        <label>{{__('price')}}</label>
                                     </div>
                                     <div class="col-sm-9">
                                        <input class="form-control" type="number"  id="create_product_price" name="price"  readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                    <div class="row">
                                            <div class="col-sm-3">
                                                <label>{{__('Subtotal')}}</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input class="form-control" type="number" id="create_product_subtotal" name="subtotal" readonly>
                                            </div>
                                    </div>
                                </div>    
                            
                            <div class="form-group">
                                    <div class="row">
                                            <div class="col-sm-3">
                                                <label>{{__('Commission')}}</label>
                                            </div>
                                            <div class="col-sm-9">
                                                <input class="form-control" name="commission" type="number" name="commission" id="create_product_commission" required>
                                            </div>
                                    </div>
                                </div>    
                                <div class="form-group">
                                        <div class="row">
                                                <div class="col-sm-3">
                                                    <label>{{__('Total commission')}}</label>
                                                </div>
                                                <div class="col-sm-9">
                                                    <input class="form-control" type="text" id="create_product_total_commission" name="total_commission" readonly>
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