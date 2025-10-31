<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
        <?php require "../includes/includes.php"; ?>
    <?php require "../includes/links.html"; ?>
</head>
<body>


    <nav id="header-desktop-navbar" class="container relative flex max-w-[1680px] items-center gap-x-2">
        <ul class="group z-10" id="desktopMegamenuWrapper">
            <div class="relative flex cursor-pointer items-center gap-x-2 pb-2">
                <div>
                    <svg class="h-5 w-5">
                        <use xlink:href="#menu"></use>
                    </svg>
                </div>
                <div>دسته‌ بندی‌ ها</div>
            </div>

            <!-- Mega menu -->

            <div class="absolute top-full w-full max-w-[1000px]">
                <div class="relative rounded-b-lg bg-muted shadow-base" id="desktopMegamenu">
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
                                $catChildrenNames =[];
                                $catChildrenIDS =[];
                                foreach ($catChildren as $categoryID) {


                                    \classes\Category::connect();
                                    $conn = \classes\Category::getCategoryByParentId($categoryID);
                                    foreach ($conn as $subCategoryId) {
                                        $catChildrenNames[] = $subCategoryId["name"];
                                        $catChildrenIDS[$subCategoryId["name"]] = $subCategoryId["id"];
                                    }
                                    \classes\Category::disconnect();


                                    echo "  <div class=''>
 
  
                                    <!-- head -->
                                    <div class='mb-4'>
                                        <a class='flex items-center gap-x-1 py-2 text-sm text-primary' href='product-detail.php?id=#'>
                                            <div>مشاهده همه  </div>
                                            <svg class='h-5 w-5'>
                                                <use xlink:href='#chevron-left'></use>
                                    </svg>
                                        </a>
                                    </div>
                                    <div class='flex grow flex-wrap gap-x-14 gap-y-8'>
                                        <div class='space-y-2'>
                                        ";

                                    foreach ($catChildrenNames as $categoryName) {
                                        echo "
                                         <a class='flex items-center gap-x-2 hover:text-primary' href='product-detail.php?id=#'>
                                                <span class='h-5 w-0.5 rounded-full bg-primary dark:bg-primary'></span>
                                                <div>$categoryName </div>
                                                <svg class='h-5 w-5'>
                                                    <use xlink:href='#chevron-left'></use>
                                                </svg>
                                            </a>
                                        ";

                                   foreach ($catChildrenIDS as$subCategoryName =>$categoryID) {
                                       if ($subCategoryName ==$categoryName){
                                           $conn = \classes\Category::getCategoryByParentId($categoryID);
                                           foreach ($conn as $subCategoryId) {
                                               echo "
                                           <ul>
                                                <li>
                                                    <a class='block py-2 text-sm text-text/90 hover:text-primary' href='product-detail.php?id=#'>
                                                        $subCategoryId[name]
                                                    </a>
                                                </li>

                                            </ul>
                                        ";
                                           }
                                       }

                                   }

                                    }
                                    echo "
                                        
                                         
                                        </div>

                                    </div>
                                </div>";
                                   $catChildrenNames = [];
                                    $catChildrenIDS = [];

                                }


                                ?>

                    </div>
                </div>
            </div>
        </ul>



        <div id="header-desktop-navbar-indicator" class="absolute bottom-0 h-[0.15625rem] z-0 rounded-2xl end-0 transition-all duration-[350ms] w-0" style="width: 121px; left: 1179px; background-color: rgb(16, 185, 129);"></div>
    </nav>










    <li class="relative bg-muted border-b" data-accordion-item>
        <div
                class="w-full px-4 py-3 text-right cursor-pointer"
                data-accordion-button
        >
            <div
                    class="flex items-center justify-between gap-2 text-sm md:text-base"
            >
                <span> مردانه </span>
                <div class="min-w-fit">
                    <svg data-accordion-chevron class="h-5 w-5 duration-300">
                        <use xlink:href="#chevron-left"></use>
                    </svg>
                </div>
            </div>
        </div>
        <div
                class="relative max-h-0 overflow-hidden transition-all duration-300 mr-6 pb-2"
                data-accordion-content
        >
            <ul class="pt-2">
                <li>
                    <a
                            class="flex w-full items-center justify-between rounded-lg py-3 text-sm"
                            href="shop.php"
                    >
                        <span class="flex items-center gap-x-2">
                          <span class="line-clamp-1">همه</span>
                          <svg class="h-5 w-5">
                            <use xlink:href="#chevron-left" />
                          </svg>
                        </span>
                    </a>
                </li>
                <li class="relative" data-accordion-item>
                    <div
                            class="w-full py-3 text-right cursor-pointer"
                            data-accordion-button
                    >
                        <div
                                class="flex items-center justify-between gap-2 text-sm md:text-base"
                        >
                            <span> مردانه </span>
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
                            class="relative max-h-0 overflow-hidden transition-all duration-300 mr-4 pb-2"
                            data-accordion-content
                    >
                        <ul class="pt-2">
                            <li>
                                <a
                                        class="flex w-full items-center justify-between rounded-lg py-3 text-sm"
                                        href="shop.php"
                                >
                              <span class="flex items-center gap-x-2">
                                <span class="line-clamp-1">همه</span>
                                <svg class="h-5 w-5">
                                  <use xlink:href="#chevron-left" />
                                </svg>
                              </span>
                                </a>
                            </li>

                            <li>
                                <a
                                        class="flex w-full items-center justify-between rounded-lg py-3 text-sm"
                                        href="shop.php"
                                >
                              <span class="flex items-center gap-x-2">
                                <span class="line-clamp-1">
                                  دسته بندی اول
                                </span>
                                <svg class="h-5 w-5">
                                  <use xlink:href="#chevron-left" />
                                </svg>
                              </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </li>





</body>
</html>
