<?php
$userData = Users::getUserDataById($_SESSION['user_id']);
?>

<div>
    <button
            class=" "
            data-dropdown-toggle="dropdownAccountDesktop"
            id="dropdownDefaultButton"
            type="button"
    >
        <svg class="h-6 w-6">
            <use xlink:href="#user" />
        </svg>
    </button>

    <div
            class="z-10 ml-5! hidden w-60 overflow-hidden rounded-lg border-t-2 border-t-primary bg-muted"
            id="dropdownAccountDesktop"
    >
        <ul class="space-y-1 p-2">
            <?php if ($userData['role'] == 1): ?>
                <!-- لینک پنل ادمین برای کاربران با رول 1 -->
                <li>
                    <a
                            class="flex items-center justify-between gap-x-2 rounded-lg p-4 hover:text-primary dark:hover:text-emerald-400"
                            href="admin.php"
                    >
                        <span class="flex items-center gap-x-4">
                            <span class="min-w-fit">
                                <svg class="h-6 w-6 text-green-600">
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
                <li>
                    <div class="my-2 h-px w-full rounded-full bg-border"></div>
                </li>
            <?php else: ?>
                <li>
                    <a
                            class="flex items-center justify-between gap-x-2 rounded-lg p-4 hover:text-primary dark:hover:text-emerald-400"
                            href="profile-dashboard.php"
                    >
                        <span class="flex items-center gap-x-4">
                            <span class="min-w-fit">
                                <img
                                        alt="profile"
                                        class="h-8 w-8 rounded-full"
                                        src="<?= $userData['avatar_url']; ?>"
                                />
                            </span>
                            <span class="line-clamp-1">
                                <?= htmlspecialchars($userData['first_name']); ?>
                            </span>
                        </span>
                        <span>
                            <svg class="h-6 w-6">
                                <use xlink:href="#chevron-left" />
                            </svg>
                        </span>
                    </a>
                </li>

                <li>
                    <a
                            class="flex items-center justify-between rounded-lg p-4 hover:text-primary dark:hover:text-emerald-400"
                            href="profile-orders.php"
                    >
                        <span class="flex items-center gap-x-2">
                            <svg class="h-6 w-6">
                                <use xlink:href="#order" />
                            </svg>
                            <span> سفارش ها </span>
                        </span>
                    </a>
                </li>
                <li>
                    <a
                            class="flex items-center justify-between rounded-lg p-4 hover:text-primary dark:hover:text-emerald-400"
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
                <li>
                    <a
                            class="flex items-center justify-between rounded-lg p-4 hover:text-primary dark:hover:text-emerald-400"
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
                            >2</span
                            >
                        </span>
                    </a>
                </li>
                <li>
                    <div
                            class="my-2 h-px w-full rounded-full bg-border"
                    ></div>
                </li>
            <?php endif; ?>

            <li>
                <form
                        action=""
                        method="post"
                        class="flex items-center justify-between rounded-lg p-4 text-red-500 hover:bg-warning/10 dark:text-red-400 dark:hover:bg-red-400/10"
                >
                    <button type="submit" class="flex items-center gap-x-2" name="log_out_btn">
                        <svg class="h-6 w-6">
                            <use xlink:href="#exit" />
                        </svg>
                        <span> خروج </span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>