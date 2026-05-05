<div class="col-md-12">
    <div class="box box-solid box-primary">
        <div class="box-header">
            <h4 class="">{{__('News')}}
                <button type="button" class="btn btn-sm btn-primary" id="add-news">
                    <i class="fa fa-plus"></i>{{__('Add')}}
                </button>
            </h4>

        </div>

        <div class="box-body">
            <div id="news-body">
                @if(isset($news))
                    @foreach($news as $new)

                        <div class="col-md-12">
                            <div class="form-group mb-3" id="input-group-{{$new->id}}">
                                <div class="col-md-6">
                                    <input type="text" name="news[{{$new->id}}][title_ar]" class="form-control" value="{{$new->title_ar}}" placeholder="إضافة شريط إخبارى بالعربى">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="news[{{$new->id}}][title_en]" class="form-control" value="{{$new->title_en}}" placeholder="إضافة شريط إخبارى بالانجليزى">
                                </div>
                                <div class="input-group-append">
                                    <button class="btn btn-danger remove-news" type="button" data-id="{{$new->id}}">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>
    </div>
</div>
@section('css')
    <style>
        #news-body .form-group{
            width: 100%;
            display: -webkit-inline-box;
        }
        .remove-news{
            margin-left: 5px;
            margin-right: 5px;
        }
    </style>
 @endsection
@section('account_scripts')
    <script>
        $(document).ready(function() {
            let inputCounter = 1; // Counter to keep track of the number of inputs
            // Function to add a new input field
            $('#add-news').on('click', function() {
                event.preventDefault();
                inputCounter++;
                let newInput = `
<div class="col-md-12">
            <div class="form-group mb-3" id="input-group-${inputCounter}">
<div class="col-md-6">
                <input type="text" name="news[${inputCounter}][title_ar]" class="form-control" placeholder="إضافة شريط إخبارى بالعربى">
</div>
<div class="col-md-6">
                <input type="text" name="news[${inputCounter}][title_en]" class="form-control" placeholder="إضافة شريط إخبارى بالانجليزى">
</div>
                <div class="input-group-append">
                    <button class="btn btn-danger remove-news" type="button" data-id="${inputCounter}">
                        <i class="fa fa-minus"></i>
                    </button>
                </div>
            </div>
</div>
        `;
                $('#news-body').append(newInput);
            });

            // Function to remove an input field
            $('#news-body').on('click', '.remove-news', function() {
                let id = $(this).data('id');
                $(`#input-group-${id}`).remove();
            });
        });
    </script>
@endsection
