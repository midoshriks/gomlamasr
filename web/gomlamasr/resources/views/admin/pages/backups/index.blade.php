@extends('admin.layout')

@section('content')
<div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">{{ __('Database Backups') }}</h3>
            </div><!-- /.box-header -->
            <div class="box-body" style="overflow-x:auto">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>{{ __('الاسم') }}</th>
                    <th>{{ __('الحجم (KB)') }}</th>
                    <th>{{ __('التاريخ') }}</th>
                    <th>{{ __('تحميل') }}</th>
                  </tr>
                </thead>
                <tbody>
                    @forelse($backups as $backup)
                    <tr>
                        <td>{{ $backup['name'] }}</td>
                        <td>{{ $backup['size'] }}</td>
                        <td>{{ date('Y-m-d H:i', $backup['date']) }}</td>
                        <td>
                            <a href="{{ route('admin.backups.download', $backup['name']) }}">
                                {{ __('Download') }}
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">{{ __('No backups found') }}</td>
                    </tr>
                    @endforelse
                </tbody>
              </table>
            </div><!-- /.box-body -->
          </div><!-- /.box -->
        </div><!-- /.col -->
      </div><!-- /.row -->
@endsection
