@extends('admin.dashboard')

@section('content')



<form method="POST" action="/admin/posts">

@csrf
<div class="d-flex justify-content-center align-items-center" >
<div class="card mb-3 mt-5 w-50">

  <h5 class="card-header"><b>Add Post</b></h5>
  <div class="card-body">


<label class="mb-3 mt-3" ><b>Title</b> (Required*)</label>
<input type="text" name="title" class="form-control" required>



<div class="mb-3 mt-3" >

<label class="mb-3 mt-3"><b>Description</b> (Required*)</label>
<textarea name="description" class="form-control" required></textarea>

</div>


<div class="mb-3 mt-3">

<label class="mb-3 mt-3"><b>Category</b> </label>

<select name="category_id" class="form-control" multiple>


@foreach($categories as $category)

<option value="{{$category->id}}">
{{$category->name}}

</option>





@endforeach

</select>

</div>
<div class="back">
<button class="btn btn-success mt-5" style="width:100%;">Save</button>

</div>
</div>
</div>
</div>
</div>
</form>

@endsection




