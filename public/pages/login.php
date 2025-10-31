
<?php require_once "../includes/includes.php"?>
<script src= "../assets/scripts/login.js"></script>

    <div class="flex min-h-screen items-center justify-center bg-background">
      <div class="container">
        <div
          class="mx-auto max-w-[450px] rounded-xl bg-muted p-5 shadow-base md:p-10"
        >
          <!-- Logo -->
          <a href="index.php">
            <img
              src="../assets/images/logo.svg"
              class="mx-auto mb-10 w-40"
              alt=""
            />
          </a>
          <h1 class="mb-10 text-center text-lg">ورود | ثبت نام</h1>
          <form method="post" action="login-password.php" id="email_form" class="mb-4 space-y-4">
            <label
              for="user_email"
              class="relative block rounded-lg border shadow-base"
            >
              <input
                type="text"
                id="user_email"
                dir="auto"
                name="user_email"
                class="peer w-full rounded-lg border-none bg-transparent p-4 text-left placeholder-transparent focus:outline-hidden focus:ring-0"
                placeholder=" ایمیل "
              />

              <span
                class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/90 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm"
              >
                ایمیل
              </span>
            </label>
            <div id="user_email_check_div">

            </div>
          </form>
            <div class="g-recaptcha" data-sitekey="6LeGEeorAAAAALB6HN8FJLRYSyfqqNsjr89QBihx"></div>

            <div class="mb-5">
            <button class="btn-primary w-full py-3 cursor-pointer" form="email_form" disabled id="submit_btn">ورود</button>
          </div>
          <p class="text-center text-sm text-text/90">
            با ورود به فروشگاه,
            <a href="rules-and-terms.html" class="text-primary">
              کلیه قوانین</a
            >
            را می‌پذیرم
          </p>
        </div>
      </div>
    </div>

