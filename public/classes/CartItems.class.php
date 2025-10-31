<?php

namespace classes;

use classes\Table;

class CartItems extends Table
{
    protected $data = [
        "id" => 0,
        "cart_id" => 0,
        "product_id" => 0,
        "quantity" => 0,
        "price" => 0,
        "created_at" => "",
        "updated_at" => ""
    ];


    public static function addNewItemToCart($cart_id, $product_id,$choose1,$choose2){
        $conn = self::connect();
        $created_at = time();
        $quantity = 1;

        $pr = Product::getProductById($product_id);
        $prPrice = $pr["price"];
        $prDiscount = $pr["discount_percent"];
        //pr quantity minus

        $finalPrice = $prDiscount/100 * $prPrice;
        $finalPrice= ($prPrice - $finalPrice)*$quantity;




        $sql = "INSERT INTO cart_items (cart_id,product_id,quantity,created_at,choose1,choose2,unit_price) VALUES (?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(1, $cart_id);
        $stmt->bindParam(2, $product_id);
        $stmt->bindParam(3, $quantity);
        $stmt->bindParam(4, $created_at);
        $stmt->bindParam(5, $choose1);
        $stmt->bindParam(6, $choose2);
        $stmt->bindParam(7, $finalPrice);
        $stmt->execute();
        self::disconnect();
        return true;

    }


    public static function getAllItemsFromCart($cart_id)
    {

        $conn = self::connect();
        $sql = "SELECT * FROM cart_items WHERE cart_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(1, $cart_id);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);

    }


    public static function removeItemFromCart($cart_id){
        $conn = self::connect();
        $sql = "DELETE FROM cart_items WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(1, $cart_id);
        $stmt->execute();
        self::disconnect();
        return true;
    }

    public static function removeAllItemsFromCart(){
        $conn = self::connect();
        $sql = "DELETE FROM cart_items ";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        self::disconnect();
        return true;

    }

}
