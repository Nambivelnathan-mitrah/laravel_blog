<!DOCTYPE html>
<html>
<head>

<title>User Panel</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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



.content{
margin-left:30px;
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

.one:hover {
/* color: #5F9EA0;*/
color:#00BFFF;
/* color:#CCCCCC;*/
}

.one a:hover{
 color:#00BFFF;
  /*color:#CCCCCC;*/
}

.one a {
  text-decoration:none;
  color:black;
}
#two{
  color:#4169E1;
  text-decoration:none;
  font-weight:600;
  margin-left:10px;
}
.back{
display:flex;
justify-content:left;
align-items:center;
gap:30px;
}
</style>

</head>

<body>
    <div class="title">
    

      <div class="head">
            <div class="dropdown">

          <a href="/"> <img src="{{asset('image/mitrahlogo.png')}}" alt="Company Logo" class="logo-img"/></a>
      <!-- The header text -->
      <span class="logo-text">Mitrah Blog</span>

           </div>
    </div>

 
        <div class="#"><a href="/admin/login" class="btn btn-outline-info"  role="button">Login </a></div> 
     

    
</div>




<div class="content">

@yield('content')

</div>

</body>
</html>


