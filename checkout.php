<?php
include "config.php";

$total = 0;
$detail_pesan = "";
$metode = "";

if(isset($_POST['metode'])){
    $metode = $_POST['metode'];
}

if(!empty($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $id => $qty){

        $id = intval($id);
        $data = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
        $d = mysqli_fetch_assoc($data);

        if($d){

            $subtotal = $d['price'] * $qty;
            $total += $subtotal;

            $detail_pesan .= 
            $d['name']."\n".
            "Qty: ".$qty."\n".
            "Harga: Rp ".number_format($d['price'])."\n".
            "Subtotal: Rp ".number_format($subtotal)."\n\n";
        }
    }
}

$wa = "6285786831721"; // GANTI NOMOR WA KAMU

$pesan = "Halo Admin, saya ingin checkout dengan detail berikut:\n\n".
$detail_pesan.
"Metode Pembayaran: ".$metode."\n".
"Total Pembayaran: Rp ".number_format($total);

$link = "https://wa.me/".$wa."?text=".urlencode($pesan);
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3 class="mb-4">Checkout</h3>

<?php if($total > 0){ ?>

<h4>Total: <span class="text-success">Rp <?= number_format($total) ?></span></h4>

<form method="post">

<label class="mt-3">Metode Pembayaran:</label>
<select name="metode" class="form-control mb-3" required>
<option value="">-- Pilih Pembayaran --</option>
<option value="DANA">DANA</option>
<option value="GoPay">GoPay</option>
<option value="QRIS">QRIS</option>
</select>

<button type="submit" class="btn btn-primary w-100 mb-3">
Proses Checkout
</button>

</form>

<?php if(!empty($metode)){ ?>

<a href="<?= $link ?>" class="btn btn-success w-100">
Konfirmasi via WhatsApp
</a>

<?php } ?>

<?php } else { ?>

<div class="alert alert-warning">
Keranjang kosong.
</div>

<?php } ?>

</div>
</body>
</html>
