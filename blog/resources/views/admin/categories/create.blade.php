@extends('admin.dashboard')

@section('content')



<form method="POST" action="/admin/categories">

@csrf
<div class="d-flex justify-content-center align-items-center" >

<div class="card mb-3 mt-5 w-50">

  <h5 class="card-header"><b>Add Category</b></h5>
  <div class="card-body">


<div>

<label class="mb-3 mt-5"><b>Category Name </b> (Required*)</label>
<input type="text" name="name" class="form-control" required>

</div>



<div class="mb-3">

<label class="mb-3 mt-5"><b>Category Description</b> (Required*)</label>
<textarea name="description" class="form-control" required></textarea>


</div>



<button class="btn btn-success mt-5" style="width:100%;" >Save</button>




</div>
</div>
</div>
</form>

@endsection
