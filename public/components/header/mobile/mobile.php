<?php
// بررسی آیا کاربر ادمین است
$isAdmin = false;
if (isset($_SESSION['user_id'])) {
    $userData = Users::getUserDataById($_SESSION['user_id']);
    $isAdmin = ($userData && $userData['role'] == 1);
}
?>

<div>
    <div class="md:hidden">
        <!-- Top Section -->
        <div
                class="container relative z-30 flex h-16 items-center justify-between gap-x-4 bg-muted"
        >
            <!-- menu -->
            <button
                    aria-controls="mobile-menu-drawer-navigation"
                    class="cursor-pointer"
                    data-drawer-show="mobile-menu-drawer-navigation"
                    data-drawer-target="mobile-menu-drawer-navigation"
                    data-drawer-placement="right"
                    type="button"
            >
                <svg class="h-6 w-6">
                    <use xlink:href="#menu" />
                </svg>
            </button>

            <!-- logo -->
            <div>
                <a href="index.php">
                    <img
                            alt=""
                            class="h-6 w-full rounded-lg xs:h-10"
                            src="../assets/images/logo.svg"
                    />
                </a>
            </div>
            <div class="flex gap-x-4">
                <!--loggedIn-->
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <?php require_once "notLoggedIn.php"; ?>
                <?php else: ?>
                    <?php require_once "account.php"; ?>

                    <!-- فقط اگر کاربر ادمین نباشد، سبد خرید نمایش داده شود -->
                    <?php if(!$isAdmin): ?>
                        <?php require_once "basket.php"; ?>
                    <?php else: ?>
                        <!-- برای ادمین لینک پنل مدیریت نمایش داده شود -->
                        <a
                                href="admin.php"
                                class="flex items-center justify-center rounded-lg bg-green-600 p-2"
                        >
                            <svg class="h-5 w-5 text-white">
                                <use xlink:href="#settings" />
                            </svg>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
        <!-- Bottom Section -->
        <div
                class="absolute left-0 right-0 top-full z-20 bg-muted pb-4 transition-transform duration-300"
                id="mobile-header-bottom"
        >
            <div class="container">
                <?php require_once "search/search.php"; ?>
            </div>
        </div>
    </div>
</div>