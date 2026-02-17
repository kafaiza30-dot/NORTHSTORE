<?php
include "config.php";

$id     = intval($_POST['id']);
$action = $_POST['action'];

if(isset($_SESSION['cart'][$id])){

    if($action == "plus"){
        $_SESSION['cart'][$id]++;

    } elseif($action == "minus"){

        $_SESSION['cart'][$id]--;

        if($_SESSION['cart'][$id] <= 0){
            unset($_SESSION['cart'][$id]);
        }

    } elseif($action == "delete"){
        unset($_SESSION['cart'][$id]);
    }
}

echo "success";

