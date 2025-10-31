<div id="email-modal" tabindex="-1" aria-hidden="true"
     class="main-scroll fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full overflow-y-auto overflow-x-hidden p-4 md:inset-0">
    <div class="relative max-h-full w-full max-w-md">
        <div class="divide-y overflow-hidden rounded-lg bg-muted shadow-sm ring-1 ring-gray-100 dark:ring-white/5">
            <div class="px-4 py-5 sm:px-6">
                <div class="flex items-center justify-between">
                    <h3 class="md:text-lg">تغییر ایمیل</h3>
                    <button data-modal-hide="email-modal" type="button">
                        <svg class="h-5 w-5"><use xlink:href="#close"></use></svg>
                        <span class="sr-only">بستن</span>
                    </button>
                </div>
            </div>

            <div class="space-y-6 px-4 py-5 sm:p-6">
                <!-- فرم ایمیل -->
                <div id="email-step">
                    <label for="newEmail" class="relative block rounded-lg border shadow-base">
                        <input type="email" id="newEmail" dir="auto"
                               class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                               placeholder="ایمیل"/>
                        <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/60 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm">
                ایمیل
            </span>
                    </label>
                    <div class="my-2 h-6 text-red-500" id="email-message"></div>
                    <button class="btn-primary w-full px-4 py-2 xs:w-fit" id="send-code-btn" type="button">ارسال کد تایید</button>
                </div>

                <!-- فرم تایید کد -->
                <div id="code-step" class="hidden">
                    <label for="verifyCode" class="relative block rounded-lg border shadow-base">
                        <input type="text" id="verifyCode"
                               class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                               placeholder="کد تایید"/>
                        <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/60 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm">
                کد تایید
            </span>
                    </label>
                    <div class="my-2 h-6 text-red-500" id="code-message"></div>
                    <button class="btn-primary w-full px-4 py-2 xs:w-fit" id="verify-code-btn" type="button">تایید کد و تغییر ایمیل</button>
                </div>
            </div>
        </div>
    </div>
</div>


<script !src="">
    document.addEventListener("DOMContentLoaded", () => {
        const emailStep = document.getElementById("email-step");
        const codeStep = document.getElementById("code-step");
        const newEmail = document.getElementById("newEmail");
        const emailMsg = document.getElementById("email-message");
        const sendCodeBtn = document.getElementById("send-code-btn");

        const verifyCodeInput = document.getElementById("verifyCode");
        const codeMsg = document.getElementById("code-message");
        const verifyCodeBtn = document.getElementById("verify-code-btn");

        let generatedCode = null; // کد تولید شده سرور برای مقایسه (می‌تونه تو session باشه)

        // ارسال کد تایید به ایمیل
        sendCodeBtn.addEventListener("click", () => {
            const email = newEmail.value.trim();
            if (!email) {
                emailMsg.textContent = "لطفا ایمیل را وارد کنید";
                return;
            }
            emailMsg.textContent = "در حال ارسال...";
            fetch("send-email-code.php", {
                method: "POST",
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({email})
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        emailMsg.style.color = "green";
                        emailMsg.textContent = "کد تایید به ایمیل ارسال شد";
                        generatedCode = data.code; // فقط برای تست، در عمل سرور session ذخیره کنه
                        emailStep.classList.add("hidden");
                        codeStep.classList.remove("hidden");
                    } else {
                        emailMsg.style.color = "red";
                        emailMsg.textContent = data.message;
                    }
                });
        });

        // تایید کد و تغییر ایمیل
        verifyCodeBtn.addEventListener("click", () => {
            const code = verifyCodeInput.value.trim();
            if (!code) {
                codeMsg.textContent = "لطفا کد را وارد کنید";
                return;
            }

            fetch("verify-email-code.php", {
                method: "POST",
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({code})
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        codeMsg.style.color = "green";
                        codeMsg.textContent = "ایمیل با موفقیت تغییر کرد";
                        codeStep.classList.add("hidden");
                        window.location.reload();
                    } else {
                        codeMsg.style.color = "red";
                        codeMsg.textContent = data.message;
                    }
                });
        });
    });




</script>