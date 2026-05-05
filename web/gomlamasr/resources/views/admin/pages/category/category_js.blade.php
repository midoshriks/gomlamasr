<script>
        function delete_category(id)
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
          $('#image').val('');
          $('#view_image').html('');
          $('#parent_id').val(0);
          $('input').removeClass('error');
          $('label.error').hide();
          $('#category_form').attr('action','{{route("categories.store")}}');
          $('#category_modal').modal('show');
        }
        
        function edit_modal(category)
        {
          category=JSON.parse(category);
          $('#action').html('@method("put")');
          $('#category_form').attr('action','{{url("admin/categories/")}}'+'/'+category.id);
          //get category
          $('#name_ar').val(category.name_ar);
          $('#name_en').val(category.name_en);
          //upload image
          if(category.image!=null)
          $('#view_image').html(`<img src="{{url('uploads/categories/')}}`+`/`+category.image.name+`" style="width:50px;height:50px">`);
          //
          $('#parent_id').val(category.parent_id);
          $('input').removeClass('error');
          $('label.error').hide();
          //show modal
          $('#category_modal').modal('show');
        }
        
          $(document).ready(function(){
              href=window.location.href.split('/')[4];
              console.log(href);
              $('ul a').each(function(){
                  segment=$(this).attr('href').split('/')[4];
                  if(segment==href)
                  {
                    $(this).parent().addClass('active');
                  }
              });
          });

          function change_status(id)
          {
            $.ajax({
              url:`{{url('admin/categories/changeStatus/')}}`+`/`+id,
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
            $('#parent_id').val(id);
            $('input').removeClass('error');
            $('label.error').hide();
            $('#category_form').attr('action','{{route("categories.store")}}');
            $('#category_modal').modal('show');
          }

          $('#category_form').validate({
            rules:{
              name_ar:{
                required:true,
              },
              name_en:{
                required:true,
              },
              image:{
                accept:"jpg,png,jpeg,gif",
              }
            }
          })
        

  
</script>
        