@extends('admin.dashboard')

@section('content')



<form method="POST" action="/admin/categories/{{$category->id}}">

@csrf
@method('PUT')
<div class="d-flex justify-content-center align-items-center" >
<div class="card mt-5 mb-3 w-50">

  <h5 class="card-header"><b>Edit Category</b></h5>
  <div class="card-body">

<div>
<label class="mb-3 mt-5"><b>Category Name</b></label>
<input type="text" name="name" class="form-control"
value="{{$category->name}}">
</div>



<div class="mb-5 ">
<label class="mb-3 mt-5"><b>Category Description</b></label>
<textarea type="text" name="description" class="form-control"
>{{$category->description}}</textarea>
</div>


<div class="mt-5">
<button class="btn btn-success" style="width:100%;">Update</button>
</div>

<div class="mt-2" ><a href="{{ route('categories.index') }}" class="btn btn-info w-100" role="button"> Back to Category</a></div>
</div>
</div>
</div>
</form>






@endsection
