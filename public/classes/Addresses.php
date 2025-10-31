<?php
namespace classes;

use classes\Table;
use PDO;

class Addresses extends Table {
    protected $data = [
        "id" => 0,
        "user_id" => 0,
        "province" => "",
        "city" => "",
        "postal_code" => "",
        "address" => "",
        "phone" => "",
        "created_at" => "",
        "updated_at" => ""
    ];

    // ✅ گرفتن همه آدرس‌های یک کاربر خاص
    public static function getAllByUser($userId) {
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM addresses WHERE user_id = :user_id ORDER BY id DESC");
        $stmt->bindValue(":user_id", $userId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        self::disconnect();
        return $result;
    }

    // ✅ گرفتن یک آدرس با id خاص
    public static function getById($id, $userId) {
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM addresses WHERE id = :id AND user_id = :user_id");
        $stmt->execute([
            ":id" => $id,
            ":user_id" => $userId
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        self::disconnect();
        return $result;
    }

    // ✅ ایجاد آدرس جدید
    public static function create($data) {
        $conn = self::connect();
        $stmt = $conn->prepare("INSERT INTO addresses (user_id, province, city, postal_code, address, phone, created_at, updated_at)
                                VALUES (:user_id, :province, :city, :postal_code, :address, :phone, NOW(), NOW())");
        $stmt->execute([
            ":user_id" => $data['user_id'],
            ":province" => $data['province'],
            ":city" => $data['city'],
            ":postal_code" => $data['postal_code'],
            ":address" => $data['address'],
            ":phone" => $data['phone']
        ]);
        self::disconnect();
        return $conn->lastInsertId();
    }

    // ✅ ویرایش آدرس
    public static function update($id, $data, $userId) {
        $conn = self::connect();
        $stmt = $conn->prepare("UPDATE addresses 
                                SET province = :province, city = :city, postal_code = :postal_code, address = :address, phone = :phone, updated_at = NOW() 
                                WHERE id = :id AND user_id = :user_id");
        $stmt->execute([
            ":province" => $data['province'],
            ":city" => $data['city'],
            ":postal_code" => $data['postal_code'],
            ":address" => $data['address'],
            ":phone" => $data['phone'],
            ":id" => $id,
            ":user_id" => $userId
        ]);
        self::disconnect();
    }

    // ✅ حذف آدرس
    public static function delete($id, $userId) {
        $conn = self::connect();
        $stmt = $conn->prepare("DELETE FROM addresses WHERE id = :id AND user_id = :user_id");
        $stmt->execute([
            ":id" => $id,
            ":user_id" => $userId
        ]);
        self::disconnect();
    }
}
