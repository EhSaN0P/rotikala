<?php
require_once "../includes/includes2.php";
session_start();



if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userData = Users::getUserDataById($_SESSION['user_id']);
if ($userData['role'] != 1) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت - روتی کالا</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">
    <!-- سایدبار -->
    <div class="w-64 bg-blue-800 text-white">
        <div class="p-4 border-b border-blue-700">
            <h1 class="text-xl font-bold">پنل مدیریت</h1>
            <p class="text-sm text-blue-200">روتی کالا</p>
        </div>

        <nav class="mt-6">
            <a href="?page=dashboard" class="block py-3 px-4 hover:bg-blue-700 <?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard') ? 'bg-blue-700' : '' ?>">
                <i class="fas fa-tachometer-alt ml-2"></i>
                داشبورد
            </a>
            <a href="?page=products&id=1" class="block py-3 px-4 hover:bg-blue-700 <?= (isset($_GET['page']) && $_GET['page'] == 'products') ? 'bg-blue-700' : '' ?>">
                <i class="fas fa-box ml-2"></i>
                مدیریت محصولات
            </a>
            <a href="?page=users" class="block py-3 px-4 hover:bg-blue-700 <?= (isset($_GET['page']) && $_GET['page'] == 'users') ? 'bg-blue-700' : '' ?>">
                <i class="fas fa-users ml-2"></i>
                مدیریت کاربران
            </a>
            <a href="?page=orders" class="block py-3 px-4 hover:bg-blue-700 <?= (isset($_GET['page']) && $_GET['page'] == 'orders') ? 'bg-blue-700' : '' ?>">
                <i class="fas fa-shopping-cart ml-2"></i>
                مدیریت سفارشات
            </a>
            <a href="index.php" class="block py-3 px-4 hover:bg-blue-700 mt-4 border-t border-blue-700">
                <i class="fas fa-home ml-2"></i>
                بازگشت به سایت
            </a>
        </nav>
    </div>

    <!-- محتوای اصلی -->
    <div class="flex-1">
        <!-- هدر -->
        <header class="bg-white shadow-sm p-4">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold">
                    <?php
                    $pageTitle = "داشبورد";
                    if (isset($_GET['page'])) {
                        switch ($_GET['page']) {
                            case 'products': $pageTitle = "مدیریت محصولات"; break;
                            case 'users': $pageTitle = "مدیریت کاربران"; break;
                            case 'orders': $pageTitle = "مدیریت سفارشات"; break;
                            case 'add_product': $pageTitle = "افزودن محصول"; break;
                            case 'edit_product': $pageTitle = "ویرایش محصول"; break;
                        }
                    }
                    echo $pageTitle;
                    ?>
                </h2>
                <div class="flex items-center space-x-4 space-x-reverse">
                    <span>خوش آمدید، <?= $userData['first_name'] ?></span>

                </div>
            </div>
        </header>

        <!-- محتوا -->
        <main class="p-6">
            <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

            switch ($page) {
                case 'dashboard':
                    include 'admin_dashboard.php';
                    break;
                case 'products':
                    include 'products.php';
                    break;
                case 'users':
                    include 'users.php';
                    break;
                case 'orders':
                    include 'orders.php';
                    break;
                case 'add_product':
                    include 'add_product.php';
                    break;
                case 'edit_product':
                    include 'edit_product.php';
                    break;
                default:
                    include 'dashboard.php';
            }
            ?>
        </main>
    </div>
</div>

<script>
    // اسکریپت برای confirm حذف
    function confirmDelete(item, id) {
        if (confirm(`آیا از حذف ${item} با شناسه ${id} مطمئن هستید؟`)) {
            window.location.href = `?action=delete&type=${item}&id=${id}`;
        }
    }
</script>
</body>
</html>