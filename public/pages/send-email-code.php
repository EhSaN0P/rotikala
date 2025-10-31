<?php
session_start();
require_once "../includes/includes2.php";

$data = json_decode(file_get_contents('php://input'), true);
$email = $data['email'] ?? '';

if (!$email) {
    echo json_encode(['success'=>false,'message'=>'ایمیل وارد نشده است']);
    exit;
}

// تولید کد ۴ رقمی
$code = rand(1000,9999);
$_SESSION['email_verification_code'] = $code;
$_SESSION['new_email'] = $email;

// ارسال ایمیل با فانکشن توی نمونه‌ات
$sent = SignInVerificationCode($email, $code);
if ($sent) {
    echo json_encode(['success'=>true,'message'=>'کد ارسال شد','code'=>$code]); // code فقط برای تست
} else {
    echo json_encode(['success'=>false,'message'=>'ارسال ایمیل موفق نبود']);
}
