@extends('admin.dashboard')

@section('content')

<h3>All Categories</h3>

<a href="/admin/categories/create" class="btn btn-success mb-3 mt-5"><i class="fa fa-plus" aria-hidden="true"></i> Add New Category </a>

<table class="table table-bordered table-fixed">

<tr>

<th class="col-1">S.No</th>
<th class="col-1">Name</th>
<th class="col-6">Description</th>
<th class="col-1">Edit</th>
<th class="col-1">Delete</th>

</tr>

@foreach($categories as $category)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{$category->name}}</td>

<td>{{$category->description}}</td>
<td>
<a href="/admin/categories/{{$category->id}}/edit"
class="btn btn-sm btn-info">
Edit
</a>
</td>

<td>
<form action="/admin/categories/{{$category->id}}" method="POST">

@csrf
@method('DELETE')

<button class="btn btn-sm btn-danger">
Delete
</button>
</form>
</td>
</tr>

@endforeach

</table>


@endsection
