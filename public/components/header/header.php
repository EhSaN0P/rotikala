<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["log_out_btn"])){
        Login::LogOut($_SESSION["user_id"]);
        unset($_SESSION["user_id"]);
        unset($_SESSION);

    }
}

// Check if user is admin
$isAdmin = false;
if (isset($_SESSION['user_id'])) {
    $userData = Users::getUserDataById($_SESSION['user_id']);
    if ($userData && $userData['role'] == 1) {
        $isAdmin = true;
    }
}
?>
<header dir="rtl">
    <!-- Header -->
    <div class="fixed left-0 right-0 top-0 z-30 bg-muted">
        <!-- Header Desktop -->
        <?php require_once "desktop/desktop.php"; ?>
        <!-- Mobile Desktop -->
        <?php require_once "mobile/mobile.php"; ?>


    </div>

    <div
            class="fixed inset-0 z-20 hidden bg-black/40 backdrop-blur-md /40"
            id="header-overlay"
    ></div>
</header>

<!-- Header Mobile drawers -->
<div>
    <!-- Mobile Main Menu Drawer -->
    <?php require_once "mobile/drawer/main_menu_drawer.php" ?>

    <!-- Mobile User Account Drawer -->
    <?php require_once "mobile/drawer/user_account_drawer.php" ?>

    <!-- Mobile User Basket Drawer -->
    <?php if (!$isAdmin): ?>
        <?php require_once "mobile/drawer/user_basket_drawer.php" ?>
    <?php endif; ?>

</div>

<!-- Color Effect -->
<div
        class="fixed inset-x-0 top-1/3 mx-auto h-1/3 w-1/4 bg-primary/50 blur-[200px]"
></div>