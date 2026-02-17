<?php
include "config.php";

$id  = isset($_POST['id']) ? intval($_POST['id']) : 0;
$qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;

if($id <= 0){
    header("Location: category.php");
    exit;
}

if($qty < 1){
    $qty = 1;
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id] += $qty;
} else {
    $_SESSION['cart'][$id] = $qty;
}

header("Location: cart.php");
exit;
