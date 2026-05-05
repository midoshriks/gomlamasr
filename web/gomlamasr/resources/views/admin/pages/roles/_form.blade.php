<div class="box-body">
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <label>{{ __('Name') }}</label>
                <input type="text" class="form-control" name="name" placeholder="{{ __('Role Name') }}"
                    @if (isset($role)) value="{{ $role['name'] }}" @endif required>
            </div>
        </div>
    </div>

    <div class="row" style="@if (app()->getLocale() == 'ar') direction: rtl @endif">

        <?php $permission_roles = isset($role) ? $role->permissions->pluck('permission_id')->toArray() : []; ?>
        @foreach ($group_permissions as $group)
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <div class="panel panel-default {{ $group->name }}">
                    @if ($group->name == 'payments')
                        <div class="panel-heading">{{ __('User Payment') }}</div>
                    @elseif ($group->name == 'payment_merchants')
                        <div class="panel-heading">{{ __('Merchant Payment') }}</div>
                    @else
                        <div class="panel-heading">@lang(ucfirst($group->name))</div>
                    @endif
                    <div class="panel-body">
                        @foreach ($group->permissions as $permission)
                            <div class="form-group">
                                <label for="permission-{{ $permission->id }}"
                                    class="permission {{ $permission['name'] }}">
                                    @lang($permission['name'])
                                    <input name="permissions[]" class="form-check-input" type="checkbox"
                                        value="{{ $permission->id }}" id="permission-{{ $permission->id }}"
                                        {{ in_array($permission->id, $permission_roles) ? 'checked' : '' }}>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <!-- <div class="panel-footer">Panel Footer</div> -->
                </div>
            </div>
        @endforeach
    </div>
</div>
<div class="box-footer">
    <button type="submit" class="btn btn-success">{{ __('Save') }}</button>
</div>
