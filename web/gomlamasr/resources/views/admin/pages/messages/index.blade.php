@extends('admin.layout')
@section('title',__('Pages'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Messages') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active">{{__('Messages')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Messages table') }}</h3>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Read') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($messages as $message)
                    <tr>
                        <td>{{$message->id}}</td>
                        <td>{{$message->name}}</td>
                        <td>{{$message->email}}</td>
                        <td>{{date('d-m-Y H:i',strtotime($message->created_at))}}</td>
                        <td>
                            @if($message->read)
                                <i class="fa fa-check" style="color:green"></i>
                            @else 
                                <i class="fa fa-times" style="color:red"></i>
                            @endif
                        </td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="{{route('messages.show',$message->id)}}"><i class="fa fa-eye"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_message('{{$message->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('messages.destroy',$message->id)}}" id="delete-{{$message->id}}">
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