<div
    id="product-gallery-modal"
    tabindex="-1"
    aria-hidden="true"
    class="main-scroll fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full overflow-y-auto overflow-x-hidden p-4 md:inset-0"
>
    <div class="relative max-h-full w-full max-w-7xl">
        <div
            class="divide-y overflow-hidden rounded-lg bg-muted shadow-sm ring-1 ring-gray-100 dark:ring-white/5"
        >
            <div class="px-4 py-5 sm:px-6">
                <div class="flex items-center justify-between">
                    <h3 class="line-clamp-1 md:text-lg">
                        <?= $_SESSION["baseData"]["title"] ?>

                    </h3>
                    <button
                        class=" "
                        data-modal-hide="product-gallery-modal"
                        type="button"
                    >
                        <svg class="h-5 w-5">
                            <use xlink:href="#close" />
                        </svg>

                        <span class="sr-only">Close menu</span>
                    </button>
                </div>
            </div>
            <div>
                <div class="flex flex-col gap-4">
                    <div class="border-b p-6">
                        <div class="swiper product-image-desktop-swiper">
                            <div class="swiper-wrapper">
                                <?php

                                foreach ($_SESSION["imageData"] as $image) {

                                    echo "
                                <div class='swiper-slide'>
                                    <img
                                        src='$image[image_url]'
                                        alt='$image[alt]'
                                        class='mx-auto min-h-[500px] min-w-[500px]'
                                        loading='lazy'
                                    />
                                </div>";

                                }

                                ?>

                            </div>
                            <div class="swiper-pagination"></div>
                            <div class="swiper-button-next hidden md:flex"></div>
                            <div class="swiper-button-prev hidden md:flex"></div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="swiper product-image-desktop-2-swiper">
                            <div class="swiper-wrapper justify-center">
                                <?php

                                foreach ($_SESSION["imageData"] as $image) {

                                    echo "
                                <div class='swiper-slide rounded-lg border'>
                                    <img
                                        src='$image[image_url]'
                                        alt='$image[alt]'
                                        class='mx-auto h-25 w-25'
                                        loading='lazy'
                                    />
                                </div>";

                                }

                                ?>

                            </div>
                            <div class="swiper-button-next hidden md:flex"></div>
                            <div class="swiper-button-prev hidden md:flex"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
