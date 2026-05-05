@extends('admin.layout')
@section('title', __('Areas'))
@section('css')
    <!-- DATA TABLES -->
    <link href="{{ URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css') }}" rel="stylesheet"
        type="text/css" />
@endsection
@section('breadcrump')
    <h1>
        {{ __('Areas') }}
    </h1>
    <ol class="breadcrumb direction">
        <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{ __('Home') }}</a></li>
        <li><a href="{{ route('states.index') }}"><i class="fa fa-truck"></i> {{ __('States') }}</a></li>
        <li><a href="{{ route('states.show', $city->state_id) }}"><i class="fa fa-truck"></i> {{ __('Cities') }}</a></li>
        <li class="active"><i class="fa fa-truck"></i> {{ __('Areas') }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">{{ $city->name }} - {{ __('Areas table') }}</h3>
                    <button type="button" class="btn btn-primary" onclick="create_area()"
                        style="float:@if (app()->getLocale() == 'ar') left @else right @endif">
                        {{ __('Create') }}
                    </button>
                </div><!-- /.box-header -->
                <div class="box-body" style="overflow-x:auto">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Active') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($city->areas as $area)
                                <tr>
                                    <td>{{ $area->id }}</td>
                                    <td>{{ $area->name }}</td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" name="active"
                                                @if ($area->active) checked @endif
                                                onclick="change_status('{{ $area->id }}')">
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" onclick="edit_area('{{ $area }}')"><i
                                                class="fa fa-edit"></i></a>
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="delete_area('{{ $area->id }}')"><i
                                                class="fa fa-trash"></i></button>
                                        <form method="POST" action="{{ route('areas.destroy', $area->id) }}"
                                            id="delete-{{ $area->id }}">
                                            @csrf
                                            @method('delete')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div><!-- /.col -->
    </div><!-- /.row -->
    @include('admin.pages.shipping.area_modal')
@endsection

@section('scripts')
    @include('admin.pages.shipping.area_js')
@endsection