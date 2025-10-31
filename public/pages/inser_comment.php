<?php
require_once "../includes/includes2.php";
use classes\Comments;
use classes\CommentsContent;
session_start();
// بررسی ورود کاربر
if (empty($_SESSION['user_id'])) {
    die("برای ثبت دیدگاه باید وارد شوید.");
}

// گرفتن داده‌ها از فرم
var_dump($_POST);
$productId = isset($_POST['product_idForm']) ? (int)$_POST['product_idForm'] : 0;
$parentId  = isset($_POST['reply_to']) ? (int)$_POST['reply_to'] : 0;
$title     = isset($_POST['title']) ? trim($_POST['title']) : '';
$body      = isset($_POST['comment']) ? trim($_POST['comment']) : '';
$suggest   = isset($_POST['suggest']) ? $_POST['suggest'] : '';

// بررسی داده‌ها
if ($productId === 0 || $body === '') {
    die("داده‌های ارسالی معتبر نیستند.");
}

// اطلاعات کاربر
$userId  = $_SESSION['user_id'];
$ip      = $_SERVER['REMOTE_ADDR'] ?? '';
$browser = $_SERVER['HTTP_USER_AGENT'] ?? '';
$createdAt = date('Y-m-d H:i:s');

// ذخیره در جدول products_comments
$conn = Comments::connect();
try {
    $conn->beginTransaction();

    $sql = "INSERT INTO products_comments 
            (product_id, parent_id, allowed, created_at, user_id) 
            VALUES (:product_id, :parent_id, 1, :created_at, :user_id)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":product_id", $productId, PDO::PARAM_INT);
    $stmt->bindValue(":parent_id", $parentId, PDO::PARAM_INT);
    $stmt->bindValue(":created_at", $createdAt);
    $stmt->bindValue(":user_id", $userId, PDO::PARAM_INT);
    $stmt->execute();

    $commentId = $conn->lastInsertId();

    // ذخیره محتوا در products_comments_content
    $suggested = ($suggest === 'suggest-like') ? 1 : 0;
    $dislikes  = ($suggest === 'suggest-dislike') ? 1 : 0;

    $sqlContent = "INSERT INTO products_comments_content 
                   (comment_id, title, body, suggested, dislikes, ip, browser) 
                   VALUES (:comment_id, :title, :body, :suggested, :dislikes, :ip, :browser)";
    $stmtContent = $conn->prepare($sqlContent);
    $stmtContent->bindValue(":comment_id", $commentId, PDO::PARAM_INT);
    $stmtContent->bindValue(":title", $title);
    $stmtContent->bindValue(":body", $body);
    $stmtContent->bindValue(":suggested", $suggested, PDO::PARAM_INT);
    $stmtContent->bindValue(":dislikes", $dislikes, PDO::PARAM_INT);
    $stmtContent->bindValue(":ip", $ip);
    $stmtContent->bindValue(":browser", $browser);
    $stmtContent->execute();

    $conn->commit();

} catch (PDOException $e) {
    $conn->rollBack();
    die("خطا در ثبت دیدگاه: " . $e->getMessage());
}

Comments::disconnect();

// بازگشت به صفحه محصول
header("Location: product-detail.php?product_id=" . $productId);
exit;
