<script>
    function delete_brand(id)
    {
      var confirm=window.confirm('{{__("Are you sure to delete this record?")}}');
      if(confirm)
      {
        $('#delete-'+id).submit();
      }
      else{
        return false;
      }
    
    }
    
    function create_modal()
    {
      $('#action').html('');
      $('#name_ar').val('');
      $('#name_en').val('');
      $('#category').val('').trigger('change');
      $('#image').val('');
      $('#view_image').html('');
      $('input').removeClass('error');
      $('label.error').hide();
      $('#brand_form').attr('action','{{route("brands.store")}}');
      $('#brand_modal').modal('show');
    }
    
    function edit_modal(brand)
    {
      brand=JSON.parse(brand);
      $('#action').html('@method("put")');
      $('#brand_form').attr('action','{{url("admin/brands/")}}'+'/'+brand.id);
      //get brand
      $('#name_ar').val(brand.name_ar);
      $('#name_en').val(brand.name_en);
      
      categories=[];
      
      for(i=0;i<brand.categories.length;i++)
      {
          categories.push(brand.categories[i]['id']);
      }

      $('#category').val(categories).trigger('change');

      if(brand.image!=null)
      $('#view_image').html(`<img src="{{url('uploads/brands/')}}`+`/`+brand.image.name+`" style="width:50px;height:50px">`);
      //categories
      html='';
      for(i=0;i<brand.categories.length;i++)
      {
       html+=`<div class="form-group">
          <div class="row">
             <div class="col-xs-3">
              </div>
             <div class="col-xs-7">
                <input type="hidden" class="category_id" name="category_id[]" value="`+brand.categories[i]['id']+`">
                <input type="text" class="form-control" value="`+brand.categories[i]['name']+`" readonly>
              </div>
              <div class="col-xs-2">
                  <a class="btn btn-sm btn-danger delete_category"><i class="fa fa-times"></i></a>
                </div>
          </div>
        </div>`;
      }
      $('#selected_categories').html(html);
    
      //remove previous validation errors
      $('input').removeClass('error');
      $('label.error').hide();
      //show modal
      $('#brand_modal').modal('show');
    }
    

      function change_status(id)
      {
        $.ajax({
          url:`{{url('admin/brands/changeStatus/')}}`+`/`+id,
          success:function()
          {
            toastr_success('{{ trans("status changed successfully") }}');
          }
        })
      }

      function create_modal_subcategory(id)
      {
        $('#action').html('');
        $('#name_ar').val('');
        $('#name_en').val('');
        $('input').removeClass('error');
        $('label.error').hide();
        $('#brand_form').attr('action','{{route("brands.store")}}');
        $('#brand_modal').modal('show');
      }

      $('#brand_form').validate({
        rules:{
          name_ar:{
            required:true,
          },
          name_en:{
            required:true,
          },
          image:{
            accept:"jpg,png,jpeg,gif",
          },
          category_id:{
            required:true,
          },
          subcategory_id:{
            required:true,
          }
        }
      });

      $('#category').select2({width:"100%"});
      $('#subcategory').select2({width:"100%"});


      // $('#category').change(function(){
      //     id=$(this).val();
      //     if(id!=null)
      //     {
      //       $.ajax({
      //             url:`{{url('admin/categories/getSubcategoies')}}`+`/`+id,
      //             success:function(data)
      //             {
      //                 console.log(data);
      //                 subcategories='<option disabled>{{trans("select subcategory")}}</option>';
      //                 for(i=0;i<data.length;i++)
      //                 {
      //                     subcategories+=`<option id="subcategory-`+data[i].id+`" value="`+data[i].id+`">`+data[i].name+`</option>`;
      //                 }
      //                 $('#subcategory').html(subcategories);
      //             }
      //     });

      //     }
          
      //   });

      $(document).on('click','.add_category',function(e){
        category=$('#category').select2('data')[0];
        selected=false;
        
         if(category!=null)
         {
          $('.category_id').each(function(){
            if($(this).val()==category.id)
            {
              selected=true;
            }
          });
           if(selected)
           {
              alert('{{__("category already selected")}}');
           }
           else{
            $('#selected_categories').append(`
            <div class="form-group">
            <div class="row">
                  <div class="col-xs-3">
                    </div>
                  <div class="col-xs-7">
                      <input type="hidden" class="form-control category_id" name="category_id[]" value="`+category['id']+`" readonly>
                      <input class="form-control" value="`+category['text']+`" readonly>
                    </div>
                    <div class="col-xs-2">
                        <a class="btn btn-sm btn-danger delete_category"><i class="fa fa-times"></i></a>
                      </div>
              </div></div>`);
              $('#category').val('').trigger('change');

           }
         
         }
         else{
           alert('{{__("Please select at least one")}}');
         }
      });

      $(document).on('click','.delete_category',function(e){
         $(this).parent().parent().remove();
      });

      


    </script>
    