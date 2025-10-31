<div class="relative" id="mobileHeaderSearchBase">

    <div
        id="mobileHeaderSearchWrapper"
        class="flex items-center justify-between rounded-lg border-b-transparent bg-background px-2 dark:border-white/10 dark:border-b-transparent"
    >
        <div>
            <svg class="h-6 w-6">
                <use xlink:href="#search" />
            </svg>
        </div>
        <label class="sr-only">Mobile header search</label>
        <input
            id="mobileHeaderSearch"
            class="flex grow rounded-lg border-none bg-background px-2 py-3 outline-hidden placeholder:text-sm placeholder:text-text/60 focus:ring-0 placeholder:"
            placeholder="جستجو کنید ..."
            type="text"
        />
    </div>


    <div
        id="mobileHeaderSearchResult"
        class="absolute inset-x-0 top-full hidden w-full overflow-hidden rounded-b-lg border border-t-transparent bg-muted dark:border-white/10 dark:border-t-transparent"
    >
        <div class="max-h-[450px] overflow-y-auto py-5">

            <!-- Result -->
            <?php require_once "result.php" ?>
            <!-- Result -->

        </div>
    </div>
</div>
