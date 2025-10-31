<!-- Hidden input for reply -->


<!-- Submit New Comment -->
<form action="inser_comment.php" method="post" class="col-span-12 md:col-span-4 lg:col-span-3" id="commentForm">

    <!-- Hidden input for product_id from GET -->
    <input type="hidden" name="product_idForm" value="<?php echo isset($_GET['product_id']) ? $_GET['product_id'] : ''; ?>">

    <div class="grid grid-cols-2 gap-4 md:sticky md:top-32">
        <div class="text-lg">ثبت دیدگاه</div>

        <!-- Reply info display -->
        <div id="replyInfo" class="hidden mb-2 p-2 bg-gray-100 dark:bg-gray-700 rounded text-sm flex justify-between items-center">
            <span id="replyText">پاسخ به ...</span>
            <button type="button" id="cancelReply" class="text-red-500 cursor-pointer">لغو</button>
        </div>

        <!-- Title -->
        <div class="col-span-2">
            <label for="title" class="relative block rounded-lg border shadow-base">
                <input type="hidden" name="reply_to" id="reply_to" value="">
                <input type="text" id="title" name="title"
                       class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                       required
                       placeholder="نام شما "/>
                <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/90 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm">
                    نام خود را وارد کنید
                </span>
            </label>
        </div>

        <!-- Suggestion -->
        <div class="col-span-2">
            <div class="mb-4 text-sm text-text/60">این محصول را به دیگران پیشنهاد</div>
            <fieldset class="flex items-center gap-4">
                <input type="radio" name="suggest" value="suggest-like" id="suggest-like" class="peer hidden"/>
                <label for="suggest-like"
                       class="relative block cursor-pointer rounded-lg border p-2 shadow-base peer-checked:border-emerald-500 hover:border-border/50 dark:peer-checked:border-emerald-400 dark:hover:border-white/10">
                    <div class="flex items-center gap-x-2 text-primary">
                        <svg class="h-5 w-5"><use xlink:href="#like"/></svg>
                        <p class="text-sm xs:text-base">میکنم</p>
                    </div>
                </label>

                <input required type="radio" name="suggest" value="suggest-dislike" id="suggest-dislike" class="peer hidden"/>
                <label for="suggest-dislike"
                       class="relative block cursor-pointer rounded-lg border p-2 shadow-base peer-checked:border-red-500 hover:border-border/50 dark:peer-checked:border-red-400 dark:hover:border-white/10">
                    <div class="flex items-center gap-x-2 text-red-500 dark:text-red-400">
                        <svg class="h-5 w-5"><use xlink:href="#dislike"/></svg>
                        <p class="text-sm xs:text-base">نمیکنم</p>
                    </div>
                </label>
            </fieldset>
        </div>

        <!-- Comment Body -->
        <div class="col-span-2">
            <label for="comment" class="relative block rounded-lg border shadow-base">
                <textarea required id="comment" name="comment" rows="3"
                          class="main-scroll peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                          placeholder="متن دیدگاه"></textarea>
                <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/90 transition-all peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm">
                    متن دیدگاه
                </span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="col-span-2 flex justify-end">
            <?php if (!empty($_SESSION) && isset($_SESSION['user_id'])): ?>
                <button type="submit" class="btn-primary w-full px-4 py-2 md:w-auto" id="submitCommentBtn">
                    ثبت دیدگاه
                </button>
            <?php else: ?>
                <button class="btn-primary w-full px-4 py-2 md:w-auto text-start">
                    برای ثبت دیدگاه وارد حساب خود شوید
                </button>
            <?php endif; ?>
        </div>
    </div>
</form>

<script>
    const submitBtnText = document.getElementById('submitCommentBtn');
    const replyInput = document.getElementById('reply_to');
    const replyInfo = document.getElementById('replyInfo');
    const replyText = document.getElementById('replyText');
    const cancelReplyBtn = document.getElementById('cancelReply');
    const commentTextarea = document.getElementById('comment');

    // پاسخ به کامنت
    document.addEventListener('click', function(e) {
        if (e.target.closest('.btn-reply')) {
            const btn = e.target.closest('.btn-reply');
            const commentId = btn.dataset.commentId;
            const username = btn.dataset.username;

            replyInput.value = commentId;
            replyText.innerText = "پاسخ به " + username;
            replyInfo.classList.remove('hidden');
            commentTextarea.focus();
        }
    });

    // لغو پاسخ
    cancelReplyBtn.addEventListener('click', function () {
        replyInput.value = "";
        replyInfo.classList.add('hidden');
    });
</script>
