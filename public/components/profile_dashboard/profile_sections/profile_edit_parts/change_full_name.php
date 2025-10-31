<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_SESSION["user_id"]) and isset($_POST["first_name"]) and isset($_POST["last_name"])) {
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $user_id = $_SESSION["user_id"];
    Users::editUserNames($first_name, $last_name, $user_id);
    header("location:" . $_SERVER["PHP_SELF"]);


}
 ?>




<div
    id="fullname-modal"
    tabindex="-1"
    aria-hidden="true"
    class="main-scroll fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full overflow-y-auto overflow-x-hidden p-4 md:inset-0"
>
    <div class="relative max-h-full w-full max-w-2xl">
        <div
            class="divide-y overflow-hidden rounded-lg bg-muted shadow-sm ring-1 ring-gray-100 dark:ring-white/5"
        >
            <div class="px-4 py-5 sm:px-6">
                <div class="flex items-center justify-between">
                    <h3 class="md:text-lg">تغییر نام و نام خانوادگی</h3>

                    <button
                        class=" "
                        data-modal-hide="fullname-modal"
                        type="button"
                    >
                        <svg class="h-5 w-5">
                            <use xlink:href="#close"></use>
                        </svg>

                        <span class="sr-only">Close Modal</span>
                    </button>
                </div>
            </div>
            <div class="space-y-6 px-4 py-5 sm:p-6">
                <form action="" method="post" class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 sm:col-span-1">
                        <label
                            for="name"
                            class="relative block rounded-lg border shadow-base"
                        >
                            <input
                                type="text"
                                id="name"
                                name="first_name"
                                class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                                placeholder="نام "
                            />

                            <span
                                class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/60 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm"
                            >
                      نام
                    </span>
                        </label>
                        <div class="my-2 h-6 text-red-500 dark:text-red-400"></div>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label
                            for="family"
                            class="relative block rounded-lg border shadow-base"
                        >
                            <input
                                type="text"
                                id="family"
                                name="last_name"
                                class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                                placeholder="نام خانوادگی"
                            />

                            <span
                                class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/60 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm"
                            >
                      نام خانوادگی
                    </span>
                        </label>
                        <div class="my-2 h-6 text-red-500 dark:text-red-400"></div>
                    </div>

                    <button
                            class="btn-primary w-full px-4 py-2 xs:w-24"
                            type="submit"
                    >
                        ویرایش
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

