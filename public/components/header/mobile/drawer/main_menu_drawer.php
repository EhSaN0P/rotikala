<div
    aria-labelledby="mobile-menu-drawer-navigation-label"
    class="main-scroll fixed right-0 top-0 z-40 h-full w-80 translate-x-full overflow-y-auto bg-muted p-4 pb-20 transition-transform duration-300"
    id="mobile-menu-drawer-navigation"
    tabindex="-1"
>
    <div
        class="mb-6 flex items-center justify-between gap-x-4 border-b pb-5"
    >
        <!-- Logo -->
        <div>
            <a href="index.php">
                <img
                    alt=""
                    class="h-10 w-full rounded-lg"
                    src="../assets/images/logo.svg"
                />
            </a>
        </div>

        <!-- Close Button -->
        <button
            aria-controls="mobile-menu-drawer-navigation"
            class=" "
            data-drawer-hide="mobile-menu-drawer-navigation"
            type="button"
        >
            <svg class="h-5 w-5">
                <use xlink:href="#close" />
            </svg>

            <span class="sr-only">Close menu</span>
        </button>
    </div>
    <!-- Mobile Toggle Theme -->
    <div class="mb-4">
        <div
            class="flex cursor-pointer items-center gap-x-2 rounded-lg px-4 py-3 text-primary"
            id="toggleThemeMobile"
        >
            <div>
                <div class="dark:hidden">
                    <svg class="h-6 w-6">
                        <use xlink:href="#moon" />
                    </svg>
                </div>
                <div class="hidden dark:block">
                    <svg class="h-6 w-6">
                        <use xlink:href="#sun" />
                    </svg>
                </div>
            </div>

            <div
                class="flex items-center justify-between"
                id="themeText"
            ></div>
        </div>
    </div>
    <!-- Mobile Toggle Theme -->

    <div class="overflow-y-auto">
        <ul class="space-y-4">
            <!--main_drawer_list_items-->
            <?php require_once "main_drawer_list_items.php" ?>
            <!--main_drawer_list_items-->

            <!-- Shop -->
            <li>
                <div class="flex items-center">
                    <div class="h-px w-full grow rounded-full bg-border"></div>

                    <div class="p-2 text-text/80">
                    <span class="flex items-center gap-x-2">
                      <svg class="h-6 w-6">
                        <use xlink:href="#order" />
                      </svg>
                    </span>
                    </div>
                    <div class="h-px w-full grow rounded-full bg-border"></div>
                </div>
            </li>

            <!-- Categories -->
            <?php require_once "drawer_categories.php" ?>
            <!-- Categories -->

        </ul>
    </div>
</div>
