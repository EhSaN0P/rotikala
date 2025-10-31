<?php

namespace classes;

use classes\Table;

class Cart extends Table
{
    protected $data = [
        "id" => 0,
        "user_id" => 0,
        "status" => "",          // مثلا active, completed, or canceled
        "total_price" => 0,
        "created_at" => "",
        "updated_at" => ""
    ];

    public static function findCartByUserId($user_id)
    {
        $conn = self::connect();
        $sql = "SELECT id FROM carts WHERE user_id = :user_id ORDER BY id DESC LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        self::disconnect();

        if ($row) {
            return $row['id'];
        }
        return null;
    }


    public static function insertNewToCart($user_id,$Product_id,$choose1,$choose2){
        $conn =self::connect();
       $sql = "SELECT * FROM carts WHERE user_id = :user_id";
       $stmt = $conn->prepare($sql);
       $stmt->bindParam(":user_id",$user_id);
       $stmt->execute();
       $row = $stmt->fetch(\PDO::FETCH_ASSOC);
       if ($row){

       }
       else{
           $created_at= time();
           $sql = "INSERT INTO carts(user_id,created_at,updated_at) VALUES(:user_id,:created_at,:updated_at)";
           $stmt = $conn->prepare($sql);
           $stmt->bindParam(':user_id',$user_id);
           $stmt->bindParam(':created_at',$created_at);
           $stmt->bindParam(':updated_at',$created_at);
           $stmt->execute();
       }
        self::disconnect();

        $cart_id = self::findCartByUserId($user_id);

        CartItems::addNewItemToCart($cart_id,$Product_id,$choose1,$choose2);
        Product::minusQuantity($Product_id,1);

        return true;
    }


    public static function getTotalItemsInCart($user_id){
        $conn = self::connect();
        $sql = "SELECT COUNT(*) AS total FROM carts WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        self::disconnect();
        return $row['total'];
    }


    public static function getAllItemsInCart($user_id)
    {
        $conn = self::connect();
        $sql = "SELECT * FROM carts WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        $cart_info = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        self::disconnect();
        $cart_id = Cart::findCartByUserId($user_id);

        CartItems::connect();
        $cart_more_info = CartItems::getAllItemsFromCart($cart_id);
        CartItems::disconnect();

        $info  = array(
            "cart_info" => $cart_info,
            "cart_more_info" => $cart_more_info
        );
        return $info;




    }




}
