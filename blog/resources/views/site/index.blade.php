@extends('site.dashboard1')
@section('content')

<div class="row">

<div class=" card col-8 mt-5">

@foreach($posts as $post)

<div class=" mb-1 mt-4" >
<a href="/post/{{$post->id}}" class="post-link">
<div class="one" >

<h4>{{$post->title}}</h4>

<p>{{ Str::limit($post->description,150) }}</p>


@foreach($post->categories as $cat)
 <span class="badge bg-secondary me-1">   {{ $cat->name }}</span>
 
@endforeach


<br>
<small>Posted on {{$post->created_at->format('F d, Y')}}</small>
</a>
</div>
</div>
<hr>
@endforeach

</div>


<div class="col-md-4">
<div class="card mb-3 mt-5">
<div class="card-header bg-dark text-white">
Categories
</div>

<ul class="list-group">
<form method="GET" action="">

@foreach($categories as $cat)

<li class="list-group-item">

<i class="fa fa-list me-3" ></i> 
<a style="text-decoration:none;" href="{{ route('category.posts', [
    'categories' => [$cat->id],  
    'month' => request('month'),
    'year' => request('year')
]) }}"

class="{{ in_array($cat->id, request('categories', [])) ? 'fw-bold text-primary' : '' }}">

{{ $cat->name }}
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

<i class="fa fa-calendar me-3"></i> 
<a style="text-decoration:none;"  href="{{ route('category.posts', [
    'categories' => request('categories'),
    'month' => $archive->month,
    'year' => $archive->year
]) }}" 


class="{{ request('month') == $archive->month && request('year') ==  $archive->year ? 'fw-bold text-primary' : '' }}">
    {{$archive->month}} {{$archive->year}}
</a>
</li>
@endforeach
</ul>

</div>
</form>
</div>

</div>

</div>
</div>
@endsection
