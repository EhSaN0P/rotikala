
<?php require_once "../includes/includes.php"?>
<script src= "../assets/scripts/sign-in.js"></script>


<div class="flex min-h-screen items-center justify-center bg-background">


  <div class="container">


    <form action="sign-in-otp.php" method="post"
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
      <h1 class="mb-10 text-lg"> لطفا فرم ثبت نام را کامل کنید</h1>
      <div class="mb-4 space-y-4">
        <label
                for="email"
                class="relative block rounded-lg border shadow-base"
        >
          <input
                  type="email"
                  id="email"
                  name="email"
                  dir="auto"
                  class="peer w-full rounded-lg border-none bg-transparent p-4 text-left placeholder-transparent focus:outline-hidden focus:ring-0"
                  placeholder="ایمیل"
                  required
          />

          <span
                  class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/90 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm"
          >
                ایمیل
              </span>
        </label>
        <div id="user_email_check_div">
            <br>
        </div>
      </div>

      <div class="mb-4 space-y-4">
        <label
                for="password"
                class="relative block rounded-lg border shadow-base"
        >
          <input
                  type="password"
                  id="password"
                  name="password"
                  dir="auto"
                  class="peer w-full rounded-lg border-none bg-transparent p-4 text-left placeholder-transparent focus:outline-hidden focus:ring-0"
                  placeholder="کلمه عبور "
                  required
          />

          <span
                  class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/90 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm"
          >
                کلمه عبور
              </span>
        </label>
        <p class="opacity-0 h-5 text-sm text-red-500 dark:text-red-400"></p>

      </div>
            <div class="g-recaptcha" data-sitekey="6LeGEeorAAAAALB6HN8FJLRYSyfqqNsjr89QBihx"></div>

      <div>
        <button disabled type="submit" id="submit_btn" class="btn-primary w-full py-3">تایید</button>
      </div>
    </form>
  </div>


</div>


