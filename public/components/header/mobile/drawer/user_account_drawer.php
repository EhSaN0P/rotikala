<?php
if (isset($_SESSION['user_id'])) {
    $userData = Users::getUserDataById($_SESSION['user_id']);
    $isAdmin = ($userData['id'] == 0 && $userData['role'] == 1);
}
?>

<div
        aria-labelledby="user-account-drawer-navigation-label"
        class="main-scroll fixed left-0 top-0 z-40 h-full w-80 -translate-x-full overflow-y-auto bg-muted p-4 pb-20 transition-transform duration-300"
        id="user-account-drawer-navigation"
        tabindex="-1"
>

    <div
            class="mb-6 flex items-center justify-between gap-x-4 border-b pb-5"
    >
        <!-- Close Button -->
        <button
                aria-controls="user-account-drawer-navigation"
                class=" "
                data-drawer-hide="user-account-drawer-navigation"
                type="button"
        >
            <svg class="h-5 w-5">
                <use xlink:href="#close" />
            </svg>

            <span class="sr-only">Close menu</span>
        </button>

        <h5 class="text-lg">حساب کاربری</h5>
    </div>


    <!--lists-->
    <div class="overflow-y-auto">
        <ul class="space-y-4">
            <?php if ($isAdmin): ?>
                <!-- منوی ادمین -->

                <!-- پنل مدیریت -->
                <li>
                    <a
                            class="flex items-center justify-between rounded-lg px-4 py-3 hover:text-primary"
                            href="admin.php"
                    >
                        <span class="flex items-center gap-x-4">
                            <span class="min-w-fit">
                                <svg class="h-10 w-10 text-green-600">
                                    <use xlink:href="#settings" />
                                </svg>
                            </span>
                            <span class="line-clamp-1">
                                پنل مدیریت
                            </span>
                        </span>
                        <span>
                            <svg class="h-6 w-6">
                                <use xlink:href="#chevron-left" />
                            </svg>
                        </span>
                    </a>
                </li>

                <!-- خط جداکننده -->
                <li>
                    <div class="my-2 h-px w-full rounded-full bg-border"></div>
                </li>

            <?php else: ?>
                <!-- منوی کاربر عادی -->

                <!--user dashboard-->
                <li>
                    <a
                            class="flex items-center justify-between rounded-lg px-4 py-3 hover:text-primary"
                            href="profile-dashboard.php"
                    >
                        <span class="flex items-center gap-x-4">
                            <span class="min-w-fit">
                                <img
                                        alt=""
                                        class="h-10 w-10 rounded-full"
                                        src="<?= htmlspecialchars($userData["avatar_url"] ?? '') ?>"
                                />
                            </span>
                            <span class="line-clamp-1">
                                <?= htmlspecialchars($userData["first_name"] ?? 'کاربر') ?>
                            </span>
                        </span>
                        <span>
                            <svg class="h-6 w-6">
                                <use xlink:href="#chevron-left" />
                            </svg>
                        </span>
                    </a>
                </li>
                <!--user dashboard-->

                <!--orders-->
                <li>
                    <a
                            class="flex items-center justify-between rounded-lg px-4 py-3 hover:text-primary"
                            href="profile-orders.php"
                    >
                        <span class="flex items-center gap-x-2">
                            <svg class="h-6 w-6">
                                <use xlink:href="#order" />
                            </svg>
                            <span> سفارش ها </span>
                        </span>
                        <span class="relative flex h-5 w-5">
                            <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary opacity-75"
                            ></span>
                            <span
                                    class="relative inline-flex h-5 w-5 items-center justify-center rounded-full bg-primary-btn text-sm text-white"
                            >
                                2
                            </span>
                        </span>
                    </a>
                </li>
                <!--orders-->

                <!--favorites-->
                <li>
                    <a
                            class="flex items-center justify-between rounded-lg px-4 py-3 hover:text-primary"
                            href="profile-favorite.php"
                    >
                        <span class="flex items-center gap-x-2">
                            <svg class="h-6 w-6">
                                <use xlink:href="#heart" />
                            </svg>
                            <span> علاقه‌مندی ها </span>
                        </span>
                    </a>
                </li>
                <!--favorites-->

                <!--notices-->
                <li>
                    <a
                            class="flex items-center justify-between rounded-lg px-4 py-3 hover:text-primary"
                            href="profile-notification.php"
                    >
                        <span class="flex items-center gap-x-2">
                            <svg class="h-6 w-6">
                                <use xlink:href="#notification" />
                            </svg>
                            <span> پیام ها </span>
                        </span>

                        <span class="relative flex h-5 w-5">
                            <span
                                    class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary opacity-75"
                            ></span>
                            <span
                                    class="relative inline-flex h-5 w-5 items-center justify-center rounded-full bg-primary-btn text-sm text-white"
                            >
                                2
                            </span>
                        </span>
                    </a>
                </li>
                <!--notices-->

            <?php endif; ?>

            <!--logout-->
            <li>
                <form action="" method="post"
                      class="flex items-center justify-between rounded-lg px-4 py-3 text-red-500 hover:bg-warning/10 dark:text-red-400 dark:hover:bg-red-400/10"
                >
                    <button type="submit" class="flex items-center gap-x-2" name="log_out_btn">
                        <svg class="h-6 w-6">
                            <use xlink:href="#exit" />
                        </svg>
                        <span> خروج </span>
                    </button>
                </form>
            </li>
            <!--logout-->
        </ul>
    </div>
    <!--lists-->
</div>