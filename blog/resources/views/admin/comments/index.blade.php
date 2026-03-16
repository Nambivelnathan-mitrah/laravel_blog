@extends('admin.dashboard')
@section('content')






<h1 style="font-size:30px; margin-bottom:60px;">Comments for Post</h1>


<div class="card mb-2 m-4">

<div class="card-body">
<h3>{{ $post->title }}</h3>

<p>

{{ $post->description }}

</p>
</div>
</div>
<hr>

<h5  class=" mb-2 m-4">{{ $post->comments->count() }} Responses</h5>

@foreach($post->comments as $comment)



<div class="card mb-2 m-4">

<div class="card-body">

<b>{{ $comment->id }}</b><br>

<b>{{ $comment->email }}</b><br>
<small><i>{{$comment->updated_at->format('F d, Y')}} </i></small>
<br>
<b>{{ $comment->name }} Say's</b>  
<br>
<p> {{ $comment->comment }}</p>




<!--<a href="/admin/comments/{{$comment->id}}/edit"
class="btn btn-info">Edit</a>-->



<form method="POST" action="/admin/comments/{{$comment->id}}">

@csrf
@method('PUT')



<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal{{$comment->id}}">
 Edit
</button>

<button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{$comment->id}}">
Delete
</button>

<!-- Modal -->
<div class="modal fade" id="editModal{{$comment->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        
        <h1 class="modal-title fs-5" id="{{$comment->id}}">Edit Comment's</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
     




  <h5 class="card-header">

<div>{{ $post->title }}
</div>
</h5>
  <div class="card-body">

<div  class="mb-3 ">
<b>Name : </b>{{$comment->name}}
</div>


<div class="mb-3 mt-3 ">
<b>Email : </b>{{$comment->email}}
</div>


<div class="mb-3 mt-3">
<label class="mb-3 mt-3"><b>Update Your Comments</b></label>
<textarea type="text" name="comment" class="form-control" 
>{{$comment->comment}}</textarea>
</div>


<div style="display: flex; justify-content: flex-end; gap: 10px;">
<button class="btn btn-success" >Update</button>
<button type="button"  class="btn btn-secondary " data-bs-dismiss="modal">Close</button>

</div>
</div>
</div>
</div>
</form>




      </div>
    </div>


    
<form action="/admin/comments/{{$comment->id}}" method="POST" style="display:inline">

@csrf
@method('DELETE')



<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="deleteModal{{$comment->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        
        <h1 class="modal-title fs-5" id="{{$comment->id}}">Delete</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
     Do you want to Delete <b>{{$comment->name}}'s</b> Comment ??
</div>
  <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        
<button class="btn btn-danger ">Delete</button>
      </div>
</div>
</div>
</div>






</form>


  </div>

</div>
@endforeach

</div>
</div>

</div>

@endsection























