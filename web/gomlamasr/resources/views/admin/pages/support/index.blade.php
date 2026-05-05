@extends('admin.layout')
@section('title',__('Support'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Support') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Support')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Support table') }}</h3>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('User') }}</th>
                    <th>{{ __('Order details') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Solved') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($supports as $support)
                    <tr>
                        <td>{{$support->id}}</td>
                        <td>
                            <a href="{{route('users.show',$support['user_id'])}}" class="btn btn-primary">
                                <i class="fa fa-eye"></i> {{$support['user']['name']}}
                            </a>
                        </td>
                        <td>
                            <a href="{{route('orders.show',$support['order_id'])}}" class="btn btn-primary">
                            <i class="fa fa-eye"></i> #{{optional($support->order)->order_id}}
                            </a>
                        </td>
                        <td>{{date('d-m-Y H:i',strtotime($support->created_at))}}</td>
                        <td>
                            @if($support->solution)
                                <i class="fa fa-check" style="color:green"></i>
                            @else 
                                <i class="fa fa-times" style="color:red"></i>
                            @endif
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{route('support.show',$support->id)}}"><i class="fa fa-eye"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_message('{{$support->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('support.destroy',$support->id)}}" id="delete-{{$support->id}}">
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
@endsection

@section('scripts')
  @include('admin.pages.messages.scripts')
@endsection