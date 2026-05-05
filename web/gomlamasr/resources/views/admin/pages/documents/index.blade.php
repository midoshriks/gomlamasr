@extends('admin.layout')
@section('title',__('Documents'))
@section('css')
  <!-- DATA TABLES -->
  <link href="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrump')
  <h1>
    {{ __('Documents') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li class="active"><i class="fa fa-shopping-cart"></i> {{__('Documents')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Documents table') }}</h3>
              <a href="{{route('documents.create')}}" class="btn btn-primary"  style="float:@if(app()->getLocale()=='ar') left @else right @endif">
                    {{__('Create')}}
              </a>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>{{ __('User') }}</th>
                    <th>{{ __('Requirement') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Action') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($documents as $document)
                    <tr>
                        <td>{{$document->id}}</td>
                        <td>
                          @if($document['user'])
                          <a href="{{route('users.show',$document->user['id'])}}" class="btn btn-info">
                            <i class="fa fa-eye"></i> {{$document->user['name']}}
                          </a>
                          @endif
                        </td>
                        <td>
                            {{$document['title']}}
                        </td>
                        <td>
                            @if(!empty($document['document'])||!empty($document['comment']))
                              <span class="label label-success">
                                {{__('Sent')}}
                              </span>
                            @else 
                                <span class="label label-primary">
                                    {{__('Waiting')}}
                                </span>
                            @endif
                        </td>

                        <td>
                            {{date('d-m-Y',strtotime($document['created_at']))}}
                        </td>
                        <td>
                            <a class="btn btn-info btn-sm" href="{{route('documents.show',$document->id)}}"><i class="fa fa-eye"></i></a>
                            <a class="btn btn-primary btn-sm" href="{{route('documents.edit',$document->id)}}"><i class="fa fa-edit"></i></a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="delete_document('{{$document->id}}')"><i class="fa fa-trash"></i></button>
                            <form method="POST" action="{{route('documents.destroy',$document->id)}}" id="delete-{{$document->id}}">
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
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script> 
  @include('admin.pages.documents.scripts')
@endsection