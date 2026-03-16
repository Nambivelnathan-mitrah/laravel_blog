@extends('admin.dashboard')


@section('content')

<h2>Posts</h2>

<a href="/admin/posts/create" class="btn btn-success mb-3 mt-5"><i class="fa fa-plus" aria-hidden="true"></i>Add Post</a>

<table class="table table-bordered table-fixed">

<tr>

<th class="col-1">ID</th>
<th class="col-1">Title</th>
<th class="col-1">Category</th>
<th class="col-6">Description</th>
<th class="col-1">Comments</th>
<th class="col-1">Action</th>

</tr>

@foreach($posts as $post)

<tr>

<td>{{$post->id}}</td>

<td>{{$post->title}}</td>

<td>{{$post->category->name}}</td>

<td>{{$post->category->description}}</td>

<td>

<!--<a href="/admin/posts/{{$post->id}}">-->

<a href="{{ route('posts.comments',$post->id) }}">


<!--<a href="{{ route('comments.index',$post->id) }}">-->

{{$post->comments->count()}} Comments

</a>

</td>

<td>

<a href="/admin/posts/{{$post->id}}/edit"
class="btn btn-info">Edit</a>

<form action="/admin/posts/{{$post->id}}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection

