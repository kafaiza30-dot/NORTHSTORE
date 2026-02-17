<?php
include "config.php";

if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users (name,email,password)
    VALUES ('$name','$email','$password')");

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
<div class="card shadow p-4" style="width:350px;">

<h4 class="text-center mb-3">Daftar Akun</h4>

<form method="post">
<input type="text" name="name" class="form-control mb-3" placeholder="Nama" required>
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button type="submit" name="register" class="btn btn-dark w-100">
Daftar
</button>
</form>

<div class="text-center mt-3">
Sudah punya akun? <a href="login.php">Login</a>
</div>

</div>
</div>
</body>
</html>
