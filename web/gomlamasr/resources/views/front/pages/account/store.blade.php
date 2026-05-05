@extends('front.pages.account.index')
@section('account_title')
    {{ __('Store setting') }}
@endsection

@section('account_css')
    <link rel="stylesheet" href="{{ URL::asset('assets/css/select2.css') }}">
@endsection

@section('account_content')
    <main>
        <div class="content">
            <h4 class="pb-3 title_heading" style="position: relative;">{{ __('Store setting') }}

                @if (!empty(Auth::user()->store_name_en))
                    <a href="{{ url('/') . '/' . Auth::user()->store_name_en }}" target="_blank"
                        style="position: absolute;left: 10px;font-size: 15px;bottom: 5px;text-decoration: underline;">افتح
                        رابط المتجر
                        <i class="fa fa-solid fa-share"></i>
                    </a>
                @endif
            </h4>


            @include('front.partials.share-buttons', [
                'url' => url('/') . '/' . Auth::user()->store_name_en,
                'title' => Auth::user()->store_name_en,
                'media' => store_logo(Auth::user()->store_logo),
            ])



            <form action="{{ route('store_update') }}" method="POST" id="store_update" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Store name english') }}</label>
                            <input type="text" class="form-control" name="store_name_en" id="store_name_en"
                                value="{{ Auth::user()->store_name_en }}" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <label>{{ __('Store logo') }}</label><br>
                            <img class="img-responsive m-2" src="{{ store_logo(Auth::user()->store_logo) }}" alt=""
                                width="100">
                            <input type="file" class="form-control" name="store_logo" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <label>{{ __('Store background') }}</label><br>
                            <img class="img-responsive m-2" src="{{ store_background(Auth::user()->store_background) }}"
                                alt="" width="300">
                            <input type="file" class="form-control" name="store_background" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Store address') }}</label>
                            <input type="text" class="form-control" name="store_address"
                                value="{{ Auth::user()->store_address }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Store outlet') }}</label>
                            <input type="text" class="form-control" name="store_outlet"
                                value="{{ Auth::user()->store_outlet }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Pickup points') }}</label>
                            <input type="text" class="form-control" name="pickup_points"
                                value="{{ Auth::user()->pickup_points }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Store commission') }} % </label>
                            <input type="number" min="0" class="form-control" name="store_commission"
                                value="{{ Auth::user()->store_commission }}" {{-- @20250529 --}}
                                {{ Auth::user()->can_edit == 1 ? '' : 'disabled' }} required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Meta title') }}</label>
                            <textarea class="form-control" rows="4" name="meta_title" required>{{ Auth::user()->meta_title }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Meta description') }}</label>
                            <textarea class="form-control" rows="4" name="meta_description" required>{{ Auth::user()->meta_description }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Facebook link') }}</label>
                            <input type="text" name="facebook_link" value="{{ Auth::user()->facebook_link }}"
                                class="form-control" id="">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Telegram link') }}</label>
                            <input type="text" name="telegram_link" value="{{ Auth::user()->telegram_link }}"
                                class="form-control" id="">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <label>{{ __('Whats app link') }}</label>
                            <input type="text" name="whatsapp_link" value="{{ Auth::user()->whatsapp_link }}"
                                class="form-control" id="">
                        </div>
                    </div>
                </div>
                <hr>
                @include('front.pages.account.partials.news')
                <hr>
                @include('front.pages.account.partials.banners')

                <div class="col-md-12">
                    <div class="box box-solid box-primary">
                        <div class="box-header">
                            <h4 class="">{{ __('Custom Categories') }}</h4>
                            <p class="h6">{{ __('Only selected Categories will be shown in your store') }}</p>
                        </div>
                        <div class="box-body">

                            <div class="row">
                                <?php $categories_user = \Auth::user() ? \Auth::user()->categories->pluck('id')->toArray() : []; ?>
                                @foreach ($categories_show as $category)
                                    <div class="col-xs-12 col-md-6 ">
                                        <div class="box_general summary">
                                            <div class="grid_ item">
                                                <div class="step">
                                                    <h5>
                                                        <input type="checkbox" name="temp_input"
                                                            value="{{ $category->id }}"   @if (!empty(Auth::user()->store_name_en)) disabled @endif
                                                            id="category_{{ $category->id }}" class="" />
                                                        <label
                                                            for="category_{{ $category->id }}">{{ $category->name }}</label>
                                                    </h5>
                                                </div>

                                            </div>

                                            <ul class="subcategories"
                                                style="list-style-type: none;padding-inline-start: 20px;">
                                                @foreach ($category->subcategories as $subcategory)
                                                    <li>
                                                        <input type="checkbox" name="categories_id[]"  @if (!empty(Auth::user()->store_name_en)) disabled @endif
                                                            value="{{ $subcategory->id }}"
                                                            id="subcategory_{{ $subcategory->id }}"
                                                            class="category_{{ $category->id }}"
                                                            {{ in_array($subcategory->id, $categories_user) ? 'checked' : '' }} />
                                                        <label
                                                            for="subcategory_{{ $subcategory->id }}">{{ $subcategory->name }}</label>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <!-- /grid_item -->
                                    </div>
                                @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-lg-12">
                            <input type="submit" class="btn_1 form-control" value="{{ __('Save') }}">
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </main>
@endsection

@push('account_scripts')
    <script src="{{ URL::asset('assets/js/select2.js') }}" type="text/javascript"></script>

    <script>
        console.log('sssssssssssss');

        $(document).ready(function() {
            $('#show_store').addClass('active');


            $("#copyUsingJquery").click(function() {
                copyUsingJquery("#store_name_en");
            });

            function copyUsingJquery(element_id) {
                $(element_id).attr("contenteditable", true)
                    .select()
                    .on("focus", function() {
                        document.execCommand('selectAll', false, null)
                    })
                    .focus()
                document.execCommand("Copy");
                $(element_id).removeAttr("contenteditable");
                alert("Text Copied to Clipboard Using jQuery");
            }

            // $('#textbox1').val(this.checked);

            $("input[name=temp_input]").change(function() {
                // console.log($(this).val());
                // if(this.checked) {
                // var returnVal = confirm("Are you sure?");
                $("input:checkbox[class=category_" + $(this).val() + "]").prop('checked', this.checked);
                // }
                // $('#textbox1').val(this.checked);
            });
        });

        //   $(document).ajaxStop(function(){
        //    $('#city').val('{{ Auth::user()->city_id }}');
        //   });

        $('#store_update').validate({
            rules: {
                'facebook_link': {
                    url: true
                },
                'telegram_link': {
                    url: true
                },
                'whatsapp_link': {
                    url: true
                }
            }
        });

        function copyToClipboard(element) {
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val($(element).text()).select();
            document.execCommand("copy");
            $temp.remove();
        }
    </script>
@endpush
