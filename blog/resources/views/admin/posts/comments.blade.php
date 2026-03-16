@extends('admin.dashboard')

@section('content')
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

<b>{{ $comment->name }}</b>  
<br>
<small><i>{{$comment->updated_at->format('F d, Y')}} </i></small>
<br>

<p>{{ $comment->comment }}</p>
</div>
</div>

@endforeach


<hr>
<div class="card mb-2 m-4">

<div class="card-body m-4">
<h4 class="card-header mb-4 mt-2">Leave a reply</h4>

<form action="{{ route('comment.store') }}" method="POST">

@csrf

<input type="hidden" name="post_id" value="{{ $post->id }}">

<div class="d-flex justify-content-left  mt-5">
<input type="text" name="name" placeholder="Enter name" class="form-control mb-3 w-50 " required> 
<div class="d-flex mt-2 ms-3"><b>Name </b> </div><i class="d-flex mt-2 ms-3">( Required *)</i>
</div>


<div class="d-flex justify-content-left  ">
<input type="email" name="email" placeholder="Enter email" class="form-control mb-3  w-50" required>
<div class="d-flex mt-2 ms-3"><b>Mail </b> </div><i class="d-flex mt-2 ms-3">(will not be published) ( Required *)</i>
</div>

<div class="d-flex justify-content-left  ">
<input type="text" name="website" placeholder="Enter website" class="form-control mb-3 w-50" required>
<div class="d-flex mt-2 ms-3"><b>Website </b> </div><i class="d-flex mt-2 ms-3">( Required *)</i>
</div>

<textarea name="comment" class="form-control mb-5"></textarea>


<div class="back">
<button class="btn btn-success ">Submit Comment</button>
<div class=""><a href="/" class="btn btn-info"  role="button">Back to Main Page </a></div> 
</div>

</div>

</div>
</form>

@endsection
