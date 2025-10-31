
<!--  Main -->

<main class="flex-grow bg-background pb-14 pt-36 xs:pt-36">
    <div class="container relative">


        <!-- Mobile Options Section -->
        <?php require_once "mobile/mobile_options.php"?>
        <!-- Mobile Options Section -->

        <div class="grid grid-cols-12 grid-rows-[60px_min(500px,_1fr)] gap-4">


            <!-- Desktop Filter Section -->
            <?php require_once "desktop/filter/filter.php"?>
            <!-- Desktop Filter Section -->


            <div class="col-span-12 md:col-span-12 lg:col-span-9 space-y-4">

                <!-- Desktop Sort Section -->
                <?php require_once "desktop/sort/sort.php"?>
                <!-- Desktop Sort Section -->

                <!--Filter Products Grid -->
                <?php require_once "desktop/filter_products/filter_products.php"?>
                <!--Filter Products Grid -->

                <!-- Pagination -->
                <?php require_once "desktop/pagination/pagination.php"?>
                <!-- Pagination -->


            </div>
        </div>


    </div>
</main>


<!--  Main -->











<!--custom script-->
<script src="../assets/scripts/shop/shop.js"></script>
<!-- shop ajax request handler-->
<script src="../assets/scripts/shop/request_handler.js"></script>




