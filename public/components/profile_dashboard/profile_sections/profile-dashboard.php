
<?php
$userData ="";
if (isset($_SESSION['user_id']) and !empty($_SESSION)) {
    $userData = Users::getUserDataById($_SESSION['user_id']);
}
else{
    header("location: index.php");
}
?>
<main class="grow bg-background pb-14 pt-36 xs:pt-36">
    <div class="container">
        <div class="grid grid-cols-12 gap-4">
            <!-- sidebar -->
            <div class="col-span-12 lg:col-span-3">
                <!-- Desktop sidebar -->
                <div
                    class="sticky top-32 hidden w-full overflow-hidden rounded-lg bg-muted shadow-base lg:block"
                >
                    <div
                        dir="ltr"
                        class="max-h-[calc(90vh_-_100px)] overflow-y-auto p-4 xl:p-6"
                    >
                        <div dir="rtl">
                            <!-- Head -->
                            <?php require_once"parts/head.php" ?>

                            <ul class="space-y-1">
                                <li>
                                    <a
                                        href="profile-dashboard.php"
                                        class="profile-menu profile-menu-active flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                                    >
                                        <div class="flex items-center gap-x-4">
                                            <svg class="h-6 w-6">
                                                <use xlink:href="#home" />
                                            </svg>
                                            <div>پیشخوان</div>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="./profile-orders.php"
                                        class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                                    >
                                        <div class="flex items-center gap-x-4">
                                            <svg class="h-6 w-6">
                                                <use xlink:href="#order" />
                                            </svg>
                                            <div>سفارش ها</div>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="./profile-favorite.php"
                                        class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                                    >
                                        <div class="flex items-center gap-x-4">
                                            <svg class="h-6 w-6">
                                                <use xlink:href="#heart" />
                                            </svg>
                                            <div>علاقه‌مندی ها</div>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="./profile-recent.php"
                                        class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                                    >
                                        <div class="flex items-center gap-x-4">
                                            <svg class="h-6 w-6">
                                                <use xlink:href="#recent" />
                                            </svg>
                                            <div>بازدید های اخیر</div>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="./profile-notification.php"
                                        class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                                    >
                                        <div class="flex items-center gap-x-4">
                                            <svg class="h-6 w-6">
                                                <use xlink:href="#notification" />
                                            </svg>
                                            <div>پیام ها</div>
                                        </div>
                                        <div
                                            class="flex h-6 w-6 items-center justify-center rounded-lg bg-primary text-sm font-bold text-white dark:bg-emerald-600"
                                        >
                                            10
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        href="./profile-address.php"
                                        class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                                    >
                                        <div class="flex items-center gap-x-4">
                                            <svg class="h-6 w-6">
                                                <use xlink:href="#address" />
                                            </svg>
                                            <div>آدرس ها</div>
                                        </div>
                                    </a>
                                </li>

                                <li>
                                    <a
                                        href="./profile-edit.php"
                                        class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                                    >
                                        <div class="flex items-center gap-x-4">
                                            <svg class="h-6 w-6">
                                                <use xlink:href="#user-setting" />
                                            </svg>
                                            <div>اطلاعات حساب کاربری</div>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a
                                        class="flex items-center justify-between rounded-lg p-4 text-red-500 hover:bg-warning/10 dark:text-red-400 dark:hover:bg-red-400/10"
                                        href="#"
                                    >
                                        <div class="flex items-center gap-x-2">
                                            <svg class="h-6 w-6">
                                                <use xlink:href="#exit"></use>
                                            </svg>
                                            <span> خروج </span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Mobile menu -->
                <?php require_once"parts/head_mobile.php" ?>

            </div>

            <!-- content -->
            <div class="col-span-12 lg:col-span-9">
                <div class="rounded-lg bg-muted p-5 shadow-base">
                    <!-- Title -->
                    <h1 class="relative mb-16 w-fit text-xl font-medium">
                        پیشخوان
                        <span
                            class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"
                        >
                  </span>
                    </h1>
                    <div class="mb-8">
                        <h2
                            class="mb-8 flex items-center gap-x-4 text-lg text-text/90"
                        >
                            <span class="h-2 w-2 rounded-full bg-primary"></span>
                            حساب کاربری
                        </h2>
                        <div class="grid grid-cols-2 gap-4 md:gap-6 xl:grid-cols-4">
                            <a
                                href="./profile-edit.php"
                                class="flex flex-col items-center gap-4 rounded-base bg-sky-500 p-2 dark:bg-sky-600 md:flex-row"
                            >
                                <div
                                    class="relative rounded-base bg-sky-600/50 p-2 dark:bg-sky-500/50"
                                >
                                    <svg class="h-8 w-8 text-white">
                                        <use xlink:href="#user-setting" />
                                    </svg>
                                </div>

                                <div class="text-sm font-medium text-white md:text-base">
                                    تکمیل مشخصات
                                </div>
                            </a>
                            <a
                                href="./profile-edit.php"
                                class="flex flex-col items-center gap-4 rounded-base bg-warning p-2 dark:bg-red-600 md:flex-row"
                            >
                                <div class="relative rounded-base bg-red-600/50 p-2 /50">
                                    <svg class="h-8 w-8 text-white">
                                        <use xlink:href="#password-lock" />
                                    </svg>
                                </div>

                                <div class="text-sm font-medium text-white md:text-base">
                                    ثبت کلمه عبور
                                </div>
                            </a>
                            <a
                                href="./profile-favorite.php"
                                class="flex flex-col items-center gap-4 rounded-base bg-rose-500 p-2 dark:bg-rose-600 md:flex-row"
                            >
                                <div
                                    class="relative rounded-base bg-rose-600/50 p-2 dark:bg-rose-500/50"
                                >
                                    <svg class="h-8 w-8 text-white">
                                        <use xlink:href="#heart" />
                                    </svg>
                                    <span
                                        class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-rose-600 text-sm font-medium text-white dark:bg-rose-500 md:hidden"
                                    >
                          6
                        </span>
                                </div>

                                <div
                                    class="flex items-center gap-x-2 text-sm font-medium text-white md:text-base"
                                >
                                    <span class="hidden md:block">5</span> علاقه مندی
                                </div>
                            </a>
                            <a
                                href="./profile-notification.php"
                                class="flex flex-col items-center gap-4 rounded-base bg-primary p-2 dark:bg-emerald-600 md:flex-row"
                            >
                                <div
                                    class="relative rounded-base bg-emerald-600/50 p-2 dark:bg-primary/50"
                                >
                                    <svg class="h-8 w-8 text-white">
                                        <use xlink:href="#notification" />
                                    </svg>
                                    <span
                                        class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-sm font-medium text-white dark:bg-primary md:hidden"
                                    >
                          6
                        </span>
                                </div>

                                <div
                                    class="flex items-center gap-x-2 text-sm font-medium text-white md:text-base"
                                >
                                    <span class="hidden md:block">5</span> اعلان جدید
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="mb-8">
                        <div
                            class="mb-8 flex flex-wrap items-center justify-between gap-4"
                        >
                            <h3 class="flex items-center gap-x-4 text-lg text-text/90">
                                <span class="h-2 w-2 rounded-full bg-primary"></span>
                                وضعیت سفارش های شما
                            </h3>
                            <a
                                class="btn-primary-nobg text-base"
                                href="./profile-orders.php"
                            >
                                مشاهده همه
                                <span>
                        <svg class="h-5 w-5 lg:h-6 lg:w-6">
                          <use xlink:href="#chevron-left"></use>
                        </svg>
                      </span>
                            </a>
                        </div>

                        <div class="grid grid-cols-2 gap-4 md:gap-6 xl:grid-cols-4">
                            <div
                                class="flex flex-col items-center gap-4 rounded-base bg-sky-500 p-2 dark:bg-sky-600 md:flex-row"
                            >
                                <div
                                    class="relative rounded-base bg-sky-600/50 p-2 dark:bg-sky-500/50"
                                >
                                    <svg class="h-10 w-10 text-white">
                                        <use xlink:href="#order-current" />
                                    </svg>
                                    <span
                                        class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-sky-600 text-sm font-medium text-white dark:bg-sky-500 md:hidden"
                                    >
                          6
                        </span>
                                </div>
                                <div class="flex flex-col gap-y-1">
                                    <div class="hidden font-medium text-white md:block">
                                        0 سفارش
                                    </div>
                                    <div class="text-white">فعلی</div>
                                </div>
                            </div>

                            <!-- item -->
                            <div
                                class="flex flex-col items-center gap-4 rounded-base bg-primary p-2 dark:bg-emerald-600 md:flex-row"
                            >
                                <div
                                    class="relative rounded-base bg-emerald-600/50 p-2 dark:bg-primary/50"
                                >
                                    <svg class="h-10 w-10 text-white">
                                        <use xlink:href="#order-delivered" />
                                    </svg>
                                    <span
                                        class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-sm font-medium text-white dark:bg-primary md:hidden"
                                    >
                          10
                        </span>
                                </div>
                                <div class="flex flex-col gap-y-1">
                                    <div class="hidden font-medium text-white md:block">
                                        0 سفارش
                                    </div>
                                    <div class="text-white">تحویل شده</div>
                                </div>
                            </div>

                            <!-- item -->
                            <div
                                class="flex flex-col items-center gap-4 rounded-base bg-warning p-2 dark:bg-red-400 md:flex-row"
                            >
                                <div class="relative rounded-base bg-red-400/50 p-2 /50">
                                    <svg class="h-10 w-10 text-white">
                                        <use xlink:href="#order-canceled" />
                                    </svg>
                                    <span
                                        class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-red-400 text-sm font-medium text-white md:hidden"
                                    >
                          3
                        </span>
                                </div>
                                <div class="flex flex-col gap-y-1">
                                    <div class="hidden font-medium text-white md:block">
                                        0 سفارش
                                    </div>
                                    <div class="text-white">لغو شده</div>
                                </div>
                            </div>

                            <!-- item -->
                            <div
                                class="flex flex-col items-center gap-4 rounded-base bg-yellow-500 p-2 dark:bg-yellow-600 md:flex-row"
                            >
                                <div
                                    class="relative rounded-base bg-yellow-600/50 p-2 dark:bg-yellow-500/50"
                                >
                                    <svg class="h-10 w-10 text-white">
                                        <use xlink:href="#order-returned" />
                                    </svg>
                                    <span
                                        class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-yellow-600 text-sm font-medium text-white dark:bg-yellow-500 md:hidden"
                                    >
                          0
                        </span>
                                </div>
                                <div class="flex flex-col gap-y-1">
                                    <div class="hidden font-medium text-white md:block">
                                        0 سفارش
                                    </div>
                                    <div class="text-white">مرجوع شده</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-8">
                        <div
                            class="mb-8 flex flex-wrap items-center justify-between gap-4"
                        >
                            <h3 class="flex items-center gap-x-4 text-lg text-text/90">
                                <span class="h-2 w-2 rounded-full bg-primary"></span>
                                سفارشات فعلی
                            </h3>
                        </div>
                        <div class="space-y-4">
                            <!-- order item -->
                            <div>
                                <a href="./profile-orders-detail-pending.php">
                                    <div class="rounded-lg border p-4 shadow-base">
                                        <!-- head -->

                                        <div class="flex items-center justify-between pb-6">
                                            <div
                                                class="flex items-center gap-x-2 text-yellow-500 dark:text-yellow-400"
                                            >
                                                <svg class="h-6 w-6">
                                                    <use xlink:href="#warning" />
                                                </svg>
                                                <p class="font-medium md:text-lg">
                                                    در انتظار پرداخت
                                                </p>
                                            </div>

                                            <svg class="h-6 w-6">
                                                <use xlink:href="#chevron-left" />
                                            </svg>
                                        </div>

                                        <!-- conent -->
                                        <div
                                            class="flex flex-col gap-6 lg:flex-row lg:justify-between xl:gap-16"
                                        >
                                            <div class="flex flex-col gap-4 md:flex-row">
                                                <div
                                                    class="flex items-center justify-between gap-x-2 md:justify-start"
                                                >
                                                    <div class="text-sm text-text/60 md:text-base">
                                                        زمان باقیمانده
                                                    </div>
                                                    <div
                                                        class="text-sm text-red-500 dark:text-red-400 md:text-base"
                                                    >
                                                        10 دقیقه
                                                    </div>
                                                </div>
                                                <div
                                                    class="flex items-center justify-between gap-x-2 md:justify-start"
                                                >
                                                    <div class="text-sm text-text/60 md:text-base">
                                                        شماره سفارش
                                                    </div>
                                                    <div class="text-sm text-text/90 md:text-base">
                                                        #102030
                                                    </div>
                                                </div>
                                                <div
                                                    class="flex items-center justify-between gap-x-2 md:justify-start"
                                                >
                                                    <div class="text-sm text-text/60 md:text-base">
                                                        مبلغ کل
                                                    </div>
                                                    <div class="text-primary">
                                  <span class="font-bold md:text-lg"
                                  >1,800,000</span
                                  >
                                                        <span class="text-sm md:text-base"
                                                        >تومان</span
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <!-- order item -->
                            <div class="rounded-lg border shadow-base">
                                <a href="./profile-orders-detail.php">
                                    <div class="p-4">
                                        <!-- head -->

                                        <div class="flex items-center justify-between pb-6">
                                            <div class="flex items-center gap-x-2 text-primary">
                                                <svg class="h-6 w-6">
                                                    <use xlink:href="#outline-check" />
                                                </svg>
                                                <p class="font-medium md:text-lg">پرداخت شده</p>
                                            </div>

                                            <svg class="h-6 w-6">
                                                <use xlink:href="#chevron-left" />
                                            </svg>
                                        </div>
                                        <!-- conent -->
                                        <div
                                            class="flex flex-col gap-6 xl:flex-row xl:justify-between xl:gap-16"
                                        >
                                            <div class="flex flex-col gap-4 md:flex-row">
                                                <div
                                                    class="flex items-center justify-between gap-x-2 md:justify-start"
                                                >
                                                    <div class="text-sm text-text/60 md:text-base">
                                                        شماره سفارش
                                                    </div>
                                                    <div class="text-sm text-text/90 md:text-base">
                                                        #102030
                                                    </div>
                                                </div>
                                                <div
                                                    class="flex items-center justify-between gap-x-2 md:justify-start"
                                                >
                                                    <div class="text-sm text-text/60 md:text-base">
                                                        مبلغ کل
                                                    </div>
                                                    <div class="text-primary">
                                  <span class="font-bold md:text-lg"
                                  >122,800,000</span
                                  >
                                                        <span class="text-sm md:text-base"
                                                        >تومان</span
                                                        >
                                                    </div>
                                                </div>
                                                <div
                                                    class="flex items-center justify-between gap-x-2 md:justify-start"
                                                >
                                                    <div class="text-sm text-text/60 md:text-base">
                                                        تاریخ
                                                    </div>
                                                    <div class="text-sm text-text/90 md:text-base">
                                                        03 / شهریور / 1402
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex grow flex-col gap-y-4">
                                                <!-- order status -->
                                                <div
                                                    class="flex items-center gap-x-2 text-yellow-500 dark:text-yellow-400"
                                                >
                                                    <svg class="h-5 w-5 md:h-6 md:w-6">
                                                        <use xlink:href="#order-pending" />
                                                    </svg>
                                                    <p class="text-sm font-medium md:text-base">
                                                        در انتظار تایید
                                                    </p>
                                                </div>
                                                <!-- order step -->

                                                <div
                                                    class="relative h-2 w-full rounded-full bg-background dark:bg-zinc-800"
                                                >
                                <span
                                    class="absolute inset-y-0 right-0 rounded-full bg-yellow-500 dark:bg-yellow-400"
                                    style="width: 25%"
                                ></span>
                                                </div>
                                                <!-- order date -->
                                                <div
                                                    class="flex items-center justify-between text-sm text-yellow-500 dark:text-yellow-400 md:text-base"
                                                >
                                                    <span> 11 / 06 / 1402 </span>
                                                    <span> ساعت 08 : 20 </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Mobile Profile Menu Drawer -->
<div
    aria-labelledby="profile-menu-drawer-navigation-label"
    class="fixed bottom-0 left-0 right-0 z-40 w-full translate-y-full rounded-t-3xl bg-muted transition-transform duration-300"
    id="profile-menu-drawer-navigation"
    tabindex="-1"
>
    <div
        class="flex items-center justify-between gap-x-4 border-b p-4 pb-5"
    >
        <h5 class="text-lg text-text/90">منوی پنل کاربری</h5>
        <button
            aria-controls="user-account-drawer-navigation"
            class="inline-flex items-center rounded-lg bg-transparent p-1.5 text-sm text-text/90 hover:bg-zinc-100 hover:text-gray-900 dark:hover:bg-black dark:hover:text-white"
            data-drawer-hide="profile-menu-drawer-navigation"
            type="button"
        >
            <svg class="h-5 w-5">
                <use xlink:href="#close" />
            </svg>

            <span class="sr-only">Close menu</span>
        </button>
    </div>
    <div class="p-4">
        <ul class="space-y-1">
            <li>
                <a
                    href="profile-dashboard.php"
                    class="profile-menu profile-menu-active flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                >
                    <div class="flex items-center gap-x-4">
                        <svg class="h-6 w-6">
                            <use xlink:href="#home" />
                        </svg>
                        <div>پیشخوان</div>
                    </div>
                </a>
            </li>
            <li>
                <a
                    href="./profile-orders.php"
                    class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                >
                    <div class="flex items-center gap-x-4">
                        <svg class="h-6 w-6">
                            <use xlink:href="#order" />
                        </svg>
                        <div>سفارش ها</div>
                    </div>
                </a>
            </li>
            <li>
                <a
                    href="./profile-favorite.php"
                    class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                >
                    <div class="flex items-center gap-x-4">
                        <svg class="h-6 w-6">
                            <use xlink:href="#heart" />
                        </svg>
                        <div>علاقه‌مندی ها</div>
                    </div>
                </a>
            </li>
            <li>
                <a
                    href="./profile-recent.php"
                    class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                >
                    <div class="flex items-center gap-x-4">
                        <svg class="h-6 w-6">
                            <use xlink:href="#recent" />
                        </svg>
                        <div>بازدید های اخیر</div>
                    </div>
                </a>
            </li>
            <li>
                <a
                    href="./profile-notification.php"
                    class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                >
                    <div class="flex items-center gap-x-4">
                        <svg class="h-6 w-6">
                            <use xlink:href="#notification" />
                        </svg>
                        <div>پیام ها</div>
                    </div>
                    <div
                        class="flex h-6 w-6 items-center justify-center rounded-lg bg-primary text-sm font-bold text-white dark:bg-emerald-600"
                    >
                        10
                    </div>
                </a>
            </li>
            <li>
                <a
                    href="./profile-address.php"
                    class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                >
                    <div class="flex items-center gap-x-4">
                        <svg class="h-6 w-6">
                            <use xlink:href="#address" />
                        </svg>
                        <div>آدرس ها</div>
                    </div>
                </a>
            </li>
            <li>
                <a
                    href="./profile-edit.php"
                    class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                >
                    <div class="flex items-center gap-x-4">
                        <svg class="h-6 w-6">
                            <use xlink:href="#user-setting" />
                        </svg>
                        <div>اطلاعات حساب کاربری</div>
                    </div>
                </a>
            </li>
            <li>
                <a
                    class="flex items-center justify-between rounded-lg p-4 text-red-500 hover:bg-warning/10 dark:text-red-400 dark:hover:bg-red-400/10"
                    href="#"
                >
                    <div class="flex items-center gap-x-2">
                        <svg class="h-6 w-6">
                            <use xlink:href="#exit"></use>
                        </svg>
                        <span> خروج </span>
                    </div>
                </a>
            </li>
        </ul>
    </div>
</div>



