@extends('admin.dashboard')
@section('content')

<h2>Overview</h2>
<div class="d-flex justify-content-center  mt-5">
<div class="row">


<div class="col-md-2 p-5">
<div class="card bg-dark text-white "  style="width: 20rem;">
<div class="card-body">

    <h5 class="card-header text-align-center mt-5" style="font-size:28px; ">Your Site <span style="color:#E07E2E;  font-weight:600;">Overview</span></h5>

<br>
<hr style="color:#0FFF50; " >
<div class="card-body p-4">
<p style="font-size:21px; margin-top:10px;">This Blog has:
  <ul class="bullet-list text-align-center mt-4 mb-5" style="font-size:20px;">
    <li><span style="color:#D72EE0; ">{{$posts}}</span> Published Posts.</li>
      <li><span style="color:#0FFF50; ">{{$categories}}</span>  Categories.</li>
      <li> <span style="color:#0FBFFF; ">{{$comments}}</span>  Comments.</li>
    </ul>
</div>
</div>
</div> 
</div>

</div>   
<br>

@endsection
