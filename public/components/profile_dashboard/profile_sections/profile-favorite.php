<?php
$userData = "";
if (isset($_SESSION['user_id']) and !empty($_SESSION)) {
    $userData = Users::getUserDataById($_SESSION['user_id']);
}
?>
      <main class="grow bg-background pb-14 pt-36 xs:pt-36">
        <div class="container">
          <div class="grid grid-cols-12 gap-4">
            <!-- sidebar -->
            <div class="col-span-12 lg:col-span-3">
              <!-- Desktop sidebar -->
              <div
                class="sticky top-32 hidden w-full overflow-hidden rounded-lg bg-muted shadow-base lg:block"
              >
                <div
                  dir="ltr"
                  class="max-h-[calc(90vh_-_100px)] overflow-y-auto p-4 xl:p-6"
                >
                  <div dir="rtl">
                    <!-- Head -->
                      <?php require_once"parts/head.php" ?>
                    <ul class="space-y-1">
                      <li>
                        <a
                          href="profile-dashboard.php"
                          class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                        >
                          <div class="flex items-center gap-x-4">
                            <svg class="h-6 w-6">
                              <use xlink:href="#home" />
                            </svg>
                            <div>پیشخوان</div>
                          </div>
                        </a>
                      </li>
                      <li>
                        <a
                          href="profile-orders.php"
                          class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                        >
                          <div class="flex items-center gap-x-4">
                            <svg class="h-6 w-6">
                              <use xlink:href="#order" />
                            </svg>
                            <div>سفارش ها</div>
                          </div>
                        </a>
                      </li>
                      <li>
                        <a
                          href="profile-favorite.php"
                          class="profile-menu profile-menu-active flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                        >
                          <div class="flex items-center gap-x-4">
                            <svg class="h-6 w-6">
                              <use xlink:href="#heart" />
                            </svg>
                            <div>علاقه‌مندی ها</div>
                          </div>
                        </a>
                      </li>
                      <li>
                        <a
                          href="profile-recent.php"
                          class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                        >
                          <div class="flex items-center gap-x-4">
                            <svg class="h-6 w-6">
                              <use xlink:href="#recent" />
                            </svg>
                            <div>بازدید های اخیر</div>
                          </div>
                        </a>
                      </li>
                      <li>
                        <a
                          href="profile-notification.php"
                          class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                        >
                          <div class="flex items-center gap-x-4">
                            <svg class="h-6 w-6">
                              <use xlink:href="#notification" />
                            </svg>
                            <div>پیام ها</div>
                          </div>
                          <div
                            class="flex h-6 w-6 items-center justify-center rounded-lg bg-primary text-sm font-bold text-white dark:bg-emerald-600"
                          >
                            10
                          </div>
                        </a>
                      </li>
                      <li>
                        <a
                          href="profile-address.php"
                          class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                        >
                          <div class="flex items-center gap-x-4">
                            <svg class="h-6 w-6">
                              <use xlink:href="#address" />
                            </svg>
                            <div>آدرس ها</div>
                          </div>
                        </a>
                      </li>
                      <li>
                        <a
                          href="profile-edit.php"
                          class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
                        >
                          <div class="flex items-center gap-x-4">
                            <svg class="h-6 w-6">
                              <use xlink:href="#user-setting" />
                            </svg>
                            <div>اطلاعات حساب کاربری</div>
                          </div>
                        </a>
                      </li>
                      <li>
                        <a
                          class="flex items-center justify-between rounded-lg p-4 text-red-500 hover:bg-warning/10 dark:text-red-400 dark:hover:bg-red-400/10"
                          href="#"
                        >
                          <div class="flex items-center gap-x-2">
                            <svg class="h-6 w-6">
                              <use xlink:href="#exit"></use>
                            </svg>
                            <span> خروج </span>
                          </div>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <!-- Mobile menu -->
                <?php require_once"parts/head_mobile.php" ?>
            </div>

            <!-- content -->
            <div class="col-span-12 lg:col-span-9">
              <div class="rounded-lg bg-muted p-5 shadow-base">
                <div
                  class="mb-16 flex flex-col items-center justify-between gap-y-8 xs:flex-row"
                >
                  <!-- Title -->
                  <h1 class="relative w-fit text-xl font-medium">
                    علاقه‌مندی های شما
                    <span
                      class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"
                    >
                    </span>
                  </h1>

                  <button class="btn-red w-full px-4 py-2 xs:w-fit">
                    حذف همه
                  </button>
                </div>
                <div
                  class="mb-8 grid grid-cols-2 gap-1 gap-y-2 xs:gap-4 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                >
                  <!-- Product Favorite Card -->
                  <div
                    class="border-gradient group relative rounded-base border p-px before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-base"
                  >
                    <div
                      class="relative rounded-xl bg-muted p-2 shadow-base md:p-5"
                    >
                      <!-- image -->
                      <div class="mb-2 md:mb-5" draggable="false">
                        <a href="product-detail.php">
                          <img
                            alt=""
                            class="mx-auto w-32 rounded-lg md:w-auto"
                            src="./assets/images/products/p8.png"
                          />
                        </a>
                      </div>
                      <!-- title -->
                      <div class="mb-2">
                        <a
                          class="line-clamp-2 h-10 text-sm md:h-12 md:text-base"
                          href="product-detail.php"
                        >
                          کیف دوشی زنانه درسا مدل 49787
                        </a>
                      </div>
                      <div class="flex items-center justify-between">
                        <div
                          class="text-sm font-medium text-primary xs:text-base"
                        >
                          موجود
                        </div>
                        <button
                          type="button"
                          class="flex h-10 w-10 items-center justify-center rounded-full bg-background text-red-500 transition-all duration-200 hover:bg-warning hover:text-gray-100 dark:text-red-400 dark:hover:bg-red-400 dark:hover:text-black"
                        >
                          <svg class="h-6 w-6">
                            <use xlink:href="#trash" />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                  <!-- Product Favorite Card -->
                  <div
                    class="border-gradient group relative rounded-base border p-px before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-base"
                  >
                    <div
                      class="relative rounded-xl bg-muted p-2 shadow-base md:p-5"
                    >
                      <!-- image -->
                      <div class="mb-2 md:mb-5" draggable="false">
                        <a href="product-detail.php">
                          <img
                            alt=""
                            class="mx-auto w-32 rounded-lg md:w-auto"
                            src="./assets/images/products/p8.png"
                          />
                        </a>
                      </div>
                      <!-- title -->
                      <div class="mb-2">
                        <a
                          class="line-clamp-2 h-10 text-sm md:h-12 md:text-base"
                          href="product-detail.php"
                        >
                          کیف دوشی زنانه درسا مدل 49787
                        </a>
                      </div>
                      <div class="flex items-center justify-between">
                        <div
                          class="text-sm font-medium text-red-500 dark:text-red-400 xs:text-base"
                        >
                          ناموجود
                        </div>
                        <button
                          type="button"
                          class="flex h-10 w-10 items-center justify-center rounded-full bg-background text-red-500 transition-all duration-200 hover:bg-warning hover:text-gray-100 dark:text-red-400 dark:hover:bg-red-400 dark:hover:text-black"
                        >
                          <svg class="h-6 w-6">
                            <use xlink:href="#trash" />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Product Favorite Card -->
                  <div
                    class="border-gradient group relative rounded-base border p-px before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-base"
                  >
                    <div
                      class="relative rounded-xl bg-muted p-2 shadow-base md:p-5"
                    >
                      <!-- image -->
                      <div class="mb-2 md:mb-5" draggable="false">
                        <a href="product-detail.php">
                          <img
                            alt=""
                            class="mx-auto w-32 rounded-lg md:w-auto"
                            src="./assets/images/products/p8.png"
                          />
                        </a>
                      </div>
                      <!-- title -->
                      <div class="mb-2">
                        <a
                          class="line-clamp-2 h-10 text-sm md:h-12 md:text-base"
                          href="product-detail.php"
                        >
                          کیف دوشی زنانه درسا مدل 49787
                        </a>
                      </div>
                      <div class="flex items-center justify-between">
                        <div
                          class="text-sm font-medium text-primary xs:text-base"
                        >
                          موجود
                        </div>
                        <button
                          type="button"
                          class="flex h-10 w-10 items-center justify-center rounded-full bg-background text-red-500 transition-all duration-200 hover:bg-warning hover:text-gray-100 dark:text-red-400 dark:hover:bg-red-400 dark:hover:text-black"
                        >
                          <svg class="h-6 w-6">
                            <use xlink:href="#trash" />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Product Favorite Card -->
                  <div
                    class="border-gradient group relative rounded-base border p-px before:absolute before:-inset-px before:h-[calc(100%+2px)] before:w-[calc(100%+2px)] before:rounded-base"
                  >
                    <div
                      class="relative rounded-xl bg-muted p-2 shadow-base md:p-5"
                    >
                      <!-- image -->
                      <div class="mb-2 md:mb-5" draggable="false">
                        <a href="product-detail.php">
                          <img
                            alt=""
                            class="mx-auto w-32 rounded-lg md:w-auto"
                            src="./assets/images/products/p8.png"
                          />
                        </a>
                      </div>
                      <!-- title -->
                      <div class="mb-2">
                        <a
                          class="line-clamp-2 h-10 text-sm md:h-12 md:text-base"
                          href="product-detail.php"
                        >
                          کیف دوشی زنانه درسا مدل 49787
                        </a>
                      </div>
                      <div class="flex items-center justify-between">
                        <div
                          class="text-sm font-medium text-primary xs:text-base"
                        >
                          موجود
                        </div>
                        <button
                          type="button"
                          class="flex h-10 w-10 items-center justify-center rounded-full bg-background text-red-500 transition-all duration-200 hover:bg-warning hover:text-gray-100 dark:text-red-400 dark:hover:bg-red-400 dark:hover:text-black"
                        >
                          <svg class="h-6 w-6">
                            <use xlink:href="#trash" />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Pagination -->
                <div
                  class="flex items-center justify-center gap-x-4 md:justify-end"
                >
                  <!-- Previous page-->
                  <a
                    class="pagination-button flex items-center justify-center"
                    href="#"
                  >
                    <svg class="h-6 w-6">
                      <use xlink:href="#chevron-right"></use>
                    </svg>
                  </a>

                  <!-- Pages -->
                  <div class="flex items-center gap-x-2">
                    <a
                      class="pagination-button pagination-button-active"
                      href="#"
                    >
                      1
                    </a>
                    <p class="text-sm text-text/60">...</p>

                    <a class="pagination-button" href="#"> 3 </a>
                    <a class="pagination-button" href="#"> 4 </a>

                    <p class="text-sm text-text/60">...</p>

                    <a class="pagination-button" href="#"> 10 </a>
                  </div>
                  <!-- Next page-->
                  <a
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-muted transition-all duration-200 hover:bg-primary hover:text-white dark:hover:bg-emerald-600"
                    href="#"
                  >
                    <svg class="h-6 w-6">
                      <use xlink:href="#chevron-left"></use>
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
      <!-- Mobile Profile Menu Drawer -->
      <div
        aria-labelledby="profile-menu-drawer-navigation-label"
        class="fixed bottom-0 left-0 right-0 z-40 w-full translate-y-full rounded-t-3xl bg-muted transition-transform duration-300"
        id="profile-menu-drawer-navigation"
        tabindex="-1"
      >
        <div
          class="flex items-center justify-between gap-x-4 border-b p-4 pb-5"
        >
          <h5 class="text-lg text-text/90">منوی پنل کاربری</h5>
          <button
            aria-controls="user-account-drawer-navigation"
            class="inline-flex items-center rounded-lg bg-transparent p-1.5 text-sm text-text/90 hover:bg-zinc-100 hover:text-gray-900 dark:hover:bg-black dark:hover:text-white"
            data-drawer-hide="profile-menu-drawer-navigation"
            type="button"
          >
            <svg class="h-5 w-5">
              <use xlink:href="#close" />
            </svg>

            <span class="sr-only">Close menu</span>
          </button>
        </div>
        <div class="p-4">
          <ul class="space-y-1">
            <li>
              <a
                href="profile-dashboard.php"
                class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
              >
                <div class="flex items-center gap-x-4">
                  <svg class="h-6 w-6">
                    <use xlink:href="#home" />
                  </svg>
                  <div>پیشخوان</div>
                </div>
              </a>
            </li>
            <li>
              <a
                href="profile-orders.php"
                class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
              >
                <div class="flex items-center gap-x-4">
                  <svg class="h-6 w-6">
                    <use xlink:href="#order" />
                  </svg>
                  <div>سفارش ها</div>
                </div>
              </a>
            </li>
            <li>
              <a
                href="profile-favorite.php"
                class="profile-menu profile-menu-active flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
              >
                <div class="flex items-center gap-x-4">
                  <svg class="h-6 w-6">
                    <use xlink:href="#heart" />
                  </svg>
                  <div>علاقه‌مندی ها</div>
                </div>
              </a>
            </li>

            <li>
              <a
                href="profile-recent.php"
                class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
              >
                <div class="flex items-center gap-x-4">
                  <svg class="h-6 w-6">
                    <use xlink:href="#recent" />
                  </svg>
                  <div>بازدید های اخیر</div>
                </div>
              </a>
            </li>
            <li>
              <a
                href="profile-notification.php"
                class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
              >
                <div class="flex items-center gap-x-4">
                  <svg class="h-6 w-6">
                    <use xlink:href="#notification" />
                  </svg>
                  <div>پیام ها</div>
                </div>
                <div
                  class="flex h-6 w-6 items-center justify-center rounded-lg bg-primary text-sm font-bold text-white dark:bg-emerald-600"
                >
                  10
                </div>
              </a>
            </li>
            <li>
              <a
                href="profile-address.php"
                class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
              >
                <div class="flex items-center gap-x-4">
                  <svg class="h-6 w-6">
                    <use xlink:href="#address" />
                  </svg>
                  <div>آدرس ها</div>
                </div>
              </a>
            </li>
            <li>
              <a
                href="profile-edit.php"
                class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
              >
                <div class="flex items-center gap-x-4">
                  <svg class="h-6 w-6">
                    <use xlink:href="#user-setting" />
                  </svg>
                  <div>اطلاعات حساب کاربری</div>
                </div>
              </a>
            </li>
            <li>
              <a
                class="flex items-center justify-between rounded-lg p-4 text-red-500 hover:bg-warning/10 dark:text-red-400 dark:hover:bg-red-400/10"
                href="#"
              >
                <div class="flex items-center gap-x-2">
                  <svg class="h-6 w-6">
                    <use xlink:href="#exit"></use>
                  </svg>
                  <span> خروج </span>
                </div>
              </a>
            </li>
          </ul>
        </div>
      </div>
