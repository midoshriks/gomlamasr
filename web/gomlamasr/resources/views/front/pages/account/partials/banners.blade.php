<div style="margin-bottom:20px">
    <div class="box box-solid box-primary">

        <div class="box-header d-flex justify-content-between align-items-center">
            <h4>{{ __('Banners') }}</h4>
            <button type="button" class="btn btn-sm btn-success" id="add-banner-row">+ إضافة بانر</button>
        </div>

        <div class="box-body">

            <div id="banners-rows">

                {{-- الصف الأول الافتراضي --}}
                @php $initialIndex = 0; @endphp
                <div class="banner-row" style="border:1px solid #eee;padding:10px;margin-bottom:10px;border-radius:8px;">
                    <div class="row">

                        <div class="col-md-4">
                            <label>صورة البانر</label>
                            <input type="file" name="banners[{{ $initialIndex }}][file]" class="form-control"
                                accept="image/*">
                        </div>

                        <div class="col-md-3">
                            <label>نوع الرابط</label>
                            <select name="banners[{{ $initialIndex }}][link_type]" class="form-control link_type">
                                <option value="" selected>بدون</option>
                                <option value="product">منتج</option>
                                <option value="external">رابط خارجي</option>
                            </select>
                        </div>

                        <div class="col-md-3 link_value_id" style="display:none">
                            <label>اختر المنتج</label>
                            <select name="banners[{{ $initialIndex }}][link_id]" class="form-control link_id_select"
                                style="width:100%"></select>
                        </div>

                        <div class="col-md-2 link_value_url" style="display:none">
                            <label>الرابط</label>
                            <input type="text" name="banners[{{ $initialIndex }}][link_url]" class="form-control"
                                placeholder="https://...">
                        </div>

                        <div class="col-md-2" style="display:flex;align-items:end">
                            <button type="button" class="btn btn-danger remove-banner-row"
                                style="width:100%">حذف</button>
                        </div>

                    </div>
                </div>

            </div>

            <hr>

            {{-- عرض البنرات المحفوظة --}}
            <div class="row small-gutters">
                @if (Auth::user()->banners)
                    @foreach (Auth::user()->banners as $banner)
                        <div class="col-md-6">
                            <div class="grid_item" style="position:relative">
                                <button type="button" data-url="{{ route('delete-banner', $banner) }}"
                                    class="delete_banner btn btn-danger btn-block"
                                    style="position:absolute;top:0;left:0;z-index:9999">
                                    <i class="fa fa-trash"></i>
                                </button>
                                <figure>
                                    <img src="{{ url($banner->path) }}" class="img-fluid">
                                </figure>
                                <div style="padding:8px;font-size:13px">
                                    <div><b>Type:</b> {{ $banner->link_type ?? '-' }}</div>
                                    <div><b>ID:</b> {{ $banner->link_id ?? '-' }}</div>
                                    <div><b>URL:</b>
                                        <a href="{{ $banner->link_url ?? '#' }}"
                                            target="_blank">{{ $banner->link_url ?? '-' }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

        </div>
    </div>
</div>

{{-- روابط مكتبات select2 و jQuery --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@push('account_scripts')
    <script>
        $(document).ready(function() {

            // حذف البنر
            $(document).on('click', '.delete_banner', function(e) {
                e.preventDefault();
                let url = $(this).data('url');
                let el = $(this);
                $.post(url, {
                    _token: '{{ csrf_token() }}'
                }, function(data) {
                    if (data.status == 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: data.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                        el.closest('.col-md-6').remove();
                    }
                });
            });

            // تهيئة select2 للمنتجات
            function initSelect2(row) {
                let select = row.find('.link_id_select');
                select.select2({
                    ajax: {
                        url: "{{ route('account.ajax.products') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term || ''
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data.results
                            };
                        },
                        cache: true
                    },
                    placeholder: 'ابحث عن منتج...',
                    minimumInputLength: 0, // 0 = يظهر كل المنتجات بدون كتابة، 1 = بعد أول حرف
                    width: '100%'
                });
            }

            // تبديل الحقول حسب نوع الرابط
            function toggleInputs(row) {
                let type = row.find('.link_type').val();
                if (type === 'product') {
                    row.find('.link_value_id').show();
                    row.find('.link_value_url').hide();
                } else if (type === 'external') {
                    row.find('.link_value_id').hide();
                    row.find('.link_value_url').show();
                } else {
                    row.find('.link_value_id').hide();
                    row.find('.link_value_url').hide();
                }
            }

            // تهيئة الصف الأول
            let firstRow = $('.banner-row').first();
            initSelect2(firstRow);
            toggleInputs(firstRow);

            // تغيير نوع الرابط
            $(document).on('change', '.link_type', function() {
                toggleInputs($(this).closest('.banner-row'));
            });

            // إضافة صف بانر جديد
            let bannerIndex = 1;
            $('#add-banner-row').click(function() {
                let html = `
        <div class="banner-row" style="border:1px solid #eee;padding:10px;margin-bottom:10px;border-radius:8px;">
            <div class="row">
                <div class="col-md-4">
                    <label>صورة البانر</label>
                    <input type="file" name="banners[${bannerIndex}][file]" class="form-control" accept="image/*">
                </div>
                <div class="col-md-3">
                    <label>نوع الرابط</label>
                    <select name="banners[${bannerIndex}][link_type]" class="form-control link_type">
                        <option value="" selected>بدون</option>
                        <option value="product">منتج</option>
                        <option value="external">رابط خارجي</option>
                    </select>
                </div>
                <div class="col-md-3 link_value_id" style="display:none">
                    <label>اختر المنتج</label>
                    <select name="banners[${bannerIndex}][link_id]" class="form-control link_id_select" style="width:100%"></select>
                </div>
                <div class="col-md-2 link_value_url" style="display:none">
                    <label>الرابط</label>
                    <input type="text" name="banners[${bannerIndex}][link_url]" class="form-control" placeholder="https://...">
                </div>
                <div class="col-md-2" style="display:flex;align-items:end">
                    <button type="button" class="btn btn-danger remove-banner-row" style="width:100%">حذف</button>
                </div>
            </div>
        </div>`;
                $('#banners-rows').append(html);
                let newRow = $('#banners-rows .banner-row').last();
                initSelect2(newRow);
                toggleInputs(newRow);
                bannerIndex++;
            });

            // حذف صف البانر
            $(document).on('click', '.remove-banner-row', function() {
                $(this).closest('.banner-row').remove();
            });

        });
    </script>
@endpush



{{-- <div style="margin-bottom: 20px">
    <div class="box box-solid box-primary">
        <div class="box-header">
            <h4 class="">{{__('Banners')}}</h4>
        </div>

        <div class="box-body">
            <div class="form-group">
                <input type="file" name="files[]" class="form-control" multiple>
            </div>
            <div id="news-body">
                <div class="row small-gutters">
                    @if (\Auth::user()->banners)
                        @foreach (\Auth::user()->banners as $banner)
                            <div class="col-md-4">
                                <div class="grid_item">
                                    <button type="button" style="position: absolute;z-index:99999;top: 0;"  data-url="{{route('delete-banner', $banner)}}" class="delete_banner btn btn-danger btn-block d-block">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <figure>
                                        <img src="{{url($banner->path)}}" class="img-fluid lazy" />
                                    </figure>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
@push('account_scripts')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function(){
            $('.delete_banner').on('click',function(e){

                e.preventDefault();
                var url = $(this).data('url');
                var currentTarget = $(this);
                $.ajax({
                    type: "POST",
                    url: url,
                    data: {
                        _token: '{{csrf_token()}}',
                    },
                    success: function(data){                  
                        if(data.status == 'success'){
                            Swal.fire({
                                // position: "top-end",
                                icon: "success",
                                title: data.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            currentTarget.closest('.grid_item').parent().remove();
                        }
                    }
                });
            });
        });
    </script>

@endpush --}}
