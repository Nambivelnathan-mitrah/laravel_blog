<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<style>
    body{
        font-family:sans-serif;
    }
    .main{
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
    }
    form{
        background:#fff;
        padding:50px 5%;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
        margin:auto;
    }
    h2{
        font-size:42px;
        font-weight:600;
        text-align:center;
        margin-bottom:80px;
    }
    label{
        font-size:18px;
        font-weight:600;
    }
    input{
        width:100%;
        padding:6px;
        font-size:15px;
        margin-top:10px;
        margin-bottom:10px;
        
    }
    .button{
        display:flex;
        justify-content:center;
        align-items:center;

    }
    button{
        padding:80px;
        font-size:18px;
        margin-top:50px;
        margin-bottom:50px;
    }
    p{
        font-size:18px;
        font-weight:600;
        margin-top:20px;
        margin-bottom:30px;
        text-align:center;
        color:red;
    }

.password-box {
    position: relative;
    width: 380px;
}

.password-box input {
    width: 100%;
    padding: 8px;
    padding-right: 3px;
    padding-left: 10px;
}

.password-box i {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    cursor: pointer;
    color: gray;
}

</style>
<script>
   
    function toggleLoginPassword() {
    var pass = document.getElementById("loginPassword");
    var icon = event.target;

    if (pass.type === "password") {
        pass.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        pass.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

</script>
</head>
<body>
<div class="main">

<form method="POST" action="">
    <h2>Admin Login</h2>
    @csrf
     
    <!-- Error Message -->
    @if(session('error'))
    <p style="color:red;">{{ session('error') }}</p>
    @endif

   <!-- <label>Username:</label><br>
    <input type="text" name="username" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required><br><br> -->

    <label>Email Address:</label><br>
    <input type="email" name="email" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required><br><br>
    

   <!-- <label>Password:</label><br>
    <input type="password" name="password" required><br><br>-->

    <label>Password:</label><br>
    <div class="password-box">
    <input type="password" id="loginPassword" name="password" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default" required>
    <i class="fa-solid fa-eye" onclick="toggleLoginPassword()"></i>
    </div>


    <div class="button">
    <button type="submit" class="btn btn-primary">Login</button>
    </div>

</form>
</div>
</body>
</html>




