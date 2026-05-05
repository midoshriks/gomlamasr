<div class="box-body">
    <div class="row">
        <div class="col-lg-8">
            <div class="form-group">
                <label for="">{{__('Username')}}</label>
                <input type="text" class="form-control" placeholder="{{__('Username')}}" name="username" @if(isset($admin)) value="{{$admin['username']}}" @endif required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="form-group">
                <label for="">{{__('Password')}}</label>
                <input type="password" class="form-control" placeholder="{{__('Password')}}" name="password" @if(!isset($admin)) required @endif>
            </div>
        </div>

        <div class="col-lg-8" style="direction: rtl;">
            <fieldset class="scheduler-border">
                <legend class="scheduler-border">{{__('Roles')}}</legend>
                <?php $user_roles = (isset($admin)) ? $admin->roles->pluck('role_id')->toArray() : []; ?>
                @foreach($roles as $role)
                    <div class="form-check">
                        <label class="form-check-label" for="role-{{ $role->id }}">
                            {{$role->name}}

                            <input name="roles[]" class="form-check-input" type="checkbox" value="{{ $role->id }}" id="role-{{ $role->id }}" {{(in_array( $role->id , $user_roles )) ? 'checked' : ''}}>
                        </label>
                    </div>
                @endforeach
            </fieldset>
        </div>
    </div>

    <hr><br>

    <div class="row">
        <div class="col-md-2">
            <label for="name_ar">{{__('Choose Users')}}</label>
        </div>
        <div class="col-md-10 col-lg-8">
            
            <?php $admin_user = (isset($admin)) ? $admin->users->pluck('id')->toArray() : []; ?>
            <select class="select2" name="users_id[]" multiple="multiple">
                @foreach ($users as $user)
                    <option value="{{$user->id}}" {{(in_array( $user->id , $admin_user )) ? 'selected' : ''}}>{{$user->name}}</option>
                @endforeach
            </select>
            <p class="text-right h6">{{__('Only selected Users can control them')}}</p>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-2">
            <label for="name_ar">{{__('Choose merchants')}}</label>
        </div>
        <div class="col-md-10 col-lg-8">
            {{-- @dd($admin->merchants->pluck('id')->toArray()) --}}
            <?php $admin_merchant = (isset($admin)) ? $admin->merchants->pluck('id')->toArray() : []; ?>
            <select class="select2" name="merchants_id[]" multiple="multiple">
                @foreach ($merchants as $merchant)
                    <option value="{{$merchant->id}}" {{(in_array( $merchant->id , $admin_merchant )) ? 'selected' : ''}}>{{$merchant->name}}</option>
                @endforeach
            </select>
            {{-- @dd($admin_merchant) --}}
            <p class="text-right h6">{{__('Only selected merchants can control them')}}</p>
        </div>
    </div>

</div>

<div class="box-footer">
    <button type="submit" class="btn btn-success">
        {{__('Save')}}
    </button>
</div>
