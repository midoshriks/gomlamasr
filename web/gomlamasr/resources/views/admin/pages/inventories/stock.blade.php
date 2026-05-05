<div class="row">
    <div class="col-xs-12">
        <div class="box box-info">
            <div class="box-header">
                <h3 class="box-title">{{ 'تاريخ المخزون' }}</h3>
            </div><!-- /.box-header -->
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المخزون السابق</th>
                            <th>الكمية</th>
                            <th>المخزون المطلوب</th>
                            <th>تم التعديل بواسطة</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product->inventoryStockHistories as $history)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $history->previews_stock }}</td>
                                <td>{{ $history->quantity }}</td>
                                <td>{{ $history->requested_stock }}</td>
                                <td>{{ $history->merchant->name ?? 'Admin' }}</td>
                                <td>{{ $history->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div><!-- /.box -->
        </div><!-- /.col -->
    </div><!-- /.row -->
