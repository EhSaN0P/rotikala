<?php
require_once "../includes/includes2.php";
use classes\Cart;
use classes\CartItems;

$url = "http://localhost:63342/rotikala/pages/checkout-cart.php";

\classes\CartItems::removeAllItemsFromCart();

header("Location: {$url}");




