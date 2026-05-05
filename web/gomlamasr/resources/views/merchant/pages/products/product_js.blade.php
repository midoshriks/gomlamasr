<script>
    $(document).ready(function() {
        @if (isset($inventory))
            $("input,select,textarea,button, a").prop("disabled", true);
            @if ($inventory->can_edit)
                $("#commission,#video_active,#delete_video,#offer_limit,#stock,#type,#price,#video,#dropzone,.attribute-option, button[type='submit'], input[name='_method'],  input[name='offer'], input[name='_token']")
                    .prop("disabled", false);
            @endif
        @endif

        @if (isset($product) && $product->select == true)
            $("input,select,textarea,button").prop("disabled", true);
            $("#stock,#price,#video,#dropzone,#type,.attribute-option, .inventory-option,.btn-success, select[name='users_id[]'],button[type='submit'], input[name='_method'],  input[name='offer'], input[name='_token']")
                .prop("disabled", false);
        @endif


        //validation
        // $('#product_form').validate();
        count = 0;
        options = 0;

        @if (isset($product))
            @foreach ($product->attributes as $attribute)
                count++;
                @foreach ($attribute->options as $option)
                    options++;
                @endforeach
            @endforeach
        @endif

        //dropzone
        dropzone = $(".dropzone").dropzone({
            url: "{{ url('merchant/product/uploadImages/inventory') }}",
            acceptedFiles: ".png,.jpg,.jpeg",
            autoDiscover: true,
            autoProcessQueue: true,
            parallelUploads: 1,
            addRemoveLinks: true,
            dictRemoveFile: 'Remove file',
            // previewsContainer: '#preview',
            previewsContainer: '.dropzone', //used for specifying the previews div
            // @20241205
            clickable: true,
            // endEdit@20241205
            dictFileTooBig: 'Image is larger than 16MB',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            init: function() {
                thisDropzone = this;

                @if (isset($inventory))
                    @foreach ($inventory->images as $image)
                        var mockFile = {
                            name: '{{ $image->name }}',
                            size: '1234'
                        };

                        this.emit("addedfile", mockFile);
                        this.options.thumbnail.call(thisDropzone, mockFile,
                            `{{ url('uploads/inventories/') }}` + `/` + `{{ $image->name }}`);
                        // Make sure that there is no progress bar, etc...
                        this.emit("complete", mockFile);
                    @endforeach
                @endif
                $('.dz-image').each(function() {
                    img = $(this).find('img').attr('alt');
                    $(this).append(`<input type="hidden" name="images[]" value="` + img +
                        `">`);
                });
            },
            success: function(file, image) {
                $(file.previewTemplate).find('.dz-details').append(
                    `<input name="images[]" value="` + image + `">`);
            }
        });

        $('.select2').select2({
            width: '100%',
            tags: true
        });

        $('#category').change(function() {
            id = $(this).val();
            $.ajax({
                url: `{{ url('merchant/categories/getSubcategoies') }}` + `/` + id,
                success: function(data) {
                    subcategories =
                        '<option disabled>{{ trans('select subcategory') }}</option>';
                    for (i = 0; i < data.length; i++) {
                        subcategories += `<option id="subcategory-` + data[i].id +
                            `" value="` + data[i].id + `">` + data[i].name + `</option>`;
                    }
                    $('#subcategory').html(subcategories);
                }
            });
        });

        @if (isset($product))
            $('#brand').val('{{ $product->brand_id }}').trigger('change');
            $('#category').val('{{ $product->category_id }}').trigger('change');
            $(document).ajaxStop(function() {
                $('#subcategory').val('{{ $product->subcategory_id }}');
            });
        @endif

        $(document).on('click', '.remove_row', function() {
            $(this).parent().parent().remove();
        });

        $(document).on('click', '.add_option', function() {

            tbody = $(this).closest('table')

            select_options = tbody.find('.add_original_option_attribute').first().html();
            console.log(select_options);

            count = $(this).parent().parent().parent().parent().parent().parent().attr('count');
            // options++;
            options = tbody.find('tr').length;
            $(this).parent().parent().parent().append(`
 <tr>                  
      <td>
          <label>{{ __('Name arabic') }}</label>
            <select 
            name="attribute[` + count + `][options][` + options + `][name_ar]"
            class="form-control add-select2 add_original_option_attribute" required >
            <option class="oreiginal-value" value="">إختار قيمة الخاصية</option>                        
            ` + select_options + `
        </select>
        <input type="hidden" class="crud" value="insert" name="attribute[` + count + `][options][` + options + `][status]" id="">

        </td>
      <td>
          <label>{{ __('stock') }}</label>
          <input type="text" name="attribute[` + count + `][options][` + options + `][stock]" class="form-control" required>
      </td>
      <td style="vertical-align:middle">
          <a class="remove_row" style="color:red;cursor:pointer">
              <i class="fa fa-trash"></i>
          </a>
      </td>
  </tr>
`).find('.add-select2').select2({
                tags: true,
                placeholder: "إختار قيمة الخاصية",
                allowClear: true,
                width: '100%',
                templateResult: function(state) {
                    let $opt = $(state.element);
                    if ($opt.hasClass("d-none")) {
                        return null;
                    }
                    return state.text;
                }
            });



        });

    });

    $('body').on("change", '.add_original_option_attribute', function(e) {
        $this = $(this)
        attribute_value = parseInt($(this).closest('table').closest('tr').find('.attribute_select').val())
        select = $(this).closest('table').find('.original_select_option_attribute:first')
        option_value = parseInt($(this).val())
        if (select.find('option[value=' + option_value + '][data-attributeid = ' + attribute_value + ']')
            .length == 1)
            $this.siblings('.crud').val('update')
        else
            $this.siblings('.crud').val('insert')
    });

    function more() {
        $('#images').append(`
    <div class="row" style="margin-top:15px">
    <div class="form-group">
        <div class="col-sm-10">
          <input type="file" name="image[]" class="form-control btn btn-info">
        </div>
        <div class="col-sm-2">
          <a style="cursor:pointer" class="btn btn-danger" onclick="delete_row(this)"><i class="fa fa-times"></i></a>
        </div>
      </div>
  </div>
  `);

    }

    // $('#product_form').validate({
    //     rules:{
    //         name_en:{
    //             required:true,
    //         },
    //         name_ar:{
    //             required:true,
    //         },
    //         stock:{
    //           required:true,
    //         },
    //         description:{
    //           required:true
    //         },
    //         brand:{
    //           required:true,
    //         },
    //         barcodes:{
    //           required:true,
    //         },
    //         serial_number:{
    //           required:true,
    //         },
    //         price:{
    //           required:true,
    //         },
    //         commission:{
    //           required:true,
    //         },
    //         category:{
    //           required:true,
    //         },
    //         subcategory:{
    //           required:true,
    //         }
    //     },
    // });

    function add_attribute() {

        count = parseInt($('.attributes_table_body > tr').length + 1);
        options++;
        $('.attributes_table_body').append(`
<tr style="text-align:left" count="` + count + `">
<td>
<div class="row">             
<div class="col-md-12">
  <label>{{ __('Name arabic') }}</label>

    <input type="hidden" class="crud" value="insert" name="attribute[` + count + `][status]" id="">

     <select name="attribute[` + count + `][name_ar]"  required
        class="form-control add-select attribute_select">
        <option class="oreiginal-value" value="">إختار الخاصية</option>                        
        @foreach ($attributes as $attribute_value)
            <option
                value="{{ $attribute_value->id }}">
                {{ $attribute_value->name_ar }}
            </option>
        @endforeach
    </select>
</div>
</div>
</td>
<td>
<table class="table table-bordered">
<tr>
  <td class="text-center" colspan="3">
      <a class="btn btn-success add_option">
          <i class="fa fa-plus"></i>
      </a>
  </td>
</tr>
<tr>

  <td>
      <label>{{ __('Name arabic') }}</label>
            <select 
        class="form-control original_select_option_attribute" style="display:none">
        @foreach ($attribute_options as $attribute_option)
            <option class="original_option_attribute option_attribute" data-attributeid="{{ $attribute_option->attribute_id }}" 
                value="{{ $attribute_option->id }}">
                {{ $attribute_option->name_ar }}
            </option>
        @endforeach
    </select>

    <select 
        name="attribute[` + count + `][options][1][name_ar]"
        class="form-control add-select2 add_original_option_attribute" required >
        <option class="oreiginal-value" value="">إختار قيمة الخاصية</option>                        
        @foreach ($attribute_options as $attribute_option)
            <option class="option_attribute d-none" data-attributeid="{{ $attribute_option->attribute_id }}"
                value="{{ $attribute_option->id }}">
                {{ $attribute_option->name_ar }}
            </option>
        @endforeach
    </select>
        <input type="hidden" class="crud" value="insert" name="attribute[` + count + `][options][1][status]" id="">

    </td>
  <td>
      <label>{{ __('stock') }}</label>
      <input type="text" name="attribute[` + count + `][options][1][stock]" class="form-control" required>
  </td>

  <td style="vertical-align:middle">
      <a class="remove_row" style="color:red;cursor:pointer">
          <i class="fa fa-trash"></i>
      </a>
  </td>
</tr>
</table>

</td>
<td style="vertical-align:middle">
<a class="btn btn-danger remove_row">
<i class="fa fa-trash"></i>
</a>
</td>
</tr>
`).find('.add-select2').select2({
            tags: true,
            placeholder: "إختار قيمة الخاصية",
            allowClear: true,
            width: '100%',
            templateResult: function(state) {
                let $opt = $(state.element);
                if ($opt.hasClass("d-none")) {
                    return null;
                }
                return state.text;
            }
        });
        $('.add-select').select2({
            tags: true,
            placeholder: "إختار الخاصية",
            allowClear: true,
            width: '100%',
        });


    }

    $('body').on('change', '.attribute_select', function() {
        val = $(this).val();

        $this = $(this)
        select = $('.original_attribute_select')
        if (select.find('option[value=' + val + ']').length == 1)
            $this.siblings('.crud').val('update')
        else
            $this.siblings('.crud').val('insert')


        tr_parent = $(this).parents('tr')



        tr_parent.find('.original_select_option_attribute .original_option_attribute').hide()
        tr_parent.find('.original_select_option_attribute .original_option_attribute[data-attributeid="' + val +
            '"]').show()

        tr_parent.find('.original_select_option_attribute .original_option_attribute').addClass('d-none')
        tr_parent.find('.original_select_option_attribute .original_option_attribute[data-attributeid="' + val +
            '"]').removeClass('d-none')



        tr_parent.find('.add_original_option_attribute .option_attribute').remove();
        options = tr_parent.find('.original_select_option_attribute').html();
        tr_parent.find('.add_original_option_attribute').append(options)
        tr_parent.find('.add-select2').select2({
            //-^^^^^^^^--- update here
            tags: true,
            placeholder: "إختار قيمة الخاصية",
            allowClear: true,
            width: '100%',
            templateResult: function(state) {
                let $opt = $(state.element);
                if ($opt.hasClass("d-none")) {
                    return null;
                }
                return state.text;
            }
        });

    })
</script>
