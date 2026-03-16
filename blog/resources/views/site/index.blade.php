@extends('site.dashboard1')

@section('content')

<div class="row">

<div class=" card col-md-8 mt-5">

@foreach($posts as $post)

<div class=" mb-1 mt-4" >

<div class="one" >

<h4><a href="/post/{{$post->id}}" class="post-link">{{$post->title}}</a></h4>

<p>{{ Str::limit($post->description,150) }}</p>

<span class="badge bg-secondary">{{$post->category->name}}</span>

<br>

<small>Posted on {{$post->created_at->format('F d, Y')}}</small>

<hr>

</div>
</div>

@endforeach

</div>

<div class="col-md-4">

<div class="card mb-3 mt-5">

<div class="card-header bg-dark text-white">

Categories

</div>

<ul class="list-group">

@foreach($categories as $category)

<li class="list-group-item">

<i class="fa fa-list"></i> <a href="/category/{{$category->id}}" id="two">

{{$category->name}}

</a>

</li>

@endforeach

</ul>

</div>

<div class="card mt-5">

<div class="card-header bg-dark text-white">

Archives

</div>

<ul class="list-group">

@foreach($archives as $archive)

<li class="list-group-item">

<i class="fa fa-calendar"></i> <a href="/archive/{{$archive->month}}/{{$archive->year}}" id="two">

{{$archive->month}} {{$archive->year}}

</a>

</li>

@endforeach

</ul>

</div>

</div>

</div>

@endsection
