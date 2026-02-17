<?php
include "config.php";

$cat = $_GET['cat'];
$data = mysqli_query($conn,"SELECT * FROM products WHERE category='$cat'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Produk <?= ucfirst($cat) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3 class="mb-4 text-capitalize">Produk <?= $cat ?></h3>

<div class="row">
<?php while($d=mysqli_fetch_array($data)) { ?>
<div class="col-md-3">
<div class="card shadow mb-4">
<img src="images/<?= $d['image'] ?>" class="card-img-top" style="height:200px;object-fit:cover;">
<div class="card-body text-center">
<h6><?= $d['name'] ?></h6>
<p>Rp <?= number_format($d['price']) ?></p>

<form action="add_to_cart.php" method="post">
<input type="hidden" name="id" value="<?= $d['id'] ?>">
<input type="number" name="qty" value="1" min="1" class="form-control mb-2">
<button class="btn btn-dark w-100">Tambah ke Keranjang</button>
</form>

</div>
</div>
</div>
<?php } ?>
</div>

<a href="cart.php" class="btn btn-success">🛒 Lihat Keranjang</a>

</div>
</body>
</html>
