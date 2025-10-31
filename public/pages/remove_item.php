<?php
require_once "../includes/includes2.php";
use classes\Cart;
use classes\CartItems;

$item_id = $_GET["item_id"];
$url = $_GET["url"];

\classes\CartItems::removeItemFromCart($item_id);

header("Location: {$url}");




