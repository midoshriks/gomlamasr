<div class="box-body">
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="user_id">{{__('User')}}</label>
                <select name="user_id" id="user_id" class="form-control select2" required>
                    @foreach($users as $user)
                      <option value="{{$user['id']}}">{{$user['name']}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="form-group">
                <label for="title">{{__('Requirement')}}</label>
                <input type="text" class="form-control" id="title" name="title" @if(!empty($document)) value="{{$document['title']}}" @endif required>
            </div>
        </div>
        @if(!empty($document))
            <div class="col-lg-12">
            <div class="box box-primary">
                <div class="box-header">
                    <h5>{{__('User Reply')}}</h5>
                </div>
                <div class="box-body">
                <div class="form-group">
                    <label for="">{{__('Comment')}}</label>
                        <p>{{$document['comment']}}</p>
                    </div>
                    <div class="form-group">
                        <label for="title">{{__('attachement')}}</label>
                        <br>
                        @if($document['document'])
                        <a href="{{url('uploads/documents/'.$document['document'])}}">
                            <i class="fa fa-file-pdf-o"></i> {{__('Download document')}}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            </div>
        @endif
    </div>
</div>
<div class="box-footer">
    <div class="row">
        <div class="col-lg-12">
            <button type="submit" class="btn btn-success">
                {{__('Save')}}
            </button>
        </div>
    </div>
</div>