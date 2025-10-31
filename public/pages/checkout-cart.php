<?php
require_once "../includes/includes.php";
require_once "../includes/links.html";
require_once "../components/header/header.php";

// دریافت سبد خرید
$info = \classes\Cart::getAllItemsInCart($_SESSION['user_id']);
$totalPrice = 0.0; // مجموع کل خام
?>

<main class="grow bg-background pb-14 pt-36 xs:pt-36">
    <div class="container pb-14">
        <div class="grid grid-cols-12 gap-2 lg:gap-6">

            <!-- breadCrumb -->
            <div class="col-span-12 rounded-lg bg-muted">
                <ol class="grid grid-cols-3 overflow-hidden rounded-lg">
                    <li class="flex flex-col items-center justify-center gap-2 bg-primary/10 p-4 text-xs text-primary sm:text-sm md:text-base">
                        <svg class="h-6 w-6 md:h-8 md:w-8"><use xlink:href="#cart" /></svg>
                        <p class="leading-none">سبد خرید</p>
                    </li>
                    <li class="flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary opacity-50 sm:text-sm md:text-base">
                        <svg class="h-6 w-6 md:h-8 md:w-8"><use xlink:href="#delivery-truck" /></svg>
                        <p class="leading-none">شیوه ارسال</p>
                    </li>
                    <li class="flex flex-col items-center justify-center gap-2 p-4 text-xs text-primary opacity-50 sm:text-sm md:text-base">
                        <svg class="h-6 w-6 md:h-8 md:w-8"><use xlink:href="#credit" /></svg>
                        <p class="leading-none">پرداخت</p>
                    </li>
                </ol>
            </div>

            <!-- Cart List -->
            <div class="col-span-12 md:col-span-8">
                <div class="rounded-lg bg-muted p-4">
                    <!-- Heading -->
                    <div class="flex items-center justify-between gap-x-2 pb-4">
                        <h1 class="flex items-center gap-x-4 text-sm xs:text-base md:text-lg">
                            سبد خرید
                            <span class="text-sm text-text/60">(
                                <?php echo count($info["cart_more_info"]); ?> کالا)
                            </span>
                        </h1>
                        <a href="remove_all_items.php?url=<?=$_SERVER["REQUEST_URI"]?>"
                           class="btn-red-nobg px-3 py-2 text-sm flex items-center gap-x-1">
                            <svg class="h-6 w-6"><use xlink:href="#trash"></use></svg>
                            <span>حذف همه</span>
                        </a>
                    </div>

                    <ul class="divide-y">
                        <?php
                        if (empty($info["cart_more_info"])) {
                            echo '
                            <div class="flex justify-center items-center py-10">
                                <div class="flex items-center justify-center flex-col gap-y-4">
                                    <svg class="w-20 h-20 text-text/90"><use xlink:href="#order-off"/></svg>
                                    <p class="text-text/90 text-lg">سبد خرید شما خالی میباشد</p>
                                    <a class="btn-primary w-full py-3" href="shop.php">فروشگاه</a>
                                </div>
                            </div>';
                        } else {
                            foreach ($info["cart_more_info"] as $item) {
                                $product = \classes\Product::getProductById($item["product_id"]);
                                $images = \classes\Product::getProductImages($item["product_id"]);

                                // عکس محصول
                                $url = (!empty($images) && isset($images[0]["image_url"]))
                                        ? $images[0]["image_url"]
                                        : "../assets/images/default-product.png";

                                // ویژگی انتخاب‌شده
                                $conn = \classes\Product::connect();
                                $stmt = $conn->prepare("SELECT * FROM product_attributes WHERE id = ?");
                                $stmt->execute([$item["choose1"]]);
                                $row = $stmt->fetch();
                                $attr = $row["attr_value"] ?? "";

                                // تبدیل قیمت واحد به عدد خام
                                $priceStr = str_replace([',', '٬', ' '], '', (string)$item["unit_price"]);
                                $unitPrice = is_numeric($priceStr) ? (float)$priceStr : 0.0;

                                $quantity = (int)($item["quantity"] ?? 1);
                                $itemTotal = $unitPrice * $quantity;
                                $totalPrice += $itemTotal;

                                $unitPriceFormatted = number_format($unitPrice);
                                $itemTotalFormatted = number_format($itemTotal);
                                $priceFormatted = number_format($itemTotal);

                                $locURL = $_SERVER["REQUEST_URI"];
                                $title = htmlspecialchars($product["title"] ?? "", ENT_QUOTES, 'UTF-8');

                                echo "
                                <li>
                                    <div class='py-4 sm:py-6'>
                                        <div class='grid grid-cols-2 items-center justify-start gap-2 xs:grid-cols-3 xs:gap-6 sm:grid-cols-4 xl:grid-cols-6'>
                                            
                                            <!-- Image -->
                                            <div class='relative row-span-2 min-w-fit xs:mx-auto'>
                                                <a href='product-detail.php?product_id={$item["product_id"]}'>
                                                    <img alt='' class='w-25 rounded-lg sm:w-28' src='$url' />
                                                </a>
                                                <a href='remove_item.php?url={$locURL}&item_id={$item["id"]}' 
                                                    class='absolute -right-2 -top-2 flex h-8 w-8 items-center justify-center rounded-full bg-background'>
                                                    <svg class='h-6 w-6 text-red-600 dark:text-red-500'><use xlink:href='#close' /></svg>
                                                </a>
                                            </div>

                                            <!-- Detail -->
                                            <div class='row-span-2 space-y-4 xs:col-span-2 sm:col-span-3 xl:col-span-5'>
                                                <a class='line-clamp-2 text-sm xs:text-base' href='product-detail.php?product_id={$item["product_id"]}'>
                                                    {$title}
                                                </a>
                                                <div class='flex items-center gap-x-2'>
                                                    <span class='h-4 w-4 rounded-full' style='background: #808080'></span>
                                                    <span class='text-xs text-text/90 xs:text-sm'>$attr</span>
                                                </div>
                                            </div>

                                            <!-- Quantity -->
                                            <div class='flex items-center gap-x-2 xs:justify-center'>
                                                <div class='flex h-10 w-24 items-center justify-between gap-x-3 rounded-lg border py-1 sm:w-28'>
                                                    <button type='button' data-action='increment'>
                                                        <svg class='h-5 w-5 text-primary sm:h-6 sm:w-6'><use xlink:href='#plus' /></svg>
                                                    </button>
                                                    <input value='{$quantity}' disabled type='number' 
                                                        class='flex h-5 w-5 items-center justify-center bg-transparent text-center text-sm font-medium sm:h-6 sm:w-6 sm:text-lg'/>
                                                    <button type='button' data-action='decrement'>
                                                        <svg class='h-5 w-5 text-red-600 sm:h-6 sm:w-6'><use xlink:href='#minus' /></svg>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Price -->
                                            <div class='text-primary xs:col-span-2 sm:col-span-3 lg:text-lg xl:col-span-5'>
                                                <span class='font-bold'>{$itemTotalFormatted}</span>
                                                <span class='text-sm lg:text-base'>تومان</span>
                                                <div class='text-xs text-text/60'>
                                                    ({$unitPriceFormatted} × {$quantity})
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                ";
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>

            <!-- Cart Price Detail -->
            <?php $totalPriceFormatted = number_format($totalPrice); ?>
            <div class="col-span-12 md:col-span-4">
                <div class="hidden rounded-lg bg-muted p-4 md:block">
                    <div class="mb-2 divide-y">
                        <div class="flex items-center justify-between gap-x-2 py-6">
                            <div class="text-sm text-text/90 lg:text-base">
                                قیمت کالاها (<?php echo count($info["cart_more_info"]); ?>)
                            </div>
                            <div class="text-sm text-primary lg:text-base">
                                <span class="font-bold"><?php echo $totalPriceFormatted; ?></span>
                                <span class="text-xs lg:text-sm">تومان</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-x-2 py-6">
                            <div class="text-sm text-text/90 lg:text-base">تخفیف</div>
                            <div class="text-sm font-medium text-red-500 lg:text-base">
                                <span class="font-bold">0</span>
                                <span class="text-xs lg:text-sm">تومان</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-x-2 py-6">
                            <div class="text-sm text-text/90 lg:text-base">مبلغ قابل پرداخت</div>
                            <div class="text-sm text-primary lg:text-base">
                                <span class="font-bold"><?php echo $totalPriceFormatted; ?></span>
                                <span class="text-xs lg:text-sm">تومان</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <a href="payment-success.php" class="btn-primary py-3">ادامه فرایند خرید</a>
                    </div>
                </div>

                <!-- Mobile -->
                <div class="fixed inset-x-0 bottom-0 flex items-center gap-x-6 rounded-t-2xl bg-muted p-4 md:hidden">
                    <a class="btn-primary grow py-3" href="payment-success.php">ادامه فرایند خرید</a>
                    <div class="flex flex-col items-center gap-y-1">
                        <div class="text-sm text-text/60">مبلغ قابل پرداخت</div>
                        <div class="text-text/90">
                            <span class="font-bold"><?php
                                $_SESSION['total_price'] = $totalPrice;

                                echo $totalPriceFormatted;
                                ?></span>
                            <span class="text-sm">تومان</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php require_once "../includes/footer.php"; ?>
