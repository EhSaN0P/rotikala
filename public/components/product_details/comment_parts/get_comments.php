<?php
use classes\Comments;
use classes\CommentsContent;

$productId = $_GET["product_id"]; // آیدی محصول جاری
$limit = 3; // تعداد کامنت در هر صفحه
$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($currentPage - 1) * $limit;

// تعداد کل کامنت‌های محصول جاری
Comments::connect();
$totalComments = Comments::countParentComments($productId);
$comments = Comments::getParentCommentsWithLimit($productId, $limit, $offset);
Comments::disconnect();

$totalPages = max(1, ceil($totalComments / $limit));

// prev & next
$prevPage = max(1, $currentPage - 1);
$nextPage = min($totalPages, $currentPage + 1);

// محاسبه رنج صفحات برای نمایش
$pagesToShow = 5;
$pagesToShow = min($pagesToShow, $totalPages);

$startPage = max(1, $currentPage - floor($pagesToShow / 2));
$endPage = min($totalPages, $startPage + $pagesToShow - 1);

if ($endPage - $startPage + 1 < $pagesToShow) {
    $startPage = max(1, $endPage - $pagesToShow + 1);
}
?>
<!-- Comments -->
<div class=" w-max order-first col-span-12 mb-10 max-h-[500px] overflow-hidden md:order-last md:col-span-8 lg:col-span-9" id="commentsContainer">
    <!-- Desktop Comments -->
    <div class="hidden md:block ">
        <ul class="mb-8 space-y-4 divide-y divide-gray-200 dark:divide-white/10">
            <?php foreach ($comments as $comment):
                Users::connect();
                $role = Users::getUserDataById($_SESSION['user_id']);
                $role = $role['role'] == 0 ? "خریدار" : "ادمین";
                Users::disconnect();

                \classes\CommentsContent::connect();
                $commentInfo = \classes\CommentsContent::getContentByCommentId($comment["id"]);

                $suggestedHtml = $commentInfo["suggested"] == 1
                        ? "<div class='flex items-center gap-x-2 text-primary'>
                           <svg class='h-5 w-5'><use xlink:href='#like'></use></svg>
                           پیشنهاد میکنم
                       </div>"
                        : "<div class='flex items-center gap-x-2 text-red-700'>
                           <svg class='h-5 w-5'><use xlink:href='#dislike'></use></svg>
                           پیشنهاد نمی‌کنم
                       </div>";

                // پاسخ‌ها
                $replies = \classes\Comments::getRepliesByCommentId($comment['id']);
                \classes\CommentsContent::disconnect();
                ?>
                <li class="space-y-2 w-max">
                    <div class="py-6 border-b">
                        <div class="flex items-center justify-between gap-2">
                            <h5 class="mb-4 leading-relaxed xl:text-lg"><?= $commentInfo['title'] ?></h5>
                            <div
                                    class="btn-secondary-nobg btn-reply cursor-pointer"
                                    data-comment-id="<?= $comment['id'] ?>"
                                    data-username="<?= htmlspecialchars($commentInfo['title']) ?>">
                                پاسخ
                                <svg class="w-5 h-5"><use xlink:href="#chevron-left"></use></svg>
                            </div>

                        </div>

                        <div class="mb-6 flex items-center gap-x-4 border-b pb-6">
                            <?= $suggestedHtml ?>
                            <div class="flex items-center gap-x-2">
                                <div class="text-sm text-text/60"><?= $comment['created_at'] ?></div>
                                <span class="h-3 w-px rounded-full bg-background dark:bg-muted/10"></span>
                                <div class="text-sm text-text/60"><?= $role ?></div>
                            </div>
                        </div>

                        <div class="mb-6 border-b pb-6">
                            <p class="line-clamp-4 text-sm text-text/90"><?= $commentInfo['body'] ?></p>
                        </div>

                        <!-- پاسخ‌ها -->
                        <?php if ($replies): ?>
                            <ul class="mb-4 ml-8 border-l border-gray-200 dark:border-white/10">
                                <?php foreach ($replies as $reply):
                                    \classes\CommentsContent::connect();
                                    $replyInfo = \classes\CommentsContent::getContentByCommentId($reply['id']);
                                    \classes\CommentsContent::disconnect();

                                    Users::connect();
                                    $replyRole = Users::getUserDataById($reply['user_id']);
                                    $replyRole = $replyRole['role'] == 0 ? "خریدار" : "ادمین";
                                    Users::disconnect();

                                    $replySuggestedHtml = $replyInfo['suggested'] == 1
                                            ? "<div class='flex items-center gap-x-2 text-primary'>
                                               <svg class='h-5 w-5'><use xlink:href='#like'></use></svg>
                                               پیشنهاد میکنم
                                           </div>"
                                            : "<div class='flex items-center gap-x-2 text-red-700'>
                                               <svg class='h-5 w-5'><use xlink:href='#dislike'></use></svg>
                                               پیشنهاد نمی‌کنم
                                           </div>";
                                    ?>
                                    <li class="mb-4">
                                        <div class="py-4">
                                            <div class="mb-4 flex items-center justify-between gap-2">
                                                <h6 class="text-sm font-medium"><?= $replyInfo['title'] ?></h6>
                                            </div>
                                            <div class="mb-2 flex items-center gap-x-4">
                                                <?= $replySuggestedHtml ?>
                                                <div class="text-sm text-text/60"><?= $reply['created_at'] ?> - <?= $replyRole ?></div>
                                            </div>
                                            <p class="text-sm text-text/90"><?= $replyInfo['body'] ?></p>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <div class="flex items-center justify-end gap-x-8">
                            <div class="text-sm text-text/60">آیا این دیدگاه برایتان مفید بود؟</div>
                            <button class="flex items-center gap-x-2 text-primary transition-all duration-200 hover:text-emerald-400 dark:hover:text-primary">
                                <span class="text-sm"><?= $commentInfo['likes'] ?></span>
                                <svg class="h-6 w-6"><use xlink:href="#like"></use></svg>
                            </button>
                            <button class="flex items-center gap-x-2 text-red-500 transition-all duration-200 hover:text-red-400 dark:text-red-400 dark:hover:text-red-500">
                                <span class="text-sm"><?= $commentInfo['dislikes'] ?></span>
                                <svg class="h-6 w-6"><use xlink:href="#dislike"></use></svg>
                            </button>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Pagination -->
        <?php if ($totalComments > 0): ?>
            <div class="flex items-center justify-center gap-x-4 md:justify-end">
                <!-- Previous page -->
                <a class="pagination-button flex items-center justify-center" href="?page=<?= $prevPage ?>&product_id=<?= $_GET['product_id'] ?>">
                    <svg class="h-6 w-6"><use xlink:href="#chevron-right"></use></svg>
                </a>

                <!-- Pages -->
                <div class="flex items-center gap-x-2">
                    <?php if($startPage > 1): ?>
                        <a class="pagination-button" href="?page=1&product_id=<?= $_GET['product_id'] ?>">1</a>
                        <p class="text-sm text-text/60">...</p>
                    <?php endif; ?>

                    <?php for($i = $startPage; $i <= $endPage; $i++): ?>
                        <a class="pagination-button <?= $i == $currentPage ? 'pagination-button-active' : '' ?>" href="?page=<?= $i ?>&product_id=<?= $_GET['product_id'] ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if($endPage < $totalPages): ?>
                        <p class="text-sm text-text/60">...</p>
                        <a class="pagination-button" href="?page=<?= $totalPages ?>&product_id=<?= $_GET['product_id'] ?>"><?= $totalPages ?></a>
                    <?php endif; ?>
                </div>

                <!-- Next page -->
                <a class="pagination-button flex items-center justify-center" href="?page=<?= $nextPage ?>&product_id=<?= $_GET['product_id'] ?>">
                    <svg class="h-6 w-6"><use xlink:href="#chevron-left"></use></svg>
                </a>
            </div>

        <?php else: ?>
        <p class="text-center text-gray-500 mt-4">هیچ کامنتی برای این محصول وجود ندارد.</p>
        <?php endif; ?>






    </div>
    <!-- Desktop Comments -->


    <!-- Mobile Comments -->
    <div class="block md:hidden max-h-[500px] overflow-y-auto" id="commentsContainerMobile">
        <ul class="space-y-4">
            <?php foreach ($comments as $comment):
                Users::connect();
                $role = Users::getUserDataById($_SESSION['user_id']);
                $role = $role['role'] == 0 ? "خریدار" : "ادمین";
                Users::disconnect();

                \classes\CommentsContent::connect();
                $commentInfo = \classes\CommentsContent::getContentByCommentId($comment["id"]);

                $suggestedHtml = $commentInfo["suggested"] == 1
                        ? "<div class='flex items-center gap-x-2 text-primary'>
                       <svg class='h-5 w-5'><use xlink:href='#like'></use></svg>
                       پیشنهاد میکنم
                   </div>"
                        : "<div class='flex items-center gap-x-2 text-red-700'>
                       <svg class='h-5 w-5'><use xlink:href='#dislike'></use></svg>
                       پیشنهاد نمی‌کنم
                   </div>";

                $replies = \classes\Comments::getRepliesByCommentId($comment['id']);
                \classes\CommentsContent::disconnect();
                ?>
                <li class="p-4 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <div class="flex flex-col gap-2">
                        <h5 class="font-medium"><?= $commentInfo['title'] ?></h5>
                        <div class="flex items-center justify-between text-sm text-text/60">
                            <span><?= $comment['created_at'] ?></span>
                            <span><?= $role ?></span>
                        </div>
                        <div class="mb-2"><?= $suggestedHtml ?></div>
                        <p class="text-sm text-text/90"><?= $commentInfo['body'] ?></p>

                        <div
                                class="btn-secondary-nobg btn-reply cursor-pointer text-end"
                                data-comment-id="<?= $comment['id'] ?>"
                                data-username="<?= htmlspecialchars($commentInfo['title']) ?>">
                            پاسخ
                            <svg class="w-5 h-5"><use xlink:href="#chevron-left"></use></svg>
                        </div>

                        <!-- Replies -->
                        <?php if ($replies): ?>
                            <ul class="mt-2 ml-4 border-l border-gray-200 dark:border-white/10 pl-2 space-y-2">
                                <?php foreach ($replies as $reply):
                                    \classes\CommentsContent::connect();
                                    $replyInfo = \classes\CommentsContent::getContentByCommentId($reply['id']);
                                    \classes\CommentsContent::disconnect();

                                    Users::connect();
                                    $replyRole = Users::getUserDataById($reply['user_id']);
                                    $replyRole = $replyRole['role'] == 0 ? "خریدار" : "ادمین";
                                    Users::disconnect();

                                    $replySuggestedHtml = $replyInfo['suggested'] == 1
                                            ? "<div class='flex items-center gap-x-2 text-primary'>
                                           <svg class='h-5 w-5'><use xlink:href='#like'></use></svg>
                                           پیشنهاد میکنم
                                       </div>"
                                            : "<div class='flex items-center gap-x-2 text-red-700'>
                                           <svg class='h-5 w-5'><use xlink:href='#dislike'></use></svg>
                                           پیشنهاد نمی‌کنم
                                       </div>";
                                    ?>
                                    <li class="bg-gray-50 dark:bg-gray-700 p-2 rounded">
                                        <h6 class="text-sm font-medium"><?= $replyInfo['title'] ?></h6>
                                        <div class="flex items-center justify-between text-xs text-text/60">
                                            <span><?= $reply['created_at'] ?></span>
                                            <span><?= $replyRole ?></span>
                                        </div>
                                        <div><?= $replySuggestedHtml ?></div>
                                        <p class="text-sm"><?= $replyInfo['body'] ?></p>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <!-- Likes/Dislikes -->
                        <div class="mt-2 flex items-center gap-x-4">
                            <button class="flex items-center gap-x-1 text-primary">
                                <span><?= $commentInfo['likes'] ?></span>
                                <svg class="h-5 w-5"><use xlink:href="#like"></use></svg>
                            </button>
                            <button class="flex items-center gap-x-1 text-red-500">
                                <span><?= $commentInfo['dislikes'] ?></span>
                                <svg class="h-5 w-5"><use xlink:href="#dislike"></use></svg>
                            </button>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Pagination for mobile -->
        <?php if ($totalComments > 0): ?>
            <div class="flex items-center justify-center gap-x-2 mt-4">
                <a href="?page=<?= $prevPage ?>&product_id=<?= $_GET['product_id'] ?>" class="px-3 py-1 border rounded">قبلی</a>
                <?php for($i = $startPage; $i <= $endPage; $i++): ?>
                    <a href="?page=<?= $i ?>&product_id=<?= $_GET['product_id'] ?>" class="px-3 py-1 border rounded <?= $i == $currentPage ? 'bg-primary text-white' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <a href="?page=<?= $nextPage ?>&product_id=<?= $_GET['product_id'] ?>" class="px-3 py-1 border rounded">بعدی</a>
            </div>
        <?php endif; ?>
    </div>



</div>
<!-- Comments -->
