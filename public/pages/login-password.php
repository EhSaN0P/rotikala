<?php require_once "../includes/includes.php" ?>
    <script src="../assets/scripts/login.js"></script>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

    $email = $_POST["user_email"] ?? null;
    $password = $_POST["user_password"] ?? null;

    if (!$email) {
        header('Location: login.php');
        exit;
    }

    if (!$password and isset($_POST["login_pass_btn"])) {
        $errors["password_empty"] = true;
    } else if ($password and isset($_POST["login_pass_btn"])) {
        $errors["password_match"] = Users::login($email, $password);
    }
} else {
    header('Location: login.php');
    exit;
}
?>


    <div class="flex min-h-screen items-center justify-center bg-background">
      <div class="container">
        <div
          class="relative mx-auto max-w-[450px] rounded-xl bg-muted p-5 shadow-base md:p-10"
        >
          <!-- Return -->
          <a
            href="login.php"
            class="absolute -top-3.5 -right-3.5 dark:hover:bg-muted shadow-base hover:bg-muted text-white hover:text-primary transition-all duration-200 hover: w-10 h-10 flex items-center justify-center rounded-full bg-primary"
          >
            <svg class="w-8 h-8">
              <use xlink:href="#chevron-right" />
            </svg>
          </a>
          <!-- Logo -->
          <a href="index.php">
            <img
              src="../assets/images/logo.svg"
              class="mx-auto mb-10 w-40"
              alt=""
            />
          </a>
          <h1 class="mb-10 text-lg">کلمه عبور را وارد کنید</h1>
          <div class="mb-4 space-y-4">
            <label
              for="username"
              class="relative block rounded-lg border shadow-base"
            >
                <form action="" method="post" id="login_form" >
                  <input type="hidden" name="user_email" value="<?=$_POST["user_email"]?>">
                  <input
                    type="password"
                    id="user_password"
                    name="user_password"
                    dir="auto"
                    class="peer w-full rounded-lg border-none bg-transparent p-4 text-left placeholder-transparent focus:outline-hidden focus:ring-0"
                    placeholder="کلمه عبور"
                  >
                </form>

              <span
                class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/90 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm"
              >
              </span>
            </label>
            <p class="h-5 text-sm text-red-500 dark:text-red-400">
              <!-- کلمه عبور اشتباه میباشد -->
            </p>
          </div>
          <ul class="mb-8 space-y-4">

            <li>
                <form class="hidden" action="forgot.php" id="forgetBTN" method="post">
                    <input type="hidden" name="user_email" value="<?=$_POST["user_email"]?>">
                </form>
              <button form="forgetBTN" class="btn-primary-nobg cursor-pointer text-sm w-fit">
                <span> فراموشی رمز عبور </span>
                <span>
                  <svg class="h-5 w-5">
                    <use xlink:href="#chevron-left" />
                  </svg>
                </span>
              </button>
            </li>
          </ul>
          <div>
            <button form="login_form" name="login_pass_btn" class="btn-primary w-full py-3">ورود</button>
          </div>
        </div>
      </div>
    </div>
    <?php
    if (!empty($errors)) {
        if (isset($errors["password_empty"])) {
            echo "<script>
            swal({
                icon: 'error',
                title: 'خطا',
                text: 'رمز عبور را وارد کنید'
            });
        </script>";
        } elseif (isset($errors["password_match"]) && $errors["password_match"] === false) {
            echo "<script>
            swal({
                icon: 'error',
                title: 'خطا',
                text: 'رمز عبور اشتباه است'
            });
        </script>";
        } elseif (isset($errors["password_match"]) && $errors["password_match"] === true) {
            echo "<script>
            swal({
                icon: 'success',
                title: 'خوش آمدید',
                text: 'برای ورود روی دکمه زیر کلیک کنید'
            }).then(() => {
                window.location.href = 'index.php';
            });
        </script>";
        }
    }
    ?>