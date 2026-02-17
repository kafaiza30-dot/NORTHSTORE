<?php
include 'config.php';

if(isset($_POST['upload'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"images/".$image);

    mysqli_query($conn,"INSERT INTO products VALUES('','$name','$price','$category','$image')");
}
?>

<link rel="stylesheet" href="style.css">
<div class="container">
<h2>Upload Produk</h2>

<form method="post" enctype="multipart/form-data">
<input type="text" name="name" placeholder="Nama Produk"><br><br>
<input type="number" name="price" placeholder="Harga"><br><br>

<select name="category">
<option value="men">Men</option>
<option value="woman">Woman</option>
<option value="kids">Kids</option>
</select><br><br>

<input type="file" name="image"><br><br>

<button name="upload" class="btn">Upload</button>
</form>
</div>
