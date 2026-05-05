<script>
    Dropzone.autoDiscover = false;
    $(document).ready(function() {
        // $('.js-example-basic-multiple').select2();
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
            url: "{{ url('admin/product/uploadImages') }}",
            acceptedFiles: ".png,.jpg,.jpeg",
            autoDiscover: true,
            autoProcessQueue: true,
            parallelUploads: 1,
            addRemoveLinks: true,
            dictRemoveFile: 'Remove file',
            // previewsContainer: '#preview',
            previewsContainer: '.dropzone', //used for specifying the previews div
            clickable: true,
            dictFileTooBig: 'Image is larger than 16MB',
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            init: function() {
                thisDropzone = this;

                @if (isset($product))
                    @foreach ($product->images as $image)
                        var mockFile = {
                            name: '{{ $image->name }}',
                            size: '1234'
                        };

                        this.emit("addedfile", mockFile);
                        this.options.thumbnail.call(thisDropzone, mockFile,
                            `{{ url('uploads/products/') }}` + `/` + `{{ $image->name }}`);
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
            width: '100%'
        });

        $('#category').change(function() {
            id = $(this).val();
            $.ajax({
                url: `{{ url('admin/categories/getSubcategoies') }}` + `/` + id,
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
            $('#merchant').val('{{ $product->merchant_id }}').trigger('change');
            $(document).ajaxStop(function() {
                $('#subcategory').val('{{ $product->subcategory_id }}');
            });
        @endif

        $(document).on('click', '.remove_row', function() {
            $(this).parent().parent().remove();
        });

        $(document).on('click', '.add_option', function() {
            count = $(this).parent().parent().parent().parent().parent().parent().attr('count');
            options++;
            $(this).parent().parent().parent().append(`
             <tr>
                  <td>
                     <label>{{ __('Name english') }}</label>
                      <input type="text" name="attribute[` + count + `][options][` + options + `][name_en]" class="form-control" value="" required>
                  </td>
                  <td>
                      <label>{{ __('Name arabic') }}</label>
                      <input type="text" name="attribute[` + count + `][options][` + options + `][name_ar]" class="form-control" value="" required>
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
          `);

        });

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
        count++;
        options++;
        $('.attributes_table_body').append(`
  <tr style="text-align:left" count="` + count + `">
      <td>
          <div class="row">
              <div class="col-md-6">
                  <label>{{ __('Name english') }}</label>
                  <input type="text" name="attribute[` + count + `][name_en]" class="form-control" value="" required>
              </div>
              <div class="col-md-6">
                  <label>{{ __('Name arabic') }}</label>
                  <input type="text" name="attribute[` + count + `][name_ar]" class="form-control" value="" required>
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
                      <label>{{ __('Name english') }}</label>
                      <input type="text" name="attribute[` + count + `][options][` + options + `][name_en]" class="form-control" required>
                  </td>
                  <td>
                      <label>{{ __('Name arabic') }}</label>
                      <input  type="text" name="attribute[` + count + `][options][` + options + `][name_ar]" class="form-control"  required>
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
          </table>

      </td>
      <td style="vertical-align:middle">
          <a class="btn btn-danger remove_row">
              <i class="fa fa-trash"></i>
          </a>
      </td>
  </tr>
  `);


    }
</script>
