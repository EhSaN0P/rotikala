<div class="flex h-[450px] max-h-[450px] w-full overflow-hidden rounded-b-lg pt-0.5">
    <!-- Right side -->
    <div class="main-scroll w-50 overflow-y-auto bg-background" dir="ltr">
        <ul dir="rtl" id="mega-menu-parents">



            <?php
            $catChildren =[];
            \classes\Category::connect();
            $conn = \classes\Category::getCategoryByParentId(0);
            foreach ($conn as $category) {
                echo "<li class=''>
                                    <a class='flex py-4 pr-4' href='../shop.php'>
                                        $category[name]
                                    </a>
                                </li>";
                $catChildren[] = $category["id"];
            }

            \classes\Category::disconnect();


            ?>


        </ul>
    </div>

    <div class="main-scroll h-[450px] max-h-[450px] w-full overflow-auto" dir="ltr">
        <div class="flex grow p-5" dir="rtl" id="mega-menu-childs">
            <!--   start   -->



            <?php
            foreach ($catChildren as $categoryID) {
                \classes\Category::connect();
                $subCategories = \classes\Category::getCategoryByParentId($categoryID);
                \classes\Category::disconnect();

                echo "
    <div class=''>
        <!-- head -->
        <div class='mb-4'>
            <a class='flex items-center gap-x-1 py-2 text-sm text-primary' href='product-detail.php?id=$categoryID'>
                <div>مشاهده همه</div>
                <svg class='h-5 w-5'>
                    <use xlink:href='#chevron-left'></use>
                </svg>
            </a>
        </div>
        <div class='flex grow flex-wrap gap-x-14 gap-y-8'>
    ";

                // حالا هر subCategory (مثلاً "لباس زنانه") یه ستون جدا میشه
                foreach ($subCategories as $subCat) {
                    echo "
            <div class='space-y-2'>
                <a class='flex items-center gap-x-2 hover:text-primary' href='product-detail.php?id={$subCat['id']}'>
                    <span class='h-5 w-0.5 rounded-full bg-primary dark:bg-primary'></span>
                    <div>{$subCat['name']}</div>
                    <svg class='h-5 w-5'>
                        <use xlink:href='#chevron-left'></use>
                    </svg>
                </a>
        ";

                    // زیرمجموعه‌های هر subCategory (مثلاً “شلوار”، “پیراهن”، ...)
                    \classes\Category::connect();
                    $childSubs = \classes\Category::getCategoryByParentId($subCat['id']);
                    \classes\Category::disconnect();

                    if (!empty($childSubs)) {
                        echo "<ul>";
                        foreach ($childSubs as $child) {
                            echo "
                    <li>
                        <a class='block py-2 text-sm text-text/90 hover:text-primary' href='product-detail.php?id={$child['id']}'>
                            {$child['name']}
                        </a>
                    </li>
                ";
                        }
                        echo "</ul>";
                    }

                    echo "</div>"; // بستن ستون
                }

                echo "
        </div>
    </div>";
            }
            ?>

        </div>
    </div>
</div>
