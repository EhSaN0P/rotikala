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
                          href="./profile-dashboard.php"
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
                          href="./profile-orders.php"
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
                          class="profile-menu profile-menu-active flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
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
                        <form action="" method="post"
                          class="flex items-center justify-between rounded-lg p-4 text-red-500 hover:bg-warning/10 dark:text-red-400 dark:hover:bg-red-400/10"
                        >
                          <button name="logout_btn" type="submit" class="flex items-center gap-x-2">
                            <svg class="h-6 w-6">
                              <use xlink:href="#exit"></use>
                            </svg>
                            <span> خروج </span>
                          </button>
                        </form>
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
                  اطلاعات حساب کاربری شما
                  <span
                    class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"
                  >
                  </span>
                </h1>
                <!-- Content -->
                <div class="grid grid-cols-2 gap-4">


                    <!-- profile photo trigger box -->
                    <div class="col-span-2 sm:col-span-1">
                        <button
                                class="w-full"
                                type="button"
                                data-modal-target="profilePhoto-modal"
                                data-modal-toggle="profilePhoto-modal"
                        >
                            <div class="relative rounded-lg border p-4 hover:border-border/50">
                                <div class="flex justify-between items-center">
                                    <div class="flex flex-col items-start gap-y-2">
                                        <div class="text-text/90">عکس پروفایل</div>
                                        <div class="mr-2 select-none text-text/60">انتخاب یا تغییر عکس</div>
                                    </div>
                                </div>
                            </div>
                        </button>
                    </div>



                  <!-- full name -->
                  <div class="col-span-2 sm:col-span-1">
                    <button
                      class="w-full"
                      type="button"
                      data-modal-target="fullname-modal"
                      data-modal-toggle="fullname-modal"
                    >
                      <div
                        class="relative rounded-lg border p-4 hover:border-border/50"
                      >
                        <div class="flex justify-between">
                          <div class="flex flex-col items-start gap-y-2">
                            <div class="text-text/90">نام و نام خانوادگی</div>
                            <div class="mr-2 text-text/60">
                                <?= htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']) ?>
                            </div>
                          </div>
                          <svg class="h-6 w-6 text-primary">
                            <use xlink:href="#edit" />
                          </svg>
                        </div>
                      </div>
                    </button>
                  </div>
                  <!-- user name -->
                  <div class="col-span-2 sm:col-span-1">
                    <button
                      class="w-full"
                      type="button"
                      data-modal-target="nationalCode-modal"
                      data-modal-toggle="nationalCode-modal"
                    >
                      <div
                        class="relative rounded-lg border p-4 hover:border-border/50"
                      >

                        <div class="flex justify-between">
                          <div class="flex flex-col items-start gap-y-2">
                            <div class="text-text/90">نام کاربری</div>

                            <div class="mr-2 text-text/60">
                                <?= htmlspecialchars($userData['username']) ?>
                            </div>
                          </div>
                          <svg class="h-6 w-6 text-primary">
                            <use xlink:href="#edit" />
                          </svg>
                        </div>
                      </div>
                    </button>
                  </div>
                  <!-- phone number  -->
                  <div class="col-span-2 sm:col-span-1">
                    <button
                      class="w-full"
                      type="button"
                      data-modal-target="phoneNumber-modal"
                      data-modal-toggle="phoneNumber-modal"
                    >
                      <div
                        class="relative rounded-lg border p-4 hover:border-border/50"
                      >

                        <div class="flex justify-between">
                          <div class="flex flex-col items-start gap-y-2">
                            <div class="text-text/90">شماره موبایل</div>

                            <div class="mr-2 text-text/60">
                                <?= htmlspecialchars($userData['number'] ?:"خالی") ?>

                            </div>
                          </div>
                          <svg class="h-6 w-6 text-primary">
                            <use xlink:href="#edit" />
                          </svg>
                        </div>
                      </div>
                    </button>
                  </div>
                  <!-- email   -->
                  <div class="col-span-2 sm:col-span-1">
                    <button
                      class="w-full"
                      type="button"
                      data-modal-target="email-modal"
                      data-modal-toggle="email-modal"
                    >
                      <div
                        class="relative rounded-lg border p-4 hover:border-border/50"
                      >
                        <div
                          class="absolute inset-x-0 -bottom-2.5 mx-auto w-fit rounded-full bg-muted px-3 text-sm font-medium text-primary"
                        >
                          تایید شده
                        </div>
                        <div class="flex justify-between">
                          <div class="flex flex-col items-start gap-y-2">
                            <div class="text-text/90">ایمیل</div>

                            <div class="mr-2 text-text/60">
                                <?= htmlspecialchars($userData['email']) ?>
                            </div>
                          </div>
                          <svg class="h-6 w-6 text-primary">
                            <use xlink:href="#edit" />
                          </svg>
                        </div>
                      </div>
                    </button>
                  </div>
                  <!-- password   -->
                  <div class="col-span-2 sm:col-span-1">
                    <button
                      class="w-full"
                      type="button"
                      data-modal-target="password-modal"
                      data-modal-toggle="password-modal"
                    >
                      <div
                        class="relative rounded-lg border p-4 hover:border-border/50"
                      >
                        <div class="flex justify-between">
                          <div class="flex flex-col items-start gap-y-2">
                            <div class="text-text/90">کلمه عبور</div>

                            <div class="mr-2 select-none text-text/60">
                              <input
                                type="password"
                                value="password"
                                class="select-none bg-transparent"
                                disabled
                              />
                            </div>
                          </div>
                          <svg class="h-6 w-6 text-primary">
                            <use xlink:href="#edit" />
                          </svg>
                        </div>
                      </div>
                    </button>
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
                class="profile-menu profile-menu-active flex items-center justify-between rounded-lg px-2 py-4 xl:px-4"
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
              <form method="post" action=""
                class="flex items-center justify-between rounded-lg p-4 text-red-500 hover:bg-warning/10 dark:text-red-400 dark:hover:bg-red-400/10"

              >
                <button type="submit" name="logout_btn" class="cursor-pointer flex items-center gap-x-2">
                  <svg class="h-6 w-6">
                    <use xlink:href="#exit"></use>
                  </svg>
                  <span> خروج </span>
                </button>
              </form>
            </li>
          </ul>
        </div>
      </div>

        <!-- Profile Photo Modal -->
        <?php require_once "profile_edit_parts/change_user_profile.php"?>

      <!-- Full name modal -->
        <?php require_once "profile_edit_parts/change_full_name.php"?>

      <!-- user name modal -->
        <?php require_once "profile_edit_parts/change_user_name.php"?>
      <!-- phone mumber modal -->
        <?php require_once "profile_edit_parts/change_user_number.php"?>
      <!-- email modal -->
        <?php require_once "profile_edit_parts/change_user_email.php"?>
      <!-- password modal -->
        <?php require_once "profile_edit_parts/change_user_pass.php"?>




