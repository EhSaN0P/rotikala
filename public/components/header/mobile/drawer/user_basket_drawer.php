<?php
// بررسی session و وجود user_id
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// اگر کاربر لاگین نکرده باشد، پیام مناسب نمایش داده می‌شود
if (!isset($_SESSION['user_id'])) {
    ?>
    <div
            aria-labelledby="user-basket-drawer-navigation-label"
            class="fixed left-0 top-0 z-40 h-full w-80 -translate-x-full bg-muted transition-transform duration-300"
            id="user-basket-drawer-navigation"
            tabindex="-1"
    >
        <!-- cart header -->
        <div class="flex items-center justify-between gap-x-4 border-b p-4 pb-5">
            <button
                    aria-controls="user-account-drawer-navigation"
                    class="inline-flex items-center rounded-lg bg-transparent p-1.5 text-sm text-text/90"
                    data-drawer-hide="user-basket-drawer-navigation"
                    type="button"
            >
                <svg class="h-5 w-5">
                    <use xlink:href="#close" />
                </svg>
                <span class="sr-only">Close menu</span>
            </button>
            <h5 class="text-lg text-text/90">سبد خرید</h5>
        </div>

        <div class="flex h-full items-center justify-center p-4">
            <div class="flex flex-col items-center gap-y-4 text-center text-text/80">
                <svg class="w-20 h-20 text-text/80">
                    <use xlink:href="#order-off"/>
                </svg>
                <p class="text-lg">لطفاً وارد حساب کاربری خود شوید</p>
                <a class="btn-primary w-full py-3" href="login.php">ورود به حساب</a>
            </div>
        </div>
    </div>
    <?php
    return;
}

// اگر کاربر لاگین کرده باشد، اطلاعات سبد خرید را دریافت می‌کنیم
$info = \classes\Cart::getAllItemsInCart($_SESSION['user_id']);
$totalPrice = 0;
$itemCount = 0;

// بررسی وجود اطلاعات سبد خرید
if ($info && isset($info["cart_more_info"]) && is_array($info["cart_more_info"])) {
    $itemCount = count($info["cart_more_info"]);
    foreach ($info["cart_more_info"] as $item) {
        if (isset($item["unit_price"])) {
            $totalPrice += $item["unit_price"];
        }
    }
}

$totalPriceFormatted = number_format($totalPrice);
?>

<div
        aria-labelledby="user-basket-drawer-navigation-label"
        class="fixed left-0 top-0 z-40 h-full w-80 -translate-x-full bg-muted transition-transform duration-300"
        id="user-basket-drawer-navigation"
        tabindex="-1"
>
    <!-- cart header -->
    <div class="flex items-center justify-between gap-x-4 border-b p-4 pb-5">
        <button
                aria-controls="user-account-drawer-navigation"
                class="inline-flex items-center rounded-lg bg-transparent p-1.5 text-sm text-text/90"
                data-drawer-hide="user-basket-drawer-navigation"
                type="button"
        >
            <svg class="h-5 w-5">
                <use xlink:href="#close" />
            </svg>
            <span class="sr-only">Close menu</span>
        </button>
        <h5 class="text-lg text-text/90">
            سبد خرید
            <span class="text-sm">(<?= $itemCount ?>)</span>
        </h5>
    </div>

    <div class="h-full pb-[150px]">
        <ul class="main-scroll h-full space-y-2 divide-y overflow-y-auto p-4">
            <?php if ($itemCount == 0): ?>
                <div class="flex justify-center items-center py-10">
                    <div class="flex flex-col items-center gap-y-4 text-center text-text/80">
                        <svg class="w-20 h-20 text-text/80">
                            <use xlink:href="#order-off"/>
                        </svg>
                        <p class="text-lg">سبد خرید شما خالی است</p>
                        <a class="btn-primary w-full py-3" href="shop.php">فروشگاه</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($info["cart_more_info"] as $item): ?>
                    <?php
                    // دریافت اطلاعات محصول با بررسی خطا
                    $images = \classes\Product::getProductImages($item["product_id"]);
                    $url = (!empty($images) && isset($images[0]["image_url"])) ? $images[0]["image_url"] : '../assets/images/no-image.jpg';

                    $product = \classes\Product::getProductById($item["product_id"]);
                    $product_name = ($product && isset($product["title"])) ? $product["title"] : 'محصول';

                    // دریافت ویژگی محصول با بررسی خطا
                    $attr_value = "";
                    if (!empty($item["choose1"])) {
                        $conn = \classes\Product::connect();
                        $sql = "SELECT * FROM product_attributes WHERE id = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([$item["choose1"]]);
                        $row = $stmt->fetch();
                        if ($row && isset($row["attr_value"])) {
                            $attr_value = $row["attr_value"];
                        }
                        $conn = null;
                    }

                    $price = isset($item["unit_price"]) ? number_format($item["unit_price"]) : '0';
                    $quantity = isset($item["quantity"]) ? $item["quantity"] : 1;
                    $locURL = $_SERVER["REQUEST_URI"];
                    ?>
                    <li>
                        <div class='flex gap-x-2 py-5'>
                            <!-- Product Image -->
                            <div class='relative min-w-fit'>
                                <a href='product-detail.php?product_id=<?= $item["product_id"] ?>'>
                                    <img
                                            alt='<?= htmlspecialchars($product_name) ?>'
                                            class='h-20 w-20 object-cover'
                                            loading='lazy'
                                            src='<?= $url ?>'
                                    />
                                </a>
                                <a
                                        href='remove_item.php?url=<?= urlencode($locURL) ?>&item_id=<?= $item["id"] ?>'
                                        class='absolute -right-2 -top-2 flex h-8 w-8 items-center justify-center rounded-full bg-background hover:bg-red-100 transition-colors'
                                        onclick='return confirm("آیا از حذف این محصول از سبد خرید مطمئن هستید؟")'
                                >
                                    <svg class='h-6 w-6 text-red-600 dark:text-red-500'>
                                        <use xlink:href='#close' />
                                    </svg>
                                </a>
                            </div>

                            <div class='w-full space-y-1.5'>
                                <a class='line-clamp-2 h-10 text-sm hover:text-primary transition-colors' href='product-detail.php?product_id=<?= $item["product_id"] ?>'>
                                    <?= htmlspecialchars($product_name) ?>
                                </a>
                                <div class='flex items-center gap-x-2 text-xs text-text/60'>
                                    <div>تعداد: <?= $quantity ?></div>
                                    <?php if (!empty($attr_value)): ?>
                                        <div class='h-3 w-px rounded-full bg-background'></div>
                                        <div class='flex items-center gap-x-2'>
                                            <span class='h-4 w-4 rounded-full bg-gray-400'></span>
                                            <span><?= htmlspecialchars($attr_value) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class='flex items-center justify-between gap-x-2'>
                                    <div class='text-primary'>
                                        <span class='font-bold'><?= $price ?></span>
                                        <span class='text-xs'>تومان</span>
                                    </div>
                                    <div class='flex h-8 w-20 justify-between rounded-lg border px-2 py-1'>
                                        <button type='button' data-action='increment'>
                                            <svg class='h-5 w-5 text-primary'><use xlink:href='#plus' /></svg>
                                        </button>
                                        <input
                                                value='<?= $quantity ?>'
                                                disabled
                                                type='number'
                                                class='flex h-5 w-5 select-none items-center justify-center bg-transparent text-center text-sm outline-hidden'
                                        />
                                        <button type='button' data-action='decrement'>
                                            <svg class='h-5 w-5 text-red-600 dark:text-red-500'><use xlink:href='#minus' /></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Footer -->
    <?php if ($itemCount > 0): ?>
        <div class="sticky bottom-0 left-0 right-0 flex items-center justify-between border-t p-4 px-6 py-4">
            <div class="flex flex-col items-center gap-y-1">
                <div class="text-sm text-text/60">مبلغ قابل پرداخت</div>
                <div class="text-text/90">
                    <span class="font-bold"><?= $totalPriceFormatted ?></span>
                    <span class="text-sm">تومان</span>
                </div>
            </div>
            <a class="btn-primary w-32 py-3 text-sm" href="checkout-cart.php">
                مشاهده سبد خرید
            </a>
        </div>
    <?php endif; ?>
</div>