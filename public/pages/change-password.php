<?php
require_once "../includes/includes2.php";
session_start();

header('Content-Type: application/json');

$userId = $_SESSION['user_id'] ?? null;
$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$repeat = $_POST['repeat_password'] ?? '';

if (!$userId) {
    echo json_encode(["success" => false, "message" => "کاربر وارد نشده است"]);
    exit;
}

if (!$current || !$new || !$repeat) {
    echo json_encode(["success" => false, "message" => "تمام فیلدها باید پر شوند"]);
    exit;
}

if ($new !== $repeat) {
    echo json_encode(["success" => false, "message" => "پسوردها یکسان نیستند"]);
    exit;
}

$result = Users::changePassword($userId, $current, $new);
echo json_encode(["success" => $result['status'], "message" => $result['message']]);
