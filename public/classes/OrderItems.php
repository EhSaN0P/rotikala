<?php
namespace classes;

use classes\Table;

class OrderItems extends Table {
    protected $data = [
        "id" => 0,
        "order_id" => 0,
        "product_id" => 0,
        "quantity" => 0,
        "unit_price" => 0,
        "choose1" => "",
        "choose2" => "",
        "created_at" => ""
    ];

    public static function addItem($order_id, $product_id, $quantity, $unit_price, $choose1, $choose2) {
        $conn = self::connect();
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price, choose1, choose2, created_at)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$order_id, $product_id, $quantity, $unit_price, $choose1, $choose2, time()]);
        self::disconnect();
    }

    public static function getItemsByOrder($order_id) {
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$order_id]);
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        self::disconnect();
        return $result;
    }
}
