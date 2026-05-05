<div class="box-body">
        <div class="row">
            <div class="col-sm-5">
                <div class="form-group">
                    <label for="name_ar">{{__('Name arabic')}}</label>
                    <input type="text" class="form-control" id="name_ar" name="name_ar" placeholder="{{__('Enter name arabic')}}" @if(isset($page)) value="{{$page->name_ar}}" @endif required>
                </div>
            </div>
            <div class="col-sm-5">
                    <div class="form-group">
                        <label for="name_en">{{__('Name english')}}</label>
                        <input type="text" class="form-control" id="name_en" name="name_en" placeholder="{{__('Enter name english')}}" @if(isset($page)) value="{{$page->name_en}}" @endif required>
                    </div>
                </div>
                <div class="col-sm-2">
                <div class="form-group">
                    <label for="name_en">{{__('Status')}}</label><br>
                    <label class="switch">
                        <input type="checkbox" name="active" @if(isset($page)) @if($page->active) checked  @endif @endif>
                        <span class="slider round"></span>
                    </label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="body_en">{{__('Body English')}}</label>
                    <textarea class="form-control" name="body_en" id="body_en"  rows="5" required>@if(isset($page)){{$page->body_en}}@endif</textarea>
                </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="body_ar">{{__('Body Arabic')}}</label>
                    <textarea class="form-control" name="body_ar" id="body_ar"  rows="5" required>@if(isset($page)){{$page->body_ar}}@endif</textarea>
                </div>
            </div>
        </div>
        
        
</div><!-- /.box-body -->
<div class="box-footer">
    <button type="submit" class="btn btn-info">{{__('save')}}</button>
</div>