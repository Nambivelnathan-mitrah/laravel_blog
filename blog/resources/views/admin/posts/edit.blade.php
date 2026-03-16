@extends('admin.dashboard')

@section('content')



<form method="POST" action="/admin/posts/{{$post->id}}">

@csrf
@method('PUT')
<div class="d-flex justify-content-center align-items-center" >
<div class=" card mb-3 mt-5 w-50">


  <h5 class="card-header"><b>Edit Post</b></h5>
  <div class="card-body">

<label class="mb-3 mt-5"><b>Title</b></label>

<input type="text" name="title"
class="form-control"
value="{{$post->title}}">



<div >

<label class="mb-3 mt-5 "><b>Description</b></label>

<textarea name="description"
class="form-control" >{{$post->description}}</textarea>

</div>

<div >

<label class="mb-3 mt-5 "><b>Category</b></label>

<!--<select name="category_id" class="form-control " >-->

  
<select  name="category_id"   class="selectpicker" class="form-control" multiple aria-label="size 3 select example">

@foreach($categories as $category)

<option value="{{$category->id}}"
@if($post->category_id == $category->id) selected @endif>

{{$category->name}}

</option>

@endforeach

</select>

</div>



<!--<div>

<label class="mb-3 mt-5 "><b>Add Category</b></label>
<div class=""><a href="/admin/categories/create" class="btn btn-outline-warning"  role="button">Add Category </a></div> 
</div>-->

<div class="edit">

<button class="btn btn-success mt-5 w-100" >Update</button>
<div class="w-100 mt-3" ><a href="{{ route('posts.index') }}" class="btn btn-info w-100" role="button"> Back </a></div>

</div>

</div>
</div>
</div>
</form>

@endsection



