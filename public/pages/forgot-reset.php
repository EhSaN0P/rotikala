    <?php require_once "../includes/includes.php"?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["user_email"]) and isset($_SESSION)){
    $user_email = $_SESSION["user_email"];

}
if (empty($_SESSION)){
    header('Location: forgot.php');
}

?>

    <script src= "../assets/scripts/forget-reset.js"></script>

    <div class="flex min-h-screen items-center justify-center bg-background">
      <div class="container">
        <div
          class="mx-auto max-w-[450px] rounded-xl bg-muted p-5 shadow-base md:p-10"
        >
          <!-- Logo -->
          <a href="#">
            <img
              src="../assets/images/logo.svg"
              class="mx-auto mb-10 w-40"
              alt=""
            />
          </a>
          <h1 class="mb-10 text-lg">تغییر کلمه عبور</h1>
          <div class="mb-4 space-y-4">
            <label
              for="password"
              class="relative block rounded-lg border shadow-base"
            >
                <form action="" method="post" id="change_pass_btn">
                      <input type="hidden" name="user_email" value="<?=$user_email?>">
                      <input
                        type="text"
                        id="password"
                        name="user_password"
                        dir="auto"
                        class="peer w-full rounded-lg border-none bg-transparent p-4 text-left placeholder-transparent focus:outline-hidden focus:ring-0"
                        placeholder="کلمه عبور جدید"
                      />

                </form>
              <span
                class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-muted px-2 py-0.5 text-sm text-text/90 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm"
              >
                کلمه عبور جدید
              </span>
            </label>
            <p class="h-5 text-sm text-red-500 dark:text-red-400"></p>
          </div>
          <div>
            <button disabled form="change_pass_btn" class="change_pass_btn btn-primary w-full py-3">تایید</button>
          </div>
        </div>
      </div>
    </div>


  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST"){
     $user_email = $_POST["user_email"];
     $user_password = $_POST["user_password"];

     echo "
      <script>
          $(()=>{
          
            $.post(
                  '../features/authentication.php',
                  {
                    change_pass_email: '$user_email' ,
                    new_pass:'$user_password'
                  },
                  (response) => {
                    if (response=='ok'){
                          swal({
                              icon: 'success',
                              title: 'موفق',
                              text: ' رمز عبور با موفقیت عوض شد',             
                        
                              }).then(()=>{
                                  location.href = 'login.php';
                              })
                    }
                    else if (response=='error'){
                        swal({
                              icon: 'error',
                              title: 'خطا',
                              }).then(()=>{
                                  location.href = 'login.php';
                              })
                    }
                  }
                );
            })
    
    </script>
     
     ";

  }
  ?>
