@if($errors->any())
  <div class="row alert alert-danger text-center">
      <div class="col-lg-12 ">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
      </div>
  </div>
@endif