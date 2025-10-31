<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" &&
        isset($_SESSION["user_id"]) &&
        isset($_POST["phone_number"])
) {
    $user_id = $_SESSION["user_id"];
    $phone_number = trim($_POST["phone_number"]);

    // اعتبارسنجی ساده شماره موبایل
    if (preg_match('/^09\d{9}$/', $phone_number)) {
        Users::editPhoneNumber($phone_number, $user_id);
        $_SESSION["phone_success"] = true;
    } else {
        $_SESSION["phone_success"] = false;
    }

    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}
?>
<div id="phoneNumber-modal" tabindex="-1" aria-hidden="true"
     class="main-scroll fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full overflow-y-auto overflow-x-hidden p-4 md:inset-0">
    <div class="relative max-h-full w-full max-w-md mx-auto">
        <div class="divide-y overflow-hidden rounded-lg bg-muted shadow-sm ring-1 ring-gray-100 dark:ring-white/5">
            <div class="px-4 py-5 sm:px-6">
                <div class="flex items-center justify-between">
                    <h3 class="md:text-lg">تغییر شماره موبایل</h3>
                    <button data-modal-hide="phoneNumber-modal" type="button">
                        <svg class="h-5 w-5"><use xlink:href="#close"></use></svg>
                        <span class="sr-only">بستن</span>
                    </button>
                </div>
            </div>

            <form method="post" action="" class="space-y-6 px-4 py-5 sm:p-6">
                <div>
                    <label for="phoneNumber" class="relative block rounded-lg border shadow-base">
                        <input
                                type="number"
                                name="phone_number"
                                id="phoneNumber"
                                dir="auto"
                                class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 text-left placeholder-transparent focus:outline-hidden focus:ring-0"
                                placeholder="شماره موبایل"
                        />
                        <span
                                class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/60 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm">
                            شماره موبایل
                        </span>
                    </label>
                    <br>
                    <button class="btn-primary w-full px-4 py-2 xs:w-fit" type="submit">تایید</button>


                    <div class="my-2 h-6 text-red-500 dark:text-red-400">
                        <?php
                        if (isset($_SESSION["phone_success"])) {
                            if ($_SESSION["phone_success"]) {
                                echo "✅ شماره با موفقیت ثبت شد.";
                            } else {
                                echo "❌ شماره وارد شده نامعتبر است.";
                            }
                            unset($_SESSION["phone_success"]);
                        }
                        ?>
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>