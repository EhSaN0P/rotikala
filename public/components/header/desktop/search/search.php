<div
    class="relative max-w-xl flex-1"
    id="desktopHeaderSearchBase"
>


    <div
        id="desktopHeaderSearchWrapper"
        class="flex items-center justify-between rounded-lg border-b-transparent bg-background px-2 dark:border-white/10 dark:border-b-transparent"
    >
        <div>
            <svg class="h-6 w-6">
                <use xlink:href="#search" />
            </svg>
        </div>
        <label class="sr-only">desktop header search</label>
        <input
            id="desktopHeaderSearch"
            class="flex grow rounded-lg border-none bg-background px-2 py-3 text-text/90 outline-hidden placeholder:text-sm placeholder:text-text/60 focus:ring-0 placeholder:"
            placeholder="جستجو کنید ..."
            type="text"
        />
    </div>



    <!--  search  result box-->
    <div
        id="desktopHeaderSearchResult"
        class="absolute inset-x-0 top-full hidden w-full overflow-hidden rounded-b-lg border border-t-transparent bg-muted dark:border-white/10 dark:border-t-transparent"
    >
        <div class="max-h-[450px] overflow-y-auto py-5">
            <!-- Result -->
            <?php require_once "result.php" ?>
            <!-- Result -->

            <div class="space-y-6">
                <!-- Recent searches -->
                <?php require_once "recent.php" ?>
                <!-- Recent searches -->

                <!-- Top searches -->
                <?php require_once "top_searchs.php" ?>
                <!-- Top searches -->
            </div>

        </div>
    </div>
    <!--  search  result box-->



</div>
