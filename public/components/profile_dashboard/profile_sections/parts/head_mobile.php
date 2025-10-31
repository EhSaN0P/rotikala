<?php global $userData?>


<div class="rounded-lg bg-muted p-6 shadow-base lg:hidden">
    <div class="flex items-center justify-center">
        <div
            class="flex flex-col items-center justify-center gap-y-4"
        >
            <div class="relative">
                <img
                    src="<?= $userData["avatar_url"] ?>"
                    class="h-20 w-20 only:rounded-full"
                    alt=""
                />
                <a
                    href="profile-edit.php"
                    class="absolute -right-2 -top-2 rounded-full bg-primary p-2 text-sm text-white dark:bg-emerald-600"
                >
                    <svg class="h-5 w-5">
                        <use xlink:href="#edit" />
                    </svg>
                </a>
            </div>
            <div>
                <p class="line-clamp-1 text-center">
                    <?= $userData["first_name"] ?>

                    <?= $userData["last_name"] ?>
                </p>
                <p class="text-text/60">
                    <?php
                    if ($userData["number"] ==""){
                        echo "بدون شماره تماس";
                    }
                    else{
                        echo $userData["number"] ;
                    }

                    ?>
                </p>
            </div>
            <div>
                <button
                    class="btn-primary px-4 py-2"
                    aria-controls="profile-menu-drawer-navigation"
                    data-drawer-show="profile-menu-drawer-navigation"
                    data-drawer-placement="bottom"
                    data-drawer-target="profile-menu-drawer-navigation"
                    type="button"
                >
                    <svg class="h-6 w-6 text-white">
                        <use xlink:href="#menu" />
                    </svg>
                    منوی پنل کاربری
                </button>
            </div>
        </div>
    </div>
</div>
