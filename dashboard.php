<?php
include "config.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Selamat Datang, <?= $_SESSION['user']['name']; ?> 👋</h2>

<p>Email: <?= $_SESSION['user']['email']; ?></p>

<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

</body>
</html>
