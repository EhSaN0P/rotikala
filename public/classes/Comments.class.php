<?php
namespace classes;

require_once "../classes/Table.php";
use classes\Table;
use PDO;

class Comments extends Table
{
    protected $data = array(
        "id" => 0,
        "product_id" => 0,
        "parent_id" => 0,
        "allowed" => 0,
        "created_at" => "",
        "user_id" => 0,
        "likes_avg" => 0
    );

    public static function countParentComments($productId)
    {
        $conn = self::connect();
        $sql = "SELECT COUNT(*) FROM products_comments WHERE  product_id = :pid";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":pid", $productId, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }


    // گرفتن کامنت‌های اصلی با limit و offset داینامیک
    public static function getParentCommentsWithLimit($productId, $limit = 3, $offset = 0)
    {
        $conn = self::connect();
        $sql = "SELECT * FROM products_comments 
            WHERE parent_id = 0 AND product_id = :pid 
            ORDER BY id DESC 
            LIMIT :limit OFFSET :offset";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":pid", $productId, \PDO::PARAM_INT);
        $stmt->bindValue(":limit", $limit, \PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // گرفتن پاسخ‌ها
    public static function getRepliesByCommentId($commentId) {
        $conn = self::connect();
        $sql = "SELECT * FROM products_comments WHERE parent_id = :parent_id ORDER BY created_at ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(":parent_id", $commentId, PDO::PARAM_INT);
        $stmt->execute();
        $replies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        self::disconnect();
        return $replies;
    }

}