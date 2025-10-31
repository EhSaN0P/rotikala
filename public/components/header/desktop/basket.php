<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// بررسی آیا کاربر ادمین است
$isAdmin = false;
if (isset($_SESSION['user_id'])) {
    $userData = Users::getUserDataById($_SESSION['user_id']);
    $isAdmin = ($userData && $userData['role'] == 1);
}

// اگر کاربر ادمین باشد، سبد خرید نمایش داده نمی‌شود
if ($isAdmin) {
    return;
}

// اگر کاربر لاگین نکرده باشد، دکمه ورود/ثبت نام نمایش داده می‌شود
if (!isset($_SESSION['user_id'])) {
    echo '
    <a href="login.php" class="flex items-center gap-x-2 rounded-lg border border-border   px-3 py-2 ">
        <svg class="h-5 w-5">
            <use xlink:href="#user" />
        </svg>
        <span class="text-sm">ورود / ثبت نام</span>
    </a>';
    return;
}

// دریافت اطلاعات سبد خرید (فقط برای کاربران لاگین کرده)
$info = \classes\Cart::getAllItemsInCart($_SESSION['user_id']);
$totalPrice = 0;
$itemCount = 0;

if (!empty($info["cart_more_info"])) {
    foreach ($info["cart_more_info"] as $item) {
        $totalPrice += $item["unit_price"];
        $itemCount++;
    }
}

$totalPriceFormatted = number_format($totalPrice);
?>

<div>
    <!-- basket button -->
    <button
            class="group relative"
            data-dropdown-toggle="dropdownBasketDesktop"
            type="button"
    >
        <span class="cursor-pointer">
            <svg class="h-6 w-6">
                <use xlink:href="#cart" />
            </svg>
        </span>
        <?php if ($itemCount > 0): ?>
            <span
                    class="absolute -right-2.5 -top-2.5 flex h-5 w-5 cursor-pointer items-center justify-center rounded-full bg-primary-btn text-sm font-bold text-white"
            >
                <?= $itemCount ?>
            </span>
        <?php endif; ?>
    </button>
    <!-- basket button -->

    <div
            class="z-10 ml-5! hidden w-[400px] overflow-hidden rounded-lg border-t-2 border-t-primary bg-muted"
            id="dropdownBasketDesktop"
    >
        <!-- Head -->
        <div class="flex items-center justify-between p-5 pb-2">
            <div class="text-sm text-text/90">
                <?= $itemCount ?> مورد
            </div>
            <a
                    class="flex items-center gap-x-1 text-sm text-primary"
                    href="checkout-cart.php"
            >
                <div>مشاهده سبد خرید</div>
                <div>
                    <svg class="h-5 w-5">
                        <use xlink:href="#chevron-left" />
                    </svg>
                </div>
            </a>
        </div>
        <!-- Head -->

        <!-- Items -->
        <div class="h-60">
            <ul
                    class="main-scroll h-full space-y-2 divide-y overflow-y-auto p-5 pl-2"
            >
                <?php if ($itemCount == 0): ?>
                    <div class="flex justify-center items-center py-6">
                        <div class="flex items-center justify-center flex-col gap-y-4">
                            <svg class="w-20 h-20 text-text/90">
                                <use xlink:href="#order-off"/>
                            </svg>
                            <p class="text-text/90 text-lg">
                                سبد خرید شما خالی میباشد
                            </p>
                            <a class="btn-primary w-full py-3" href="shop.php">
                                فروشگاه
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($info["cart_more_info"] as $item): ?>
                        <?php
                        $images = \classes\Product::getProductImages($item["product_id"]);
                        $url = !empty($images) ? $images[0]["image_url"] : '../assets/images/no-image.jpg';
                        $product = \classes\Product::getProductById($item["product_id"]);
                        $product_name = $product ? $product["title"] : 'محصول';
                        $locURL = $_SERVER["REQUEST_URI"];

                        $attr_value = "";
                        if (!empty($item["choose1"])) {
                            $conn = \classes\Product::connect();
                            $sql = "SELECT * FROM product_attributes WHERE id = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute([$item["choose1"]]);
                            $row = $stmt->fetch();
                            if (!empty($row)) {
                                $attr_value = $row["attr_value"];
                            }
                            \classes\Product::disconnect();
                        }

                        $unit_price_formatted = number_format($item["unit_price"]);
                        ?>
                        <li>
                            <div class='flex gap-x-2 py-5'>
                                <!-- Product Image -->
                                <div class='relative min-w-fit'>
                                    <a href='product-detail.php?product_id=<?= $item["product_id"] ?>'>
                                        <img
                                                alt='<?= htmlspecialchars($product_name) ?>'
                                                class='h-[120px] w-[120px] object-cover'
                                                loading='lazy'
                                                src='<?= $url ?>'
                                        />
                                    </a>
                                    <a
                                            class='absolute -right-2 -top-2 flex h-8 w-8 items-center justify-center rounded-full bg-background hover:bg-red-100 transition-colors'
                                            href='remove_item.php?url=<?= urlencode($locURL) ?>&item_id=<?= $item["id"] ?>'
                                            onclick='return confirm("آیا از حذف این محصول از سبد خرید مطمئن هستید؟")'
                                    >
                                        <svg class='h-6 w-6 text-red-600 dark:text-red-500'>
                                            <use xlink:href='#close' />
                                        </svg>
                                    </a>
                                </div>

                                <div class='w-full space-y-1.5'>
                                    <!-- Product Title -->
                                    <a
                                            class='line-clamp-2 h-12 text-sm font-medium hover:text-primary transition-colors'
                                            href='product-detail.php?product_id=<?= $item["product_id"] ?>'
                                    >
                                        <?= htmlspecialchars($product_name) ?>
                                    </a>
                                    <!-- Product Attribute -->
                                    <div class='flex items-center gap-x-2 text-sm text-text/60'>
                                        <div>تعداد: <?= $item["quantity"] ?></div>
                                        <?php if (!empty($attr_value)): ?>
                                            <div class='h-3 w-px rounded-full bg-background'></div>
                                            <div class='flex items-center gap-x-2'>
                                                <span class='h-4 w-4 rounded-full bg-gray-400'></span>
                                                <span><?= htmlspecialchars($attr_value) ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class='flex items-center justify-between gap-x-2'>
                                        <!-- Product Price -->
                                        <div class='text-primary'>
                                            <span class='text-lg font-bold'><?= $unit_price_formatted ?></span>
                                            <span class='text-sm'>تومان</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
        <!-- Items -->

        <!-- Footer -->
        <div class="flex items-center justify-between border-t p-5">
            <div class="flex flex-col items-center gap-y-1">
                <div class="text-sm text-text/60">
                    مبلغ قابل پرداخت
                </div>
                <div class="text-text/90">
                    <?php if ($itemCount > 0): ?>
                        <span class="font-bold"><?= $totalPriceFormatted ?></span>
                        <span class="text-sm">تومان</span>
                    <?php else: ?>
                        خالی
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!-- Footer -->
    </div>
</div>