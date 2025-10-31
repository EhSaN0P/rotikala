<?php
namespace classes;

use classes\Cart;
use classes\CartItems;
use classes\OrderItems;
use classes\Table;

class Orders extends Table {
    protected $data = [
        "id" => 0,
        "user_id" => 0,
        "total_price" => 0,
        "status" => "pending",
        "created_at" => "",
        "updated_at" => ""
    ];

    // ساخت سفارش جدید از روی cart
    public static function moveCartToOrder($user_id)
    {
        $conn = self::connect();

        // پیدا کردن cart
        $cart_id = Cart::findCartByUserId($user_id);
        if (!$cart_id) {
            self::disconnect();
            return false;
        }

        // گرفتن آیتم‌ها از cart_items
        $cartItems = CartItems::getAllItemsFromCart($cart_id);
        if (empty($cartItems)) {
            self::disconnect();
            return false;
        }

        // محاسبه قیمت کل
        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $totalPrice += $item["unit_price"] * $item["quantity"];
        }

        // ساخت رکورد در orders
        $created_at = time();
        $stmt = $conn->prepare("
            INSERT INTO orders (user_id, total_price, status, created_at, updated_at)
            VALUES (?, ?, 'pending', ?, ?)
        ");
        $stmt->execute([$user_id, $totalPrice, $created_at, $created_at]);
        $order_id = $conn->lastInsertId();

        // انتقال آیتم‌ها از cart_items به order_items
        foreach ($cartItems as $item) {
            $stmt2 = $conn->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, unit_price, choose1, choose2, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt2->execute([
                $order_id,
                $item["product_id"],
                $item["quantity"],
                $item["unit_price"],
                $item["choose1"] ?? "",
                $item["choose2"] ?? "",
                time()
            ]);
        }

        // حذف آیتم‌ها از cart_items بعد از انتقال
        $stmt3 = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ?");
        $stmt3->execute([$cart_id]);

        self::disconnect();
        return $order_id;
    }

    // دریافت سفارش‌ها بر اساس user_id
    public static function getOrdersByUser($user_id)
    {
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$user_id]);
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        self::disconnect();
        return $result;
    }
}
