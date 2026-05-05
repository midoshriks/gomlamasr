@extends('admin.layout')
@section('title',__('Document'))
@section('css')

@endsection
@section('breadcrump')
  <h1>
    {{ __('Document') }}
  </h1>
  <ol class="breadcrumb direction">
    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-dashboard"></i> {{__('Home')}}</a></li>
    <li><a href="{{ url('admin/documents') }}"><i class="fa fa-shopping-bag"></i> {{__('Documents')}}</a></li>
    <li class="active">{{__('Document')}}</li>
  </ol>
@endsection

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">{{ __('Document') }}</h3>
            </div><!-- /.box-header -->
            <div class="box-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="user_id">{{__('User')}}</label>
                            <br>
                            @if(!empty($document['user']))
                                <a href="{{route('users.show',$document['user_id'])}}" class="btn btn-primary">
                                    <i class="fa fa-eye"></i> {{$document['user']['name']}}
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="title">{{__('Requirement')}}</label>
                            <p>
                                {{$document['title']}}
                            </p>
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
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection

@section('scripts')
  <script src="{{URL::asset('assets/js/select2.js')}}" type="text/javascript"></script>
  <!-- DATA TABES SCRIPT -->
  <script src="{{URL::asset('assets/admin/plugins/datatables/jquery.dataTables.js')}}" type="text/javascript"></script>
  <script src="{{URL::asset('assets/admin/plugins/datatables/dataTables.bootstrap.js')}}" type="text/javascript"></script>
  @include('admin.pages.documents.scripts')
@endsection