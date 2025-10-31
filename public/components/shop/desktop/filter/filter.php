<div class="col-span-12 lg:col-span-3 row-span-2">

<div
        class="sticky top-32 mb-4 overflow-hidden rounded-lg bg-muted shadow-base"
        id="filter_box"
    >
        <div
            dir="ltr"
            class="flex max-h-[calc(95vh_-_100px)] flex-col overflow-y-auto overflow-x-hidden px-4 py-3"
        >
            <div dir="rtl">
                <!-- Title -->
                <div class="mb-6 flex items-center justify-between">
                    <h3 class="xl:text-lg">فیلتر ها</h3>
                    <button class="btn-primary-nobg py-2 text-sm" id="remove_filters">
                        حذف همه
                    </button>
                </div>
                <ul class="space-y-6">
                    <!-- Search -->
                    <li>
                        <label class="sr-only">Shop search</label>
                        <input
                            class="w-full rounded-lg border-none bg-background px-2 py-3 text-text/90 outline-none placeholder:text-sm placeholder:text-text/60 focus:ring-0 placeholder:"
                            placeholder="جستجو در بین نتایج ..."
                            id="product_search"
                            type="text"
                        />
                    </li>
                    <!-- Price -->
                    <li>
                        <div>
                            <p class="mb-4">محدوده قیمت</p>
                            <div class="space-y-4">
                                <div id="shop-price-slider"></div>
                                <div class="flex items-center justify-between">
                                    <div class="text-primary">
                                <span
                                    class="text-xs font-bold xl:text-sm"
                                    id="shop-price-slider-min"
                                >
                                </span>
                                        <span class="text-xs">تومان</span>
                                    </div>
                                    <div class="text-primary">
                                <span
                                    class="text-xs font-bold xl:text-sm"
                                    id="shop-price-slider-max"
                                >
                                </span>
                                        <span class="text-xs">تومان</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <!-- Categories -->

                    <li class="relative" data-accordion-item>
                        <div
                            class="w-full text-right cursor-pointer"
                            data-accordion-button
                        >
                            <div
                                class="flex items-center justify-between gap-2 text-sm md:text-base"
                            >
                                <span> دسته بندی ها </span>
                                <div class="min-w-fit">
                                    <svg
                                        data-accordion-chevron
                                        class="h-5 w-5 duration-300"
                                    >
                                        <use xlink:href="#chevron-left"></use>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div
                            class="relative max-h-0 overflow-hidden transition-all duration-300"
                            data-accordion-content
                        >
                            <div class="mt-4 max-h-60 overflow-y-auto pl-1">
                                <ul class="space-y-2 rounded-lg">
                                    <li>
                                        <a
                                            class="cat-select cat-select-active  flex items-center gap-x-2 rounded-lg px-4 py-2"
                                            href="#"
                                            data-cat-id="0"
                                        >
                                            <span>همه </span>

                                        </a>
                                    </li>
                                    <?php
                                    \classes\Category::connect();
                                    $conn = \classes\Category::getAllCategories();
                                    if ($conn) {
                                        foreach ($conn as $category) {

                                                if ($category['parent_id'] != 0) {
                                                    echo "<li>
                                                    <a
                                                        class='cat-select flex items-center gap-x-2 rounded-lg px-4 py-2'
                                                        href='#'
                                                        data-cat-id='$category[id]'
                                                            >
                                                        <span> $category[name]  </span>
            
                                                    </a>
                                                    </li>";

                                                }
                                        }
                                    }


                                    ?>

                                </ul>
                            </div>
                        </div>
                    </li>








                    <button id="submit-filter" type="button" class="bg-emerald-600 p-2 w-max rounded-xl  ">اعمال فیلتر</button>
                </ul>
            </div>
        </div>
    </div>
</div>
