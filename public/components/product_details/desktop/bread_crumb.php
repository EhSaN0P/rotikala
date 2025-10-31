<?php


?>


<div class="mb-6">
    <nav
        aria-label="Breadcrumb"
        class="w-fit rounded-lg bg-muted px-4 py-4 shadow-base"
    >
        <ol
            class="flex flex-wrap items-center justify-center gap-x-2 gap-y-4"
        >
            <li class="flex items-center gap-x-2">
                <a
                    href="index.php"
                    class="text-sm text-text/90 hover: hover:"
                >
                    روتی کالا


                </a>
                <span class="text-text/90">
                      <svg class="h-5 w-5">
                        <use xlink:href="#chevron-left" />
                      </svg>
                    </span>
            </li>
            <li class="flex items-center gap-x-2">
                <a href="shop.php?id=<?= $_SESSION["productCatName"]["id"] ?>" class="text-sm text-text/90 hover: hover:">
                    <?= $_SESSION["productCatName"]["name"] ?>
                </a>
                <span class="text-text/90">
                      <svg class="h-5 w-5">
                        <use xlink:href="#chevron-left" />
                      </svg>
                    </span>
            </li>

            <li>
                <a href="#" class="text-sm text-text/90 hover: hover:">
                   <?= $_SESSION["baseData"]["title"] ?>
                </a>
            </li>
        </ol>
    </nav>
</div>
