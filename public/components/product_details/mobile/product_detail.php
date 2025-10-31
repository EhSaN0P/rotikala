<div class="lg:hidden">
    <!-- breadcrumb -->
    <div class="mb-4 flex flex-wrap items-center gap-2">
        <div class="flex items-center gap-x-1 text-sm font-light text-primary sm:text-base md:text-base">
            <a href="index.php"> روتی کالا </a>
            <svg class="h-5 w-5"><use xlink:href="#chevron-left" /></svg>
        </div>
        <div class="flex items-center gap-x-1 text-sm font-light text-primary sm:text-base md:text-base">
            <a href="shop.php?id=<?= $_SESSION["productCatName"]["id"] ?>">
                <?= $_SESSION["productCatName"]["name"] ?>
            </a>
            <svg class="h-5 w-5"><use xlink:href="#chevron-left" /></svg>
        </div>
        <div class="line-clamp-1 text-sm font-light text-primary sm:text-base md:text-base">
            <a href="#"><?= $_SESSION["baseData"]["title"] ?></a>
        </div>
    </div>

    <!-- Product Detail Section -->
    <form action="add_to_cart.php" id="addToCartMobile" method="post" class="mb-6 rounded-lg bg-muted p-4 shadow-base">
        <!-- Product Gallery -->
        <div class="relative mb-4">
            <div class="swiper product-image-mobile-swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($_SESSION["imageData"] as $img) { ?>
                        <div class="swiper-slide">
                            <img src="<?= $img['image_url'] ?>" alt="<?= $img['alt'] ?>" class="mx-auto" loading="lazy" />
                        </div>
                    <?php } ?>
                </div>
                <div class="swiper-pagination text-left"></div>
            </div>
        </div>

        <!-- Title -->
        <div class="mb-4 font-semibold md:text-lg">
            <?= $_SESSION["productCatName"]["name"] ?> مدل <?= $_SESSION["baseData"]["title"] ?> <?= $_SESSION["baseData"]["slug"] ?>
        </div>

        <!-- comments & SKU -->
        <div class="flex gap-x-4 text-sm font-light text-primary md:text-base">
            <div><a href="#">کد کالا <?= $_SESSION["baseData"]["id"] ?>#</a></div>
            <div><a href="#">بدون دیدگاه</a></div>
        </div>

        <div class="my-4 h-px w-full bg-background"></div>

        <!-- variant -->
        <div class="mb-6 space-y-4">
            <?php
            if (!empty($_SESSION["optionData"])) {
                $groups = [];
                foreach ($_SESSION["optionData"] as $opt) {
                    if ($opt["parent_id"] == 0) {
                        $groups[$opt["id"]] = ["title" => $opt["name"], "options" => []];
                    }
                }
                foreach ($_SESSION["optionData"] as $opt) {
                    if ($opt["parent_id"] != 0 && isset($groups[$opt["parent_id"]])) {
                        $groups[$opt["parent_id"]]["options"][] = $opt;
                    }
                }
                foreach ($groups as $gid => $group) {
                    echo "<div class='text-sm md:text-base mb-2'>{$group['title']}</div>";
                    echo "<fieldset class='flex flex-wrap items-center gap-2'>";
                    foreach ($group["options"] as $i => $item) {
                        $inputId = "m-{$gid}-{$i}";
                        echo "
                        <div>
                            <input type='radio' name='group-{$gid}' id='$inputId' value='{$item['id']}' class='peer hidden' ".($i==0?"checked":"")." />
                            <label for='$inputId' class='relative flex h-10 min-w-[3rem] px-2 cursor-pointer items-center justify-center rounded-full border-2 p-1 shadow-base peer-checked:border-emerald-500'>
                                <p class='text-sm font-bold'>{$item['name']}</p>
                            </label>
                        </div>";
                    }
                    echo "</fieldset>";
                }
            }
            ?>
        </div>


    </form>

    <!-- Property -->
    <div class="mb-6 rounded-lg bg-muted p-4 shadow-base lg:hidden">
        <p class="mb-6">ویژگی های محصول</p>
        <ul class="space-y-4">
            <?php
            if (empty($_SESSION["attrData"])) {
                echo "<li class='flex gap-x-2'><div class='text-text/90'>بدون ویژگی</div></li>";
            } else {
                $i = 0;
                foreach ($_SESSION["attrData"] as $key => $val) {
                    if ($i >= 3) break;
                    echo "<li class='flex gap-x-2'>
                            <div class='min-w-fit text-sm text-text/60'>$key :</div>
                            <div class='text-sm text-text/90'>$val</div>
                          </li>";
                    $i++;
                }
            }
            ?>
        </ul>
    </div>

    <!-- Add to Cart -->
    <div class="fixed inset-x-0 bottom-0 z-10 bg-muted p-5">
        <div class="flex items-center justify-between gap-x-6">
            <!-- Button -->
            <div class="flex grow">
                <?php
                if (!empty($_SESSION) and isset($_SESSION["user_id"])) {
                }

                if (!empty($_SESSION) and isset($_SESSION["user_id"])) {
                    if ($_SESSION["baseData"]["stock"]> 0){
                        echo '<button type="submit" form="addToCartMobile" class="btn-primary w-full px-4 py-3 text-sm">افزودن به سبد خرید</button>';
                    }
                    else{
                        echo '
                                <button type="button" class="btn-yellow w-full py-3">
                                    عدم موجودی
                                </button>';
                    }
                }


                else{
                    echo '<a href="login.php" class="btn-primary w-full px-4 py-3 text-sm">ورود/ثبت نام</a>';
                }
                ?>
            </div>
            <!-- Price -->
            <div class="space-y-1">
                <?php
                $price = $_SESSION["baseData"]["price"];
                $discount = $_SESSION["baseData"]["discount_percent"];
                if ($discount > 0) {
                    $final = $price - ($price * $discount / 100);
                    echo "
                    <div class='flex items-center gap-x-2'>
                        <del class='text-sm text-text/60'>".number_format($price)."</del>
                        <div class='flex w-10 items-center justify-center rounded-full bg-warning py-0.5 text-sm font-bold text-white'>$discount%</div>
                    </div>
                    <div class='text-primary'>
                        <span class='font-semibold'>".number_format($final)."</span>
                        <span class='text-sm font-light'>تومان</span>
                    </div>";
                } else {
                    echo "
                    <div class='text-primary'>
                        <span class='font-semibold'>".number_format($price)."</span>
                        <span class='text-sm font-light'>تومان</span>
                    </div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>
