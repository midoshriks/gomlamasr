<script src="https://cdn.tiny.cloud/1/8qmtzeafc7bi8sesbz1l9vj3x32nirascd8jel1q13flyefr/tinymce/7/tinymce.min.js"
    referrerpolicy="origin"></script>

<script>
    $(document).ready(function() {

        $('#page_form').validate();

        //text editor
        tinymce.init({
            selector: 'textarea',
            plugins: [
                'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image',
                'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks',
                'wordcount'
            ],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',
            mergetags_list: [{
                    value: 'First.Name',
                    title: 'First Name'
                },
                {
                    value: 'Email',
                    title: 'Email'
                },
            ],
            ai_request: (request, respondWith) => respondWith.string(() => Promise.reject(
                'See docs to implement AI Assistant')),
        });
    });

    function change_status(id) {
        $.ajax({
            type: "POST",
            url: "{{ url('admin/pages/change_status/') }}" + "/" + id,
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(data) {
                toastr_success('{{ trans('status changed successfully') }}');
            }
        });

    }

    function delete_page(id) {
        var confirm = window.confirm('{{ __('Are you sure to delete this record?') }}');

        if (confirm) {
            $('#delete-' + id).submit();
        } else {

            return false;
        }

    }
</script>
