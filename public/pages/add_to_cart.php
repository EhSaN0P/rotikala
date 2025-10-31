<?php

use classes\Cart;

$product_id ="";
$choose1 ="";
$choose2 ="";

$i = 0;
foreach ($_POST as $key => $value) {
    $i++;
    if ($i === 1) { // خونه‌ی سوم
        $product_id = $value;
    }if ($i === 2) { // خونه‌ی سوم
        $choose1 = $value;
    }if ($i === 3) { // خونه‌ی سوم
        $choose2 = $value;
    }
}

require_once "../includes/includes2.php";
session_start();

Cart::connect();
Cart::insertNewToCart($_SESSION["user_id"],$product_id,$choose1,$choose2);
Cart::disconnect();

header("location:product-detail.php?product_id={$product_id}");



