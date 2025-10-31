<?php
require_once "../includes/includes.php";
require_once "../includes/links.html";
require_once "../components/header/header.php";

use classes\Orders;
use classes\OrderItems;
session_start();
$user_id = $_SESSION['user_id'];

$order_id = Orders::moveCartToOrder($user_id);

if ($order_id) {
 echo 1;
} else {
    echo "❌ انتقال سبد خرید به سفارش انجام نشد!";
}
?>
<main class="grow bg-background pb-14 pt-36 xs:pt-36">
    <div class="container">
        <div class="mx-auto max-w-[500px] rounded-lg bg-muted p-5">
            <!-- Head -->
            <div class="flex flex-col items-center justify-center gap-y-4">
                <div>
                    <svg class="h-20 w-20 text-primary">
                        <use xlink:href="#check" />
                    </svg>
                </div>
                <h1
                        class="mb-8 text-center text-base text-primary md:text-lg lg:text-xl"
                >
                    پرداخت سفارش 203040 موفق بود!
                </h1>
            </div>

            <div class="mb-6 flex items-center justify-center text-sm">
                <div class="flex flex-col items-center gap-y-2 md:gap-y-4">
                    <p class="font-medium md:text-lg">جرئیات پرداخت</p>
                    <div class="flex items-center gap-x-4">
                        <p class="text-text/90">
                            شماره پیگیری : <span class="tracking-wider">24431531</span>
                        </p>
                        <p class="text-text/90">
                            تاریخ : <span> 10 / مهر / ۱۴۰۲</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex gap-x-4">
                <div class="w-full">
                    <a href="profile-orders-detail.php" class="btn-primary py-3"> پیگیری سفارش </a>
                </div>
                <div class="w-full">
                    <a href="index.php" class="btn-secondary py-3"> برگشت </a>
                </div>
            </div>
        </div>
    </div>
</main>



<?php require_once "../includes/footer.php"; ?>


