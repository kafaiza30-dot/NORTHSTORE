<?php
include "config.php";

if(isset($_POST['upload'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $desc = $_POST['description'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"images/".$image);

    mysqli_query($conn,"INSERT INTO products 
    VALUES('', '$name','$price','$category','$image','$desc','$stock')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>Tambah Produk</h3>

<form method="post" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Nama Produk" class="form-control mb-2">
<input type="number" name="price" placeholder="Harga" class="form-control mb-2">
<input type="number" name="stock" placeholder="Stock" class="form-control mb-2">

<select name="category" class="form-control mb-2">
<option value="men">Men</option>
<option value="woman">Woman</option>
<option value="kids">Kids</option>
</select>

<textarea name="description" placeholder="Deskripsi" class="form-control mb-2"></textarea>

<input type="file" name="image" class="form-control mb-2">

<button name="upload" class="btn btn-dark w-100">Upload Produk</button>

</form>
</div>
</body>
</html>
