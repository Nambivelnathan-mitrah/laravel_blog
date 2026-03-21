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

<input type="text" name="title" class="form-control" value="{{$post->title}}">

<div>
<label class="mb-3 mt-5 "><b>Content</b></label>
<textarea name="description"
class="form-control" >{{$post->description}}</textarea>
</div>

<div>
<label class="mb-3 mt-5 "><b>Category</b></label>
<select  name="categories[]"   class="selectpicker form-control"  id="categorySelect" multiple aria-label="size 3 select example">
@foreach($categories as $category)

<option  value="{{$category->id}}"
   @if(isset($post) && $post->categories->contains($category->id)) selected @endif>
{{$category->name}}
</option>

@endforeach
</select>
</div>

<div class="mb-5 mt-3">
<label class="mb-3 mt-5"><b>Add New Category</b> </label>
<input type="text" id="newCategoryName" placeholder="New Category" class="form-control">
<button type="button" id="addCategoryBtn" class="btn btn-secondary mt-3">
Add Category
</button>
</div>
</div>


<div class="edit">
<button class="btn btn-success mt-5 w-100" >Update</button>
<div class="w-100 mt-3" ><a href="{{ route('posts.index') }}" class="btn btn-info w-100" role="button"> Back </a></div>
</div>

</div>
</div>
</div>
</form>

<script>
  $(document).ready(function(){
$('#addCategoryBtn').click(function(){
  var name = $('#newCategoryName').val();
    $.ajax({
      url: "{{ route('category.ajax.store') }}",
      type: "POST",
      data: {
            name: name,
            _token: "{{ csrf_token() }}"
        },
      success: function(response){
      console.log(response);
        $('#categorySelect').empty();
     
        $.each(response.items, function(key, value) {
          $('#categorySelect').append('<option value="' + key + '">' + value + '</option>');
      });

       $('#categorySelect').selectpicker('destroy');
    $('#categorySelect').selectpicker();
  $('#newCategoryName').val('');
        }
    });
});

   });

</script>

@endsection



