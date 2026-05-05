<div class="box-body">
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">{{__('Username')}}</label>
                <input type="text" class="form-control" placeholder="{{__('Username')}}" name="username" @if(isset($merchant)) value="{{$merchant['username']}}" @endif required>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">{{__('Password')}}</label>
                <input type="password" class="form-control" placeholder="{{__('Password')}}" name="password" @if(!isset($merchant)) required @endif>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label for="">{{__('Roles')}}</label>
                <select name="roles[]" id="roles_assign" placeholder="{{__('Roles')}}" class="form-control select2" multiple required>
                    @foreach($roles as $role)
                         <option value="{{$role['id']}}">{{$role['name']}}</option>
                    @endforeach
                 </select>
            </div>
        </div>
    </div>
</div>

<div class="box-footer">
    <button type="submit" class="btn btn-success">
        {{__('Save')}}
    </button>
</div>