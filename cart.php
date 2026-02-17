<?php
include "config.php";

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Keranjang Premium</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
body { background:#f3f4f6; }
.card-img { width:70px;height:70px;object-fit:cover;border-radius:10px; }
.qty-btn { width:30px;height:30px;padding:0; }
.cart-card { transition:0.3s; }
.cart-card:hover { transform:scale(1.01); }
</style>
</head>
<body>

<div class="container mt-5">
<h2 class="fw-bold mb-4">🛒 Keranjang Premium</h2>

<?php if(!empty($_SESSION['cart'])){ ?>

<div class="card shadow-sm cart-card">
<div class="card-body p-0">

<table class="table align-middle text-center mb-0">
<thead class="table-dark">
<tr>
<th>Produk</th>
<th>Harga</th>
<th>Qty</th>
<th>Total</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>

<?php foreach($_SESSION['cart'] as $id => $qty){

$id = intval($id);
$data = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$d = mysqli_fetch_assoc($data);

if($d){
$subtotal = $d['price'] * $qty;
$total += $subtotal;
?>

<tr id="row-<?= $id ?>">

<td class="text-start">
<div class="d-flex align-items-center gap-3">
<img src="images/<?= $d['image'] ?>" class="card-img">
<div class="fw-semibold"><?= $d['name'] ?></div>
</div>
</td>

<td>Rp <?= number_format($d['price']) ?></td>

<td>
<button class="btn btn-outline-danger btn-sm qty-btn minus" data-id="<?= $id ?>">-</button>
<span class="mx-2 fw-bold" id="qty-<?= $id ?>"><?= $qty ?></span>
<button class="btn btn-outline-success btn-sm qty-btn plus" data-id="<?= $id ?>">+</button>
</td>

<td class="fw-semibold">
Rp <span id="subtotal-<?= $id ?>"><?= number_format($subtotal) ?></span>
</td>

<td>
<button class="btn btn-outline-danger btn-sm delete" data-id="<?= $id ?>">
Hapus
</button>
</td>

</tr>

<?php } } ?>

</tbody>
</table>
</div>
</div>

<div class="text-end mt-4">
<h4>Total: <span class="text-success" id="grand-total">
Rp <?= number_format($total) ?>
</span></h4>

<a href="checkout.php" class="btn btn-success btn-lg px-4">
Checkout
</a>
</div>

<?php } else { ?>

<div class="alert alert-warning">Keranjang kosong.</div>

<?php } ?>

</div>

<script>
$(".plus, .minus, .delete").click(function(){

    let id = $(this).data("id");
    let action = "";

    if($(this).hasClass("plus")) action = "plus";
    if($(this).hasClass("minus")) action = "minus";
    if($(this).hasClass("delete")) action = "delete";

    $.post("update_cart_ajax.php", {id:id, action:action}, function(){
        location.reload();
    });
});
</script>

</body>
</html>
