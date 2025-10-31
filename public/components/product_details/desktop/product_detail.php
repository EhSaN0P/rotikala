<?php

$actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";


?>
<div class="hidden lg:block">
    <!-- Breadcrumb -->
    <?php require_once "bread_crumb.php"?>

    <!-- Product Detail Section -->
    <div class="mb-6 rounded-lg bg-muted p-6 shadow-base">
        <div class="mb-6 grid grow grid-cols-12 gap-4">
            <div class="col-span-4">
                <div class="min-w-fit space-y-2">

                    <!-- Product other actions -->
                    <div class="py-2">
                        <div class="flex items-center gap-x-4">
                            <?php
                            if (!empty($_SESSION) and isset($_SESSION["user_id"])) {
                                echo '
                                     <!-- add to favorite -->

                            <div>
                                <button
                                    data-tooltip-target="add-to-favorite"
                                    type="button"
                                >
                                    <svg class="h-6 w-6">
                                        <use xlink:href="#heart" />
                                    </svg>
                                </button>
                                <div
                                    id="add-to-favorite"
                                    role="tooltip"
                                    class="tooltip invisible absolute z-10 inline-block rounded-lg bg-zinc-900 px-3 py-2 text-sm font-medium text-white opacity-0 shadow-xs transition-opacity duration-300 dark:bg-zinc-800"
                                    data-like-id='.$_SESSION["baseData"]["id"].' 

                                >
                                    افزودن به علاقه‌مندی ها
                                </div>
                            </div>
                            <!-- add to compare -->

                            <div>
                                <button
                                    data-tooltip-target="add-to-compare"
                                    type="button"
                                >
                                    <svg class="h-6 w-6">
                                        <use xlink:href="#compare" />
                                    </svg>
                                </button>
                                <div
                                    id="add-to-compare"
                                    role="tooltip"
                                    class="tooltip invisible absolute z-10 inline-block rounded-lg bg-zinc-900 px-3 py-2 text-sm font-medium text-white opacity-0 shadow-xs transition-opacity duration-300 dark:bg-zinc-800"
                                    data-compare-id='.$_SESSION["baseData"]["id"].' 

                                >
                                    افزودن به لیست مقایسه
                                </div>
                            </div>

                                ';
                            }
                            ?>

                            <!-- share on social -->
                            <div>
                                <button
                                    id="dropdownMenuCopySocialShareLink"
                                    data-dropdown-toggle="copy-social-share-link"
                                    data-tooltip-target="share-on-social"
                                    type="button"
                                >
                                    <svg class="h-6 w-6">
                                        <use xlink:href="#social-share" />
                                    </svg>
                                </button>
                                <div
                                    id="share-on-social"
                                    role="tooltip"
                                    class="tooltip invisible absolute z-10 inline-block rounded-lg bg-zinc-900 px-3 py-2 text-sm font-medium text-white opacity-0 shadow-xs transition-opacity duration-300 dark:bg-zinc-800"
                                >
                                    اشتراک گذاری
                                </div>
                                <!-- Dropdown menu -->
                                <div
                                    class="z-10 ml-5! hidden w-50 overflow-hidden rounded-lg border bg-muted shadow-base"
                                    id="copy-social-share-link"
                                >
                                    <ul class="space-y-2 p-2">
                                        <li>
                                            <button
                                                type="button"
                                                data-link="<?=$actual_link?>"
                                                onclick="copyToClipboardSocialShareDesktop(this)"
                                                class="flex w-full items-center justify-between rounded-lg px-4 py-3 text-sky-500 hover:bg-sky-500/10 dark:text-sky-400 dark:hover:bg-sky-400/10"
                                            >
                                                <div class="flex items-center gap-x-2">
                                                    <svg class="h-6 w-6">
                                                        <use xlink:href="#copy"></use>
                                                    </svg>
                                                    <span id="copyToClipboardSocialShareText">
                                      کپی کردن لینک
                                    </span>
                                                </div>
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Product other actions -->

                    <!-- Main image -->
                    <div>
                        <img
                            src="<?= $_SESSION["imageData"][0]["image_url"] ?>"
                            alt=""
                            class="mx-auto"
                            loading="lazy"
                        />
                    </div>
                    <!-- Main image -->

                    <!-- Gallery -->
                    <div class="flex items-center justify-center gap-x-2">
                        <!-- image -->

                        <button
                                type="button"
                                data-modal-target="product-gallery-modal"
                                data-modal-toggle="product-gallery-modal"
                                class="cursor-pointer rounded-lg border p-1"
                        >
                            <img
                                    src="<?= $_SESSION["imageData"][0]["image_url"] ?>"
                                    alt="<?= $_SESSION["imageData"][0]["alt"] ?>"
                                    class="h-16 w-16 xl:h-20 xl:w-20"
                                    loading="lazy"
                            />
                        </button>

                        <button
                                type="button"
                                data-modal-target="product-gallery-modal"
                                data-modal-toggle="product-gallery-modal"
                                class="cursor-pointer rounded-lg border p-1"
                        >
                            <img
                                    src="<?= $_SESSION["imageData"][1]["image_url"] ?>"
                                    alt="<?= $_SESSION["imageData"][1]["alt"] ?>"                                    class="h-16 w-16 xl:h-20 xl:w-20"
                                    loading="lazy"
                            />
                        </button>

                        <button
                                type="button"
                                data-modal-target="product-gallery-modal"
                                data-modal-toggle="product-gallery-modal"
                                class="cursor-pointer rounded-lg border p-1"
                        >
                            <img
                                    src="<?= $_SESSION["imageData"][2]["image_url"] ?>"
                                    alt="<?= $_SESSION["imageData"][2]["alt"] ?>"                                    class="h-16 w-16 xl:h-20 xl:w-20"
                                    loading="lazy"
                            />
                        </button>


                        <!-- Load more -->
                        <button
                                type="button"
                                data-modal-target="product-gallery-modal"
                                data-modal-toggle="product-gallery-modal"
                                class="relative cursor-pointer rounded-lg border p-1"
                        >
                            <img
                                    src="<?php echo isset($_SESSION["imageData"][3]["image_url"]) ?$_SESSION["imageData"][3]["image_url"]:$_SESSION["imageData"][2]["image_url"] ?>"
                                    alt=""
                                    class="h-16 w-16 blur-sm xl:h-20 xl:w-20"
                                    loading="lazy"
                            />
                            <span class=" ">
                          <svg class="absolute inset-0 mx-auto my-auto h-6 w-6">
                            <use xlink:href="#horizontal-dot" />
                          </svg>
                        </span>
                        </button>
                    </div>
                    <!-- Gallery -->

                </div>
            </div>

            <!--info-->
            <div class="col-span-8 flex min-h-full flex-col">
                <div class="mb-2 flex items-center gap-x-1 text-primary">
                    <a href="#">
                        برند

                        <?= $_SESSION["baseData"]["brand_id"] ?>

                    </a>
                    <svg class="h-5 w-5">
                        <use xlink:href="#chevron-left" />
                    </svg>
                </div>
                <!-- Main Title ( persian ) -->
                <h1 class="mb-4 text-lg font-semibold">
                    <?= $_SESSION["productCatName"]["name"] ?>
                    مدل
                    <?= $_SESSION["baseData"]["title"] ?>
                    <?= $_SESSION["baseData"]["slug"] ?>
                    از برند
                    <?= $_SESSION["baseData"]["brand_id"] ?>
                </h1>

                <div class="grid grow grid-cols-2 gap-x-4">
                    <!-- right side -->
                    <div class="col-span-1">

                        <!-- Title ( english) -->
                        <div class="mb-4 flex items-center gap-x-2">
                            <!--product slug-->
                            <h2
                                class="line-clamp-1 text-sm font-light text-text/60"
                            >
                                <?= $_SESSION["baseData"]["slug"] ?>
                            </h2>
                            <!--product slug-->
                            <span
                                class="h-px grow bg-background dark:bg-muted/10"
                            ></span>
                        </div>
                        <!-- Title ( english) -->

                        <!-- comments & SKU -->
                        <div
                            class="mb-4 flex items-center gap-x-4 text-sm font-light text-primary"
                        >

                            <!--product id-->
                            <div>
                                <a href="#">

                                    کد کالا

                                    <?= $_SESSION["baseData"]["id"] ?>#
                                </a>
                            </div>
                            <!--product id-->

                            <span
                                class="h-4 w-px rounded-full bg-background dark:bg-muted/10"
                            ></span>

                            <!--total comments-->
                            <div>
                                <a href="#">
                                    <?php
                                    echo "بدون";
                                    ?>
                                     دیدگاه
                                </a>
                            </div>
                            <!--total comments-->

                        </div>

                        <!-- users suggestion -->
                        <div class="mb-4 flex gap-x-2">
                            <?php
                            $percent = (int)$_SESSION["baseData"]["rating_avg"] * 10;

                            if ($percent > 0 && $percent <= 30) {
                                echo '
                                    <svg class="h-4 w-4 text-red-800" style="color: #ec2334">
                                        <use xlink:href="#dislike" />
                                    </svg>
                                    <p class="text-sm font-light text-red-800" style="color: #ec2334">
                                            ' . $percent . '% از خریداران، خرید این کالا را پیشنهاد کرده‌اند
                                
                                </p>
                                    ';
                                                            } else if ($percent > 30 && $percent < 70) {
                                                                echo '
                                    <svg class="h-4 w-4 text-orange-400"  style="color: #fd8804">
                                        <use xlink:href="#like" />
                                    </svg>
                                    <p class="text-sm font-light text-orange-400/60" style="color: #fd8804">
                                            ' . $percent . '% از خریداران، خرید این کالا را پیشنهاد کرده‌اند
                                </p>
                                    ';
                                                            } else if ($percent >= 70 && $percent <= 100) {
                                                                echo '
                                    <svg class="h-4 w-4 text-green-500"  style="color: #00c54e">
                                        <use xlink:href="#like" />
                                    </svg>
                                    <p class="text-sm font-light text-green-500/60" style="color: #00c54e">
                                        ' . $percent . '% از خریداران، خرید این کالا را پیشنهاد کرده‌اند
                                    </p>
                                    ';
                                                            }
                            ?>
                        </div>
                        <!-- users suggestion -->

                        <!-- Property -->
                        <div >
                            <p class="mb-6 font-medium">ویژگی های محصول</p>

                            <ul class="space-y-4">
                                <?php
                                if (empty($_SESSION["attrData"])){
                                    echo '
                                <li class="flex gap-x-2">                                   
                                    <div class="text-text/90">بدون ویژگی</div>
                                </li>    
                                    ';
                                }
                                else{

                                    $i =0;
                                    foreach ($_SESSION["attrData"] as $attrKey => $attrValue) {

                                        if ($i>=2) break;
                                        echo "
                                        <li class='flex gap-x-2'>
                                            <div class='min-w-fit text-text/60'>$attrKey :</div>
                                            <div class='text-text/90'>$attrValue</div>
                                        </li>
                                        ";
                                        $i++;

                                    }


                                }

                                if (!empty($_SESSION["attrData"])){
                                    echo "
                                       <a href='#specs'>
                                        <li class='flex gap-x-2'>
                                            
                                            بیشتر
                                        </li>
                                            </a>";
                                }



                                ?>
                            </ul>
                        </div>
                    <!-- Property -->


                    </div>

                    <!-- left side -->
                    <form  class="col-span-1 flex flex-col" action="add_to_cart.php" method="post" id="addToCartForm">
                        <input type="hidden" name="product_id" value="<?= $_GET["product_id"] ?>">
                        <div class="grow">
                            <!-- variant -->
                            <div class="mb-6 space-y-6">
                                <?php
                                if (!empty($_SESSION["optionData"])) {
                                    $groups = [];
                                    foreach ($_SESSION["optionData"] as $option) {
                                        if ($option["parent_id"] == 0) {
                                            $groups[$option["id"]] = [
                                                "title" => $option["name"],
                                                "options" => []
                                            ];
                                        }
                                    }

                                    foreach ($_SESSION["optionData"] as $option) {
                                        if ($option["parent_id"] != 0 && isset($groups[$option["parent_id"]])) {
                                            $groups[$option["parent_id"]]["options"][] = $option;
                                        }
                                    }

                                    foreach ($groups as $groupId => $group) {
                                        echo "<div class='mb-4'>{$group['title']}</div>";
                                        echo "<fieldset class='flex flex-wrap items-center gap-2'>";
                                        foreach ($group["options"] as $index => $item) {
                                            $inputId = "{$groupId}-option-{$index}";
                                            echo "
                                                    <div>
                                                        <input
                                                            type='radio'
                                                            name='group-{$groupId}'
                                                            value='{$item['id']}'
                                                            id='$inputId'
                                                            class='peer hidden'
                                                            " . ($index === 0 ? "checked" : "") . "
                                                        />
                                                        <label
                                                            for='$inputId'
                                                            class='relative flex h-12 min-w-[3rem] px-2 cursor-pointer items-center justify-center rounded-full border-2 p-1 shadow-base peer-checked:border-emerald-500 hover:border-border/50 dark:peer-checked:border-emerald-400 dark:hover:border-white/10'
                                                        >
                                                            <p class='text-sm font-bold text-text/90 md:text-base'>{$item['name']}</p>
                                                        </label>
                                                    </div>
                                                ";
                                        }
                                        echo "</fieldset>";
                                    }
                                }
                                else{
                                    echo " هیچ ویژگی ای وجود ندارد";
                                }
                                ?>
                            </div>
                            <!-- variant -->

                        </div>
                        <div>
                            <!-- verified text -->
                            <div
                                class="mb-6 flex items-center gap-x-2 rounded-lg bg-primary/10 p-4 text-sm text-primary /5"
                            >
                                <svg class="h-6 w-6">
                                    <use xlink:href="#verified" />
                                </svg>
                                تضمین سلامت فیزیکی و اصالت کالا
                            </div>
                            <!-- price -->
                            <div class="mb-6 flex items-center justify-between">

                                <?php
                                $price = $_SESSION["baseData"]["price"];
                                $discountPercent = $_SESSION["baseData"]["discount_percent"];

                                if ($discountPercent > 0) {
                                    $discountedPrice = $price - ($price * $discountPercent / 100);
                                    ?>
                                    <div class="flex flex-col gap-y-1 text-primary">
                                        <div class="flex items-center gap-x-1 text-red-500 line-through">
                                            <span style="text-decoration: line-through" class="line-through text-base font-bold"><?= number_format($price) ?></span>
                                            <span>تومان</span>
                                        </div>
                                        <div class="flex items-center gap-x-1 text-green-600">
                                            <span class="text-xl font-bold"><?= number_format($discountedPrice) ?></span>
                                            <span>تومان</span>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?= $discountPercent ?>٪ تخفیف
                                        </div>
                                    </div>
                                    <?php
                                } else {
                                    ?>
                                    <div class="flex items-center gap-x-1 text-primary">
                                        <span class="text-xl font-bold"><?= number_format($price) ?></span>
                                        <span>تومان</span>
                                    </div>
                                    <?php
                                }
                                ?>

                            </div>







                            <!-- add to cart -->
                            <div class="mb-6">

                            <?php



                            $isAdmin = false;
                            if (isset($_SESSION['user_id'])) {
                                $userData = Users::getUserDataById($_SESSION['user_id']);
                                $isAdmin = ($userData && $userData['role'] == 1);
                            }

                            if (!$isAdmin) {


                                if (!empty($_SESSION) and isset($_SESSION["user_id"])) {
                                    if ($_SESSION["baseData"]["stock"]> 0){
                                        echo '
                                <button class="btn-primary w-full py-3">
                                    افزودن به سبد خرید
                                </button>';
                                    }
                                    else{
                                        echo '
                                <button type="button" class="btn-yellow w-full py-3">
                                    عدم موجودی
                                </button>';
                                    }
                                }
                                else{
                                    echo '
                                <a href="login.php" class="btn-primary w-full py-3">
                                    ورود/ثبت نام
                                </a>';                            }


                            }


                            ?>
                            </div>
                            <!-- add to cart -->







                        </div>
                    </form>
                </div>
            </div>
            <!--info-->

        </div>

        <!--abilities-->
        <div class="flex justify-between gap-4">
            <div
                class="flex w-full items-center gap-x-2 rounded-lg border px-2 py-4 text-sm text-text/60"
            >
                <svg class="h-6 w-6">
                    <use xlink:href="#refund" />
                </svg>
                هفت روز ضمانت بازگشت کالا
            </div>

            <div
                class="flex w-full items-center gap-x-2 rounded-lg border px-2 py-4 text-sm text-text/60"
            >
                <svg class="h-6 w-6">
                    <use xlink:href="#verified" />
                </svg>
                تضمین اصالت کالا
            </div>
            <div
                class="flex w-full items-center gap-x-2 rounded-lg border px-2 py-4 text-sm text-text/60"
            >
                <svg class="h-6 w-6">
                    <use xlink:href="#support" />
                </svg>
                هفت روز هفته
            </div>
            <div
                class="flex w-full items-center gap-x-2 rounded-lg border px-2 py-4 text-sm text-text/60"
            >
                <svg class="h-6 w-6">
                    <use xlink:href="#fast-delivery" />
                </svg>
                تحویل اکسپرس در تهران, کرج
            </div>
        </div>
        <!--abilities-->

    </div>
    <!-- Product Detail Section -->

</div>


