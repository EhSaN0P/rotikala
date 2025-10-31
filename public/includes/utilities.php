<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require '../../vendor/autoload.php';

function sanitize($input){
    $lv1 = trim($input);
    $lv2 = strip_tags($lv1);
    $lv3 = htmlspecialchars($lv2);
    return $lv3;
}


function SignInVerificationCode($email, $code){

    $html = '
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>کد تایید ثبت نام</title>
</head>
<body style="margin:0;padding:0;background-color:#0f172a;font-family:tahoma,arial,sans-serif;direction:rtl;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0f172a;padding:40px 0;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:linear-gradient(145deg,#1e293b,#0f172a);border-radius:16px;overflow:hidden;border:1px solid #1e293b;">
                <tr>
                    <td style="padding:24px;text-align:center;background:linear-gradient(90deg,#7c3aed,#06b6d4);">
                        <h1 style="margin:0;font-size:22px;color:#fff;font-weight:bold;">our service</h1>
                        <p style="margin:6px 0 0;font-size:14px;color:rgba(255,255,255,0.85);">درخواست ثبت نام</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:30px;color:#e2e8f0;font-size:15px;line-height:1.8;text-align:right;">
                        <p style="margin:0 0 16px;">سلام کاربر عزیز،</p>
                        <p style="margin:0 0 16px;">ما درخواست شما برای ثبت نام را دریافت کردیم ،لطفا برای تایید ایمیل خود این کد را وارد نمایید و اگر این درخواست از طرف شما نبوده ان را نادیده بگیرید</p>
                        <div style="text-align:center;margin-bottom:24px;">
                            <span style="display:inline-block;padding:14px 20px;background-color:#1e293b;border:1px dashed #334155;border-radius:8px;color:#fff;font-size:20px;letter-spacing:1rem;font-weight:bold;">' . htmlspecialchars($code) . '</span>
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ehsanog13@gmail.com';
        $mail->Password = 'qeofsmkcrrontrjx';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('ehsanog13@gmail.com', "our service");
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'reset password';
        $mail->Body = $html;
        $mail->AltBody = "کد بازنشانی رمز عبور شما: $code";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("خطا در ارسال ایمیل: {$mail->ErrorInfo}");
        return false;
    }

}


function forgetPasswordCode($email, $code){

    $html = '
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>کد تایید برای ریست کردن پسورد</title>
</head>
<body style="margin:0;padding:0;background-color:#0f172a;font-family:tahoma,arial,sans-serif;direction:rtl;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0f172a;padding:40px 0;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:linear-gradient(145deg,#1e293b,#0f172a);border-radius:16px;overflow:hidden;border:1px solid #1e293b;">
                <tr>
                    <td style="padding:24px;text-align:center;background:linear-gradient(90deg,#7c3aed,#06b6d4);">
                        <h1 style="margin:0;font-size:22px;color:#fff;font-weight:bold;">our service</h1>
                        <p style="margin:6px 0 0;font-size:14px;color:rgba(255,255,255,0.85);">درخواست ریست کردن پسورد</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:30px;color:#e2e8f0;font-size:15px;line-height:1.8;text-align:right;">
                        <p style="margin:0 0 16px;">سلام کاربر عزیز،</p>
                        <p style="margin:0 0 16px;">ما درخواست شما برای ریست کردن پسورد را دریافت کردیم ،لطفا برای تایید ایمیل خود و تنظیم پسور جدید ابتدا این کد را وارد نمایید و اگر این درخواست از طرف شما نبوده ان را نادیده بگیرید</p>
                        <div style="text-align:center;margin-bottom:24px;">
                            <span style="display:inline-block;padding:14px 20px;background-color:#1e293b;border:1px dashed #334155;border-radius:8px;color:#fff;font-size:20px;letter-spacing:1rem;font-weight:bold;">' . htmlspecialchars($code) . '</span>
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ehsanog13@gmail.com';
        $mail->Password = 'qeofsmkcrrontrjx';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('ehsanog13@gmail.com', "our service");
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'reset password';
        $mail->Body = $html;
        $mail->AltBody = "کد بازنشانی رمز عبور شما: $code";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("خطا در ارسال ایمیل: {$mail->ErrorInfo}");
        return false;
    }

}


function jdate($format, $timestamp = null, $timezone = null)
{
    if ($timestamp === null) {
        $timestamp = time();
    }

    // اگر timestamp به صورت رشته است، تبدیل به عدد کنیم
    if (is_string($timestamp)) {
        $timestamp = strtotime($timestamp);
    }

    // اگر timestamp یونیکس نیست (مثل timestamp‌های دیتابیس)، تبدیل کنیم
    if ($timestamp > 10000000000) {
        $timestamp = floor($timestamp / 1000);
    }

    // تبدیل تاریخ میلادی به شمسی
    $gDate = getdate($timestamp);
    $jDate = gregorian_to_jalali($gDate['year'], $gDate['mon'], $gDate['mday']);

    list($jYear, $jMonth, $jDay) = $jDate;

    // جایگزینی فرمت
    $replacements = [
        'Y' => sprintf('%04d', $jYear),
        'y' => sprintf('%02d', $jYear % 100),
        'm' => sprintf('%02d', $jMonth),
        'd' => sprintf('%02d', $jDay),
        'H' => sprintf('%02d', $gDate['hours']),
        'i' => sprintf('%02d', $gDate['minutes']),
        's' => sprintf('%02d', $gDate['seconds'])
    ];

    $result = $format;
    foreach ($replacements as $from => $to) {
        $result = str_replace($from, $to, $result);
    }

    return $result;
}

/**
 * تبدیل تاریخ میلادی به شمسی
 */
function gregorian_to_jalali($g_y, $g_m, $g_d)
{
    $g_days_in_month = array(31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
    $j_days_in_month = array(31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29);

    $gy = $g_y - 1600;
    $gm = $g_m - 1;
    $gd = $g_d - 1;

    $g_day_no = 365 * $gy + floor(($gy + 3) / 4) - floor(($gy + 99) / 100) + floor(($gy + 399) / 400);

    for ($i = 0; $i < $gm; ++$i) {
        $g_day_no += $g_days_in_month[$i];
    }
    if ($gm > 1 && (($gy % 4 == 0 && $gy % 100 != 0) || ($gy % 400 == 0))) {
        $g_day_no++;
    }
    $g_day_no += $gd;

    $j_day_no = $g_day_no - 79;

    $j_np = floor($j_day_no / 12053);
    $j_day_no = $j_day_no % 12053;

    $jy = 979 + 33 * $j_np + 4 * floor($j_day_no / 1461);
    $j_day_no %= 1461;

    if ($j_day_no >= 366) {
        $jy += floor(($j_day_no - 1) / 365);
        $j_day_no = ($j_day_no - 1) % 365;
    }

    for ($i = 0; $i < 11 && $j_day_no >= $j_days_in_month[$i]; ++$i) {
        $j_day_no -= $j_days_in_month[$i];
    }
    $jm = $i + 1;
    $jd = $j_day_no + 1;

    return array($jy, $jm, $jd);
}

/**
 * تبدیل تاریخ شمسی به میلادی
 */
function jalali_to_gregorian($j_y, $j_m, $j_d)
{
    $g_days_in_month = array(31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
    $j_days_in_month = array(31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29);

    $jy = $j_y - 979;
    $jm = $j_m - 1;
    $jd = $j_d - 1;

    $j_day_no = 365 * $jy + floor($jy / 33) * 8 + floor(($jy % 33 + 3) / 4);
    for ($i = 0; $i < $jm; ++$i) {
        $j_day_no += $j_days_in_month[$i];
    }
    $j_day_no += $jd;

    $g_day_no = $j_day_no + 79;

    $gy = 1600 + 400 * floor($g_day_no / 146097);
    $g_day_no = $g_day_no % 146097;

    $leap = true;
    if ($g_day_no >= 36525) {
        $g_day_no--;
        $gy += 100 * floor($g_day_no / 36524);
        $g_day_no = $g_day_no % 36524;

        if ($g_day_no >= 365) {
            $g_day_no++;
        } else {
            $leap = false;
        }
    }

    $gy += 4 * floor($g_day_no / 1461);
    $g_day_no %= 1461;

    if ($g_day_no >= 366) {
        $leap = false;
        $g_day_no--;
        $gy += floor($g_day_no / 365);
        $g_day_no = $g_day_no % 365;
    }

    for ($i = 0; $g_day_no >= $g_days_in_month[$i] + ($i == 1 && $leap ? 1 : 0); $i++) {
        $g_day_no -= $g_days_in_month[$i] + ($i == 1 && $leap ? 1 : 0);
    }
    $gm = $i + 1;
    $gd = $g_day_no + 1;

    return array($gy, $gm, $gd);
}

// سایر توابع utilities...
