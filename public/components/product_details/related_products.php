<div class="mb-6">
    <?php
   $products = $_SESSION["relatedProducts"] ;
    $prImg =$_SESSION["imageData"] ;

    ?>
    <div>
        <!-- Section Header -->
        <div class="mb-4 flex items-center justify-between">
            <h3 class="font-medium md:text-lg lg:text-xl">کالاهای مرتبط</h3>
        </div>
        <!-- Section Content -->
        <div class="swiper product-slider">
            <div class="swiper-wrapper p-px" style="height: fit-content !important;">
                <?php foreach ($products as $product): ?>
                    <div class="swiper-slide">
                        <!-- Product Card -->
                        <div
                                class="border-gradient group relative rounded-base p-px before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-base"
                        >
                            <div
                                    class="relative rounded-xl bg-muted p-2 shadow-base md:p-5"
                            >
                                <!-- image -->
                                <div class="mb-2 md:mb-5" draggable="false">
                                    <a href="product-detail.php?product_id=<?= $product['id'] ?>">
                                        <img
                                                alt="<?= htmlspecialchars($product['title']) ?>"
                                                class="mx-auto w-32 rounded-lg md:w-auto"
                                        />
                                    </a>
                                </div>
                                <!-- title -->
                                <div class="mb-2">
                                    <a
                                            class="line-clamp-2 h-10 text-sm md:h-12 md:text-base"
                                            href="product-detail.php?product_id=<?= $product['id'] ?>"
                                    >
                                        <?= htmlspecialchars($product['title']) ?>
                                    </a>
                                </div>
                                <!-- Prices -->
                                <div class="flex flex-col">
                                    <!-- Old price -->
                                    <div class="h-5 text-left">
                                        <del
                                                class="text-sm text-text/60 decoration-warning md:text-base"
                                        >
                                            <?= number_format($product['price']) ?>
                                        </del>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p
                                                    class="w-9 rounded-full bg-warning py-px text-center text-sm text-white"
                                            >
                                                <?= $product['discount_percent'] ?>%
                                            </p>
                                        </div>
                                        <!-- New price -->
                                        <div
                                                class="text-sm font-bold text-primary md:text-base"
                                        >
                                            <?= number_format($product['price'] * (1 - $product['discount_percent'] / 100)) ?>
                                            <span class="text-xs font-light md:text-sm">تومان</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</div>
