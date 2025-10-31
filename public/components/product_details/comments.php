<!--comments-->
<div class="py-6" id="comments">
    <div class="relative mb-16 w-fit text-xl font-medium">
        دیدگاه ها
        <span class="absolute right-0 top-10 h-[3px] w-full rounded-full bg-primary"></span>
    </div>

    <div>
        <div class="grid grid-cols-12 gap-8 md:gap-8">

            <!-- پاسخ به کامنت -->
            <div class="col-span-12 md:col-span-4 lg:col-span-3">
                <?php require_once "comment_parts/answer_comments.php" ?>
            </div>

            <!-- نمایش کامنت‌ها -->
            <div class="col-span-12 md:col-span-8 lg:col-span-9 flex flex-col gap-6">
                <?php require_once "comment_parts/get_comments.php" ?>
            </div>

        </div>
    </div>

    <div class="hidden justify-center md:flex mt-8">
        <button class="btn-secondary-nobg flex items-center gap-2" id="toggleCommentsButton">
            مشاهده بیشتر
            <svg class="h-5 w-5">
                <use xlink:href="#chevron-left" />
            </svg>
        </button>
    </div>
</div>
<!--comments-->
