@extends('admin.dashboard')

@section('content')

<form method="POST" action="/admin/comments/{{$comment->id}}">

@csrf
@method('PUT')
<div class="d-flex justify-content-center align-items-center" >
<div class="card mt-5 mb-3 w-50">

  <h5 class="card-header"><b>Edit Comment's</b></h5>
  <div class="card-body">

<div>
<label class="mb-3 mt-5"><b>Name</b></label>
<input type="text" name="name" class="form-control"
value="{{$comment->name}}">
</div>

<div class="mb-3 ">
<label class="mb-3 mt-5"><b>Email</b></label>
<input type="text" name="email" class="form-control" value="{{$comment->email}}"
></input>
</div>


<div class="mb-5 ">
<label class="mb-3 mt-5"><b>Comments</b></label>
<input type="text" name="comment" class="form-control" value="{{$comment->comment}}"
></input>
</div>


<div class="mt-5">
<button class="btn btn-success" style="width:100%;">Update</button>
</div>

</div>
</div>
</div>
</form>


@endsection
