<?php
use classes\Category;
$categories = Category::getCategoryByParentId(0); // یا هر parent_id که دسته‌های اصلی رو برمی‌گردونه
?>




<section class="mb-8">
    <div class="container relative">
        <div
            class="flex flex-wrap items-center justify-center gap-8 lg:justify-between"
        >
            <!-- Category -->

          <?php
          foreach ($categories as $category) {
              echo "
                <a
                class='relative flex w-25 flex-col items-center justify-between gap-y-1.5 sm:w-auto sm:gap-y-2.5'
                href='./shop.html'
            >
                <div
                    class='border-gradient group relative rounded-full p-px before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-full'
                >
                    <img
                        alt=''
                        class='relative h-25 w-25 rounded-full'
                        src='$category[image_url]'
                    />
                </div>
                <p class='line-clamp-2 h-10 text-center text-sm sm:text-base'>
                    $category[name]
                </p>
            </a>
              
              
              ";

          }

          ?>

        </div>
    </div>
</section>