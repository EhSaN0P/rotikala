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
                          href=profile-dashboard.php"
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
                          class="profile-menu profile-menu-active flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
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
                          class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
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
                <!-- Title -->
                <h1 class="relative mb-16 w-fit text-xl font-medium">
                  سفارشات شما
                  <span
                    class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"
                  >
                  </span>
                </h1>

                <div class="mb-8">
                  <div
                    class="mb-8 flex flex-wrap items-center justify-between gap-4"
                  >
                    <h2 class="flex items-center gap-x-4 text-lg text-text/90">
                      <span class="h-2 w-2 rounded-full bg-primary"></span>
                      سفارشات در انتظار پرداخت
                    </h2>
                  </div>
                  <div class="space-y-4">
                    <!-- order item -->
                    <div>
                      <a href="profile-orders-detail-pending.php">
                        <div class="rounded-lg border p-4 shadow-base">
                          <!-- head -->

                          <div class="flex items-center justify-between pb-6">
                            <div
                              class="flex items-center gap-x-2 text-yellow-500 dark:text-yellow-400"
                            >
                              <svg class="h-6 w-6">
                                <use xlink:href="#warning" />
                              </svg>
                              <p class="font-medium md:text-lg">
                                در انتظار پرداخت
                              </p>
                            </div>

                            <svg class="h-6 w-6">
                              <use xlink:href="#chevron-left" />
                            </svg>
                          </div>

                          <!-- conent -->
                          <div
                            class="flex flex-col gap-6 lg:flex-row lg:justify-between xl:gap-16"
                          >
                            <div class="flex flex-col gap-4 md:flex-row">
                              <div
                                class="flex items-center justify-between gap-x-2 md:justify-start"
                              >
                                <div class="text-sm text-text/60 md:text-base">
                                  زمان باقیمانده
                                </div>
                                <div
                                  class="text-sm text-red-500 dark:text-red-400 md:text-base"
                                >
                                  10 دقیقه
                                </div>
                              </div>
                              <div
                                class="flex items-center justify-between gap-x-2 md:justify-start"
                              >
                                <div class="text-sm text-text/60 md:text-base">
                                  شماره سفارش
                                </div>
                                <div class="text-sm text-text/90 md:text-base">
                                  #102030
                                </div>
                              </div>
                              <div
                                class="flex items-center justify-between gap-x-2 md:justify-start"
                              >
                                <div class="text-sm text-text/60 md:text-base">
                                  مبلغ کل
                                </div>
                                <div class="text-primary">
                                  <span class="font-bold md:text-lg"
                                    >1,800,000</span
                                  >
                                  <span class="text-sm md:text-base"
                                    >تومان</span
                                  >
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                    <!-- order item -->
                    <div>
                      <a href="profile-orders-detail-pending.php">
                        <div class="rounded-lg border p-4 shadow-base">
                          <!-- head -->

                          <div class="flex items-center justify-between pb-6">
                            <div
                              class="flex items-center gap-x-2 text-yellow-500 dark:text-yellow-400"
                            >
                              <svg class="h-6 w-6">
                                <use xlink:href="#warning" />
                              </svg>
                              <p class="font-medium md:text-lg">
                                در انتظار پرداخت
                              </p>
                            </div>

                            <svg class="h-6 w-6">
                              <use xlink:href="#chevron-left" />
                            </svg>
                          </div>

                          <!-- conent -->
                          <div
                            class="flex flex-col gap-6 lg:flex-row lg:justify-between xl:gap-16"
                          >
                            <div class="flex flex-col gap-4 md:flex-row">
                              <div
                                class="flex items-center justify-between gap-x-2 md:justify-start"
                              >
                                <div class="text-sm text-text/60 md:text-base">
                                  زمان باقیمانده
                                </div>
                                <div
                                  class="text-sm text-red-500 dark:text-red-400 md:text-base"
                                >
                                  2 دقیقه
                                </div>
                              </div>
                              <div
                                class="flex items-center justify-between gap-x-2 md:justify-start"
                              >
                                <div class="text-sm text-text/60 md:text-base">
                                  شماره سفارش
                                </div>
                                <div class="text-sm text-text/90 md:text-base">
                                  #102030
                                </div>
                              </div>
                              <div
                                class="flex items-center justify-between gap-x-2 md:justify-start"
                              >
                                <div class="text-sm text-text/60 md:text-base">
                                  مبلغ کل
                                </div>
                                <div class="text-primary">
                                  <span class="font-bold md:text-lg"
                                    >1,800,000</span
                                  >
                                  <span class="text-sm md:text-base"
                                    >تومان</span
                                  >
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
                <div class="mb-8">
                  <div
                    class="mb-8 flex flex-wrap items-center justify-between gap-4"
                  >
                    <h2 class="flex items-center gap-x-4 text-lg text-text/90">
                      <span class="h-2 w-2 rounded-full bg-primary"></span>
                      سفارشات
                    </h2>
                  </div>
                  <!-- Filter  Tabs -->
                  <div class="mb-8">
                    <ul
                      class="-mb-px flex justify-between gap-x-2 overflow-x-auto text-center text-sm font-medium scrollbar-thumb-transparent xs:justify-start xs:gap-x-4 xs:text-base"
                      data-tabs-toggle="#ordersFilterTab"
                      id="ordersFilterTab"
                      role="tablist"
                    >
                      <li role="presentation">
                        <button
                          aria-controls="filter-current"
                          aria-selected="false"
                          class="flex items-center gap-x-2 whitespace-nowrap rounded-t-lg border-b-2 border-transparent px-2 pb-2 hover: text-text/90 dark:hover:text-zinc-300"
                          data-tabs-target="#filter-current"
                          id="filter-current-tab"
                          role="tab"
                          type="button"
                        >
                          فعلی
                          <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-primary text-base text-white dark:bg-emerald-600"
                          >
                            0
                          </span>
                        </button>
                      </li>
                      <li role="presentation">
                        <button
                          aria-controls="filter-delivered"
                          aria-selected="false"
                          class="flex items-center gap-x-2 whitespace-nowrap rounded-t-lg border-b-2 border-transparent px-2 pb-2 hover: text-text/90 dark:hover:text-zinc-300"
                          data-tabs-target="#filter-delivered"
                          id="filter-delivered-tab"
                          role="tab"
                          type="button"
                        >
                          تحویل شده
                          <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-primary text-base text-white dark:bg-emerald-600"
                          >
                            0
                          </span>
                        </button>
                      </li>
                      <li role="presentation">
                        <button
                          aria-controls="filter-canceled"
                          aria-selected="false"
                          class="flex items-center gap-x-2 whitespace-nowrap rounded-t-lg border-b-2 border-transparent px-2 pb-2 hover: text-text/90 dark:hover:text-zinc-300"
                          data-tabs-target="#filter-canceled"
                          id="filter-canceled-tab"
                          role="tab"
                          type="button"
                        >
                          لغو شده
                          <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-primary text-base text-white dark:bg-emerald-600"
                          >
                            0
                          </span>
                        </button>
                      </li>
                      <li role="presentation">
                        <button
                          aria-controls="filter-returned"
                          aria-selected="false"
                          class="flex items-center gap-x-2 whitespace-nowrap rounded-t-lg border-b-2 border-transparent px-2 pb-2 hover: text-text/90 dark:hover:text-zinc-300"
                          data-tabs-target="#filter-returned"
                          id="filter-returned-tab"
                          role="tab"
                          type="button"
                        >
                          مرجوع شده
                          <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-primary text-base text-white dark:bg-emerald-600"
                          >
                            0
                          </span>
                        </button>
                      </li>
                    </ul>
                  </div>

                  <div id="ordersFilterTab">
                    <div
                      aria-labelledby="filter-current-tab"
                      class="hidden"
                      id="filter-current"
                      role="tabpanel"
                    >
                      <div class="mb-8 space-y-4">
                        <!-- empty message -->
                        <div class="flex justify-center">
                          <div
                            class="flex flex-col items-center justify-center gap-y-4 text-text/60"
                          >
                            <svg class="h-20 w-20">
                              <use xlink:href="#order-off" />
                            </svg>
                            <p class="md:text-xl">
                              لیست سفارش های شما خالی میباشد
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      aria-labelledby="filter-delivered-tab"
                      class="hidden"
                      id="filter-delivered"
                      role="tabpanel"
                    >
                      <div class="mb-8 space-y-4">
                        <!-- empty message -->
                        <div class="flex justify-center">
                          <div
                            class="flex flex-col items-center justify-center gap-y-4 text-text/60"
                          >
                            <svg class="h-20 w-20">
                              <use xlink:href="#order-off" />
                            </svg>
                            <p class="md:text-xl">
                              لیست سفارش های شما خالی میباشد
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      aria-labelledby="filter-canceled-tab"
                      class="hidden"
                      id="filter-canceled"
                      role="tabpanel"
                    >
                      <div class="mb-8 space-y-4">
                        <!-- empty message -->
                        <div class="flex justify-center">
                          <div
                            class="flex flex-col items-center justify-center gap-y-4 text-text/60"
                          >
                            <svg class="h-20 w-20">
                              <use xlink:href="#order-off" />
                            </svg>
                            <p class="md:text-xl">
                              لیست سفارش های شما خالی میباشد
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      aria-labelledby="filter-returned-tab"
                      class="hidden"
                      id="filter-returned"
                      role="tabpanel"
                    >
                      <div class="mb-8 space-y-4">
                        <!-- empty message -->
                        <div class="flex justify-center">
                          <div
                            class="flex flex-col items-center justify-center gap-y-4 text-text/60"
                          >
                            <svg class="h-20 w-20">
                              <use xlink:href="#order-off" />
                            </svg>
                            <p class="md:text-xl">
                              لیست سفارش های شما خالی میباشد
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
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
                class="profile-menu profile-menu-active flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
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
                class="profile-menu flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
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
