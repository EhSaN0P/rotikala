
    <?php require_once "../includes/includes.php"?>
    <script src= "../assets/scripts/forget.js"></script>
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
          <h1 class="mb-10 text-center text-lg">فراموشی کلمه عبور</h1>
          <div class="mb-4 space-y-4">
            <label
              for="username"
              class="relative block rounded-lg border shadow-base"
            >
                <form action="forgot-otp.php" method="post" id="reset_password_btn">
                  <input
                    type="text"
                    id="user_email"
                    name="user_email"
                    dir="auto"
                    class="peer w-full rounded-lg border-none bg-transparent p-4 text-left placeholder-transparent focus:outline-hidden focus:ring-0"
                    placeholder=" ایمیل "
                    value="<?php echo isset($_POST["user_email"]) ?$_POST["user_email"]: "" ;?>"
                  />
                </form>

              <span
                class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/90 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm"
              >
                 ایمیل
              </span>
            </label>
              <div id="user_email_check_div">

              </div>
          </div>
          <div>
              <button class="btn-primary w-full py-3 cursor-pointer "  form="reset_password_btn" disabled id="submit_btn">بازیابی کلمه عبور</button>
          </div>
        </div>
      </div>
    </div>
