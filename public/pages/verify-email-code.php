<?php
session_start();
require_once "../includes/includes2.php";

$data = json_decode(file_get_contents('php://input'), true);
$code = $data['code'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    echo json_encode(['success'=>false,'message'=>'کاربر وارد نشده است']);
    exit;
}

if (!$code || !isset($_SESSION['email_verification_code'])) {
    echo json_encode(['success'=>false,'message'=>'کد وارد نشده یا منقضی شده']);
    exit;
}

// مقایسه کد
if ($code != $_SESSION['email_verification_code']) {
    echo json_encode(['success'=>false,'message'=>'کد اشتباه است']);
    exit;
}

// تغییر ایمیل
$newEmail = $_SESSION['new_email'];
$conn = Users::connect();
$stmt = $conn->prepare("UPDATE users SET email = ? WHERE id = ?");
$stmt->bindValue(1,$newEmail);
$stmt->bindValue(2,$userId);
$stmt->execute();
Users::disconnect();

// پاک کردن session
unset($_SESSION['email_verification_code']);
unset($_SESSION['new_email']);

echo json_encode(['success'=>true,'message'=>'ایمیل با موفقیت تغییر کرد']);
