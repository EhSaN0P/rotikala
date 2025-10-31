<?php
// بررسی آیا کاربر ادمین است
$isAdmin = false;
if (isset($_SESSION['user_id'])) {
    $userData = Users::getUserDataById($_SESSION['user_id']);
    $isAdmin = ($userData && $userData['role'] == 1);
}
?>


<div>
    <div class="hidden md:block">
        <!-- Top Section -->
        <div
            class="container relative z-30 flex max-w-[1680px] items-center justify-between gap-x-4 bg-muted py-4"
        >
            <!-- logo -->
            <div>
                <a href="index.php">
                    <img
                        alt=""
                        class="w-44 text-red-700"
                        src="../../assets/images/logo.svg"
                    />
                </a>
            </div>
            <!-- Search -->
            <?php require_once "search/search.php"; ?>
            <!-- Cart, Theme, Account -->
            <div class="flex gap-x-4">

                <?php
                if(!isset($_SESSION['user_id']) and empty($_SESSION)){
                    echo '
                     <a href="login.php">
                        <div class="flex h-8 cursor-pointer items-center justify-center rounded-lg border  px-4 text-sm font-medium  transition-colors duration-200 hover:bg-primary hover:text-white    dark:hover:bg-primary dark:hover:text-white">
                            ورود \ ثبت نام
                        </div>
                    </a>
                    ';

                }
                ?>

                <?php
                if(isset($_SESSION['user_id']) and !empty($_SESSION)){

                    require_once "account.php";
                }
                ?>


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


                <!-- Theme -->
                <div class="cursor-pointer" id="toggleThemeDesktop">
                    <div class="dark:hidden">
                        <svg class="h-6 w-6">
                            <use xlink:href="#moon" />
                        </svg>
                    </div>
                    <div class="hidden dark:block">
                        <svg class="h-6 w-6">
                            <use xlink:href="#sun" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div
            class="absolute left-0 right-0 top-full z-20 bg-muted shadow-xs transition-transform duration-300"
            data-onscrollclass="-translate-y-full"
        >
            <nav
                id="header-desktop-navbar"
                class="container relative flex max-w-[1680px] items-center gap-x-2"
            >
                   <ul class="group z-10" id="desktopMegamenuWrapper">
                            <div
                                class="relative flex cursor-pointer items-center gap-x-2 pb-2"
                            >
                                <div>
                                    <svg class="h-5 w-5">
                                        <use xlink:href="#menu"></use>
                                    </svg>
                                </div>
                                <div>دسته‌ بندی‌ ها</div>
                            </div>

                        <!-- Mega menu -->

                        <div class="absolute top-full w-full max-w-[1000px]">
                            <div class="relative rounded-b-lg bg-muted shadow-base" id="desktopMegamenu">
                                <?php require_once "mega_menu.php"; ?>

                   </ul>
                </ul>

            <!--lists of navbar desktop mode-->
                <?php require_once "list_items.php"; ?>

                <div
                    id="header-desktop-navbar-indicator"
                    class="absolute bottom-0 h-[0.15625rem] z-0 rounded-2xl end-0 transition-all duration-[350ms] w-0"
                ></div>
            </nav>
        </div>
    </div>
</div>
