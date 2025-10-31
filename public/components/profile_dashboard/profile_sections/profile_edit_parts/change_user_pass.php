<div id="password-modal" tabindex="-1" aria-hidden="true"
     class="main-scroll fixed left-0 right-0 top-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full overflow-y-auto overflow-x-hidden p-4 md:inset-0">
    <div class="relative max-h-full w-full max-w-lg">
        <div class="divide-y overflow-hidden rounded-lg bg-muted shadow-sm ring-1 ring-gray-100 dark:ring-white/5">
            <div class="px-4 py-5 sm:px-6">
                <div class="flex items-center justify-between">
                    <h3 class="md:text-lg">تغییر رمز عبور</h3>
                    <button data-modal-hide="password-modal" type="button">
                        <svg class="h-5 w-5"><use xlink:href="#close"></use></svg>
                        <span class="sr-only">بستن</span>
                    </button>
                </div>
            </div>

            <div class="space-y-6 px-4 py-5 sm:p-6">
                <form id="change-password-form" method="post" action="change-password.php">
                    <div class="mb-4">
                        <label for="currentPassword" class="relative block rounded-lg border shadow-base">
                            <input type="password" id="currentPassword" name="current_password"
                                   class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                                   placeholder="کلمه عبور فعلی"/>
                            <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/60 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm">
                                کلمه عبور فعلی
                            </span>
                        </label>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="relative block rounded-lg border shadow-base">
                            <input type="password" id="password" name="new_password"
                                   class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                                   placeholder="کلمه عبور جدید"/>
                            <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/60 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm">
                                کلمه عبور جدید
                            </span>
                        </label>
                    </div>

                    <div class="mb-4">
                        <label for="repeatPassword" class="relative block rounded-lg border shadow-base">
                            <input type="password" id="repeatPassword" name="repeat_password"
                                   class="peer w-full rounded-lg border-none bg-transparent px-4 py-3 placeholder-transparent focus:outline-hidden focus:ring-0"
                                   placeholder="تکرار کلمه عبور جدید"/>
                            <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/60 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm">
                                تکرار کلمه عبور جدید
                            </span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-x-4">
                        <button class="btn-primary w-full px-4 py-2 xs:w-fit opacity-50 cursor-not-allowed" type="submit" disabled>تغییر کلمه عبور</button>
                    </div>
                    <div id="password-message" class="mt-2 text-sm text-red-500"></div> <!-- برای نمایش پیام -->
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const form = document.getElementById("change-password-form");
        const current = document.getElementById("currentPassword");
        const password = document.getElementById("password");
        const repeat = document.getElementById("repeatPassword");
        const submitBtn = form.querySelector("button[type='submit']");
        const messageDiv = document.getElementById("password-message");

        function updateButtonState() {
            const allFilled = current.value.trim() && password.value.trim() && repeat.value.trim();
            const passwordsMatch = password.value === repeat.value;

            if (allFilled && passwordsMatch) {
                submitBtn.removeAttribute("disabled");
                submitBtn.classList.remove("opacity-50", "cursor-not-allowed");
            } else {
                submitBtn.setAttribute("disabled", "disabled");
                submitBtn.classList.add("opacity-50", "cursor-not-allowed");
            }
        }

        [current, password, repeat].forEach(input => input.addEventListener("input", updateButtonState));
        updateButtonState();

        form.addEventListener("submit", (e) => {
            e.preventDefault(); // جلوگیری از رفرش صفحه
            messageDiv.textContent = "در حال ارسال...";

            const formData = new FormData();
            formData.append("current_password", current.value);
            formData.append("new_password", password.value);
            formData.append("repeat_password", repeat.value);

            fetch("change-password.php", {
                method: "POST",
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        messageDiv.style.color = "green";
                        messageDiv.textContent = data.message;
                        form.reset();
                        updateButtonState();
                    } else {
                        messageDiv.style.color = "red";
                        messageDiv.textContent = data.message;
                    }
                })
                .catch(() => {
                    messageDiv.style.color = "red";
                    messageDiv.textContent = "خطا در ارتباط با سرور!";
                });
        });
    });
</script>
