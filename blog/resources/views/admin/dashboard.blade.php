<!DOCTYPE html>
<html>
<head>

<title>Admin Panel</title>

<!--<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">-->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!--   
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


-->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/css/bootstrap-select.min.css" integrity="sha512-mR/b5Y7FRsKqrYZou7uysnOdCIJib/7r5QeJMFvLNHNhtye3xJp1TdJVPLtetkukFn227nKpXD9OjUc09lx97Q==" crossorigin="anonymous"
  referrerpolicy="no-referrer" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/js/bootstrap-select.min.js" integrity="sha512-FHZVRMUW9FsXobt+ONiix6Z0tIkxvQfxtCSirkKc5Sb4TKHmqq1dZa8DphF0XqKb3ldLu/wgMa8mT6uXiLlRlw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>



    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/select/3.1.3/js/dataTables.select.js"></script>
<script src="https://cdn.datatables.net/select/3.1.3/js/select.bootstrap5.js"></script>


<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins', sans-serif;
}

body{
background:#f5f5f5;
}

.sidebar{
width:220px;
height:100%;
background:#2c3e50;
position:fixed;
color:white;
}

.sidebar a{
display:block;
padding:18px;
color:white;
text-decoration:none;
margin-bottom:40px;
}

.sidebar i{
  margin-left:20px;
}

.sidebar a:hover{
background:#1abc9c;
}

.content{
margin-left:230px;
padding:20px;
}

.title{
display:flex;
justify-content:space-between;
align-items:center;
background:#2c3e50;
padding:40px;
color:#fff;
height:10vh;  
position:sticky;  
top: 0;
z-index: 999;
}

.title a{
color:#fff;
text-decoration:none;
}

.logout{
display:flex;
justify-content:space-between;
align-items:center;
gap:30px;
}

.head{
display:flex;
justify-content:space-between;
align-items:center;
gap:30px;
}

.dropdown {
position: relative;
display: inline-block;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo-img {
width: 40px; 
height: auto; 
margin-right: 10px; 
}

.logo-text {
font-size: 1.5em; 
font-weight: bold;
}

.logout_div{
background:#1abc9c;
padding:5px;
border-radius:10px;
}

.logout_div a{
color:#2c3e50;
}
.site_div{
background:#1abc9c;
padding:5px;
border-radius:10px;
}

.comment{
display:flex;
justify-content:space-between;
align-items:center;
}
</style>
</head>
<body>
    <div class="title">
      <div class="head">
          <div class="dropdown">
           <img src="{{asset('image/mitrahlogo.png')}}" alt="Company Logo" class="logo-img"/>
           <span class="logo-text">Mitrah Blog</span>
          </div>
      </div>

    <div class="logout">
        <div class=""><a href="login" class="btn btn-outline-warning"  role="button">Logout </a></div> 
        <div class=""><a href="/user/login" class="btn btn-outline-info" role="button"> View the Site</a></div>
    </div>
</div>

<div class="sidebar">
<h4 class="text-center mt-5"></h4>

<a href="/admin/overview">
<i class="fa fa-home"></i> Overview
</a>

<a href="/admin/posts">
<i class="fa fa-file"></i> Posts
</a>

<a href="/admin/categories">
<i class="fa fa-list"></i> Categories
</a>

<a href="/admin/login">
<i class="fa fa-sign-out"></i> Logout
</a>
</div>

<div class="content">
@yield('content')
</div>
</body>
</html>