<?php global $userData?>


<div
    class="mb-2 flex items-center justify-between border-b pb-6 dark:border-white/10"
>
    <div class="flex items-center gap-x-4">
        <div>
            <img
                src=" <?= $userData["avatar_url"] ?>"
                class="h-12 w-12 rounded-full"
                alt=""
            />
        </div>
        <div class="flex flex-col">
            <div class="line-clamp-1 text-xl">
                <?= $userData["first_name"] ?>

                <?= $userData["last_name"] ?>
            </div>
            <div class="line-clamp-1 text-text/90 text-sm">
                <?php
                if ($userData["number"] ==""){
                    echo "بدون شماره تماس";
                }
                else{
                    echo $userData["number"] ;
                }

                ?>
            </div>
        </div>
    </div>
    <a href="profile-edit.php">
        <svg class="h-6 w-6 text-primary">
            <use xlink:href="#edit" />
        </svg>
    </a>
</div>
