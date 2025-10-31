<?php
// ajax_request_handler.php

require_once "../classes/Table.php" ;
require_once "../classes/Product.php" ;






$sort = $_POST['sort'] ?? 1;
$minP = $_POST['minP'] ?? 0;
$maxP = $_POST['maxP'] ?? 0;
$category = $_POST['category'] ?? 0;
$searchKey = $_POST['searchKey'] ?? "";
$currentPage = $_POST['currentPage'] ?? 1;





$result = \classes\Product::getFilteredProducts($sort, $minP, $maxP, $category, $searchKey, $currentPage);




foreach ($result["data"] as $row) {
    // محاسبه قیمت نهایی بعد از تخفیف
    $final_price = $row['price'];
    if ($row['discount_percent'] > 0) {
        $final_price = $row['price'] - ($row['price'] * $row['discount_percent'] / 100);
    }

    echo "
    <div
        class='border-gradient group relative rounded-base p-px before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-base'
    >
    
        <div class='relative rounded-xl bg-muted p-2 shadow-base md:p-5'>
            <!-- image -->
            <div class='mb-2 md:mb-5' draggable='false'>
                <a href='product-detail.php?product_id={$row['id']}'>
                    <img
                        alt='{$row['title']}'
                        class='mx-auto w-32 rounded-lg md:w-auto'
                        src='../assets/images/products/p8.png'
                    />
                </a>
            </div>
            <!-- title -->
            <div class='mb-1'>
                <a
                    class='line-clamp-2 h-10 text-sm md:h-12 md:text-base'
                    href='../product-detail.php?slug={$row['slug']}'
                >
                    {$row['title']}
                </a>
            </div>
            <!-- Prices -->
            <div class='flex flex-col'>
                <!-- Old price -->
                <div class='h-5 text-left'>";

    if ($row['discount_percent'] > 0) {
        echo "<del class='text-xs text-text/60 decoration-warning xs:text-sm md:text-base'>"
            . number_format($row['price']) .
            "</del>";
    }

    echo "
                </div>
                <div class='flex items-center justify-between'>
                    <div>";
    if ($row['discount_percent'] > 0) {
        echo "<p class='w-7 rounded-full bg-warning py-px text-center text-xs text-white xs:w-9 xs:text-sm'>
                                    {$row['discount_percent']}%
                                  </p>";
    }
    echo "
                    </div>
                    <!-- New price -->
                    <div class='text-xs font-bold text-primary xs:text-sm md:text-base'>
                        " . number_format($final_price) . "
                        <span class='text-xs font-light md:text-sm'>تومان</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    ";
}




echo "<input type='hidden' id='total_items' value='$result[total_items]' />";
echo "<input type='hidden' id='limit' value='$result[limit]' />";
echo "<input type='hidden' id='current_page_const' value='$result[current_page]' />";

if (empty($result["data"])) {
    echo "<p class='text-center text-gray-500 py-10'>محصولی یافت نشد</p>";
}


