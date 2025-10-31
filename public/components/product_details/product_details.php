
<?php
use classes\Product;
use classes\Category;
use classes\Comments;
use classes\CommentsContent;



if(isset($_GET["product_id"]) and is_numeric($_GET["product_id"])) {
    $id = $_GET["product_id"];

    Product::connect();
    $baseData = Product::getProductById($id);
    $attrData = Product::getProductAttributes($id);
    $optionData = Product::getProductOptions($id);
    $imageData = Product::getProductImages($id);
    $productCatName = Product::getCatNameByProductId($baseData["category_id"]);
    $relatedProducts = Product::getRelatedProductsByID($id);
    Product::disconnect();








    $_SESSION["baseData"] = $baseData;
    $_SESSION["attrData"] = $attrData;
    $_SESSION["imageData"] = $imageData;
    $_SESSION["optionData"] = $optionData;
    $_SESSION["productCatName"] = $productCatName;
    $_SESSION["relatedProducts"] = $relatedProducts;




}

else{
    header("location: shop.php");
}



?>


<main class="grow bg-background pb-14 pt-36 xs:pt-36">
    <div class="container">
        <!-- Desktop Product Detail -->
        <?php require_once "desktop/product_detail.php"?>
        <!-- Mobile Product Detail-->
        <?php require_once "mobile/product_detail.php"?>

        <!--related products-->
        <?php require_once "related_products.php"?>

        <!-- description / specs / commment  link -->
        <div class="rounded-lg bg-muted p-4 shadow-base">
            <div class="mb-6">
                <ul
                        class="-mb-px flex justify-between gap-x-2 border-b text-center text-sm font-medium xs:justify-start xs:gap-x-4 xs:text-base"
                >
                    <li>
                        <a
                                href="#description"
                                class="inline-block rounded-t-lg border-b-2 border-transparent px-2 pb-2 hover: text-text/90 dark:hover:text-zinc-300"
                        >
                            معرفی
                        </a>
                    </li>
                    <li>
                        <a
                                href="#specs"
                                class="inline-block rounded-t-lg border-b-2 border-transparent px-2 pb-2 hover: text-text/90 dark:hover:text-zinc-300"
                        >
                            مشخصات
                        </a>
                    </li>
                    <li>
                        <a
                                href="#comments"
                                class="relative inline-block rounded-t-lg border-b-2 border-transparent px-2 pb-2 hover: text-text/90 dark:hover:text-zinc-300"
                        >
                            دیدگاه ها
                            <span
                                    class="absolute -left-5 -top-4 flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs text-white dark:bg-emerald-600 xs:text-sm"
                            >
                      <?php
                      Comments::connect();
                     echo Comments::countParentComments($_GET["product_id"]);
                      ?>
                    </span>
                        </a>
                    </li>
                </ul>
            </div>
        <!-- description / specs / commment  link-->

            <div class="space-y-16 divide-y">

                <?php require_once "description.php"?>

                <?php require_once "attr.php" ?>

                <?php require_once "comments.php" ?>

            </div>


        </div>













    </div>
</main>
<!-- Product Gallery modal -->
<?php require_once "gallery/gallery.php"?>

<!-- Mobile Spec modal -->
<?php require_once "mobile/spec_modal.php"?>
<!-- Mobile Description modal -->
<?php require_once "mobile/description.php"?>



<script src="../assets/scripts/product_details/product_details.js"></script>

