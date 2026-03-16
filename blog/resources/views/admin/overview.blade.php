
@extends('admin.dashboard')

@section('content')

<h2>Overview</h2>
<div class="d-flex justify-content-center  mt-5">
<div class="row">


<div class="col-md-2">
<div class="card bg-dark text-white "  style="width: 18rem;">
<div class="card-body">

    <h5 class="card-header text-align-center">Your Site Overview</h5>

<br>
<p>This Blog has:
  <ul class="bullet-list">
    <li>{{$posts}} Published Posts.</li>
      <li>{{$categories}}  Categories.</li>
      <li> {{$comments}} Comments.</li>
    </ul>
</div>
</div>
</div>

</div>
<br>
<!--
<a href="/admin/posts" class="btn btn-secondary">Manage Posts</a>

<a href="/admin/categories" class="btn btn-secondary">Manage Categories</a>
-->
@endsection
