<section class="mb-8">
    <div class="container relative">
        <!-- Section Header -->
        <div class="mb-4 flex items-center justify-between">
            <h3 class="font-medium md:text-lg lg:text-xl">
                پرفروش ترین محصولات
            </h3>
            <a
                class="flex items-center gap-x-2 py-2 text-sm text-primary lg:text-base"
                href="./shop.html"
            >
                مشاهده همه
                <span>
                  <svg class="h-5 w-5 lg:h-6 lg:w-6">
                    <use xlink:href="#chevron-left" />
                  </svg>
                </span>
            </a>
        </div>
        <!-- Section Content -->
        <div class="swiper product-slider">
            <?php
            use classes\Product;
            $bestSellingProducts = Product::getPopularProducts(); // فعلاً با همون متود محبوب‌ها چون فروش نداریم
            ?>

            <div class="swiper-wrapper p-px">
                <?php foreach ($bestSellingProducts as $product): ?>
                    <div class="swiper-slide">
                        <div class="border-gradient group relative rounded-base p-px before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-base">
                            <div class="relative rounded-xl bg-muted p-2 shadow-base md:p-5">
                                <div class="mb-2 md:mb-5" draggable="false">
                                    <a href="./product-detail.php?product_id=<?= $product['id'] ?>">
                                        <img
                                                alt="<?= htmlspecialchars($product['title']) ?>"
                                                class="mx-auto w-32 rounded-lg md:w-auto"
                                                src="<?= htmlspecialchars($product['thumbnail'] ?? '../assets/images/placeholder.png') ?>"
                                        />
                                    </a>
                                </div>
                                <div class="mb-2">
                                    <a
                                            class="line-clamp-2 h-10 text-sm md:h-12 md:text-base"
                                            href="./product-detail.php?product_id=<?= $product['id'] ?>"
                                    >
                                        <?= htmlspecialchars($product['title']) ?>
                                    </a>
                                </div>
                                <div class="flex flex-col">
                                    <?php if ($product['discount_percent'] > 0): ?>
                                        <div class="h-5 text-left">
                                            <del class="text-sm text-text/60 decoration-warning md:text-base">
                                                <?= number_format($product['price']) ?>
                                            </del>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="w-9 rounded-full bg-warning py-px text-center text-sm text-white">
                                                    <?= $product['discount_percent'] ?>%
                                                </p>
                                            </div>
                                            <div class="text-sm font-bold text-primary md:text-base">
                                                <?= number_format($product['price'] * (1 - $product['discount_percent'] / 100)) ?>
                                                <span class="text-xs font-light md:text-sm">تومان</span>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-sm font-bold text-primary md:text-base text-left">
                                            <?= number_format($product['price']) ?>
                                            <span class="text-xs font-light md:text-sm">تومان</span>
                                        </div>
                                    <?php endif; ?>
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
</section>
