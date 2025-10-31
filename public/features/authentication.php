<?php
require "../includes/includes2.php";
//login email exist check
if (isset($_POST) and isset($_POST['key_word'])) {
    if (!empty($_POST['key_word'])) {
        emailExists($_POST['key_word']);
    }

}
//sign in email exist check
if (isset($_POST) and isset($_POST['sign_in_email'])) {
    if (!empty($_POST['sign_in_email'])) {
        emailCheckForSignIn($_POST['sign_in_email']);
    }

}
//for resetting the password
if (isset($_POST) and isset($_POST['reset_email'])) {
    if (!empty($_POST['reset_email'])) {
        resetPassword($_POST['reset_email']);
    }

}

//for verification the email for sign in
if (isset($_POST) and isset($_POST['sign_in_email_otp'])) {
    if (!empty($_POST['sign_in_email_otp'])) {
        verficateEmail($_POST['sign_in_email_otp']);
    }

}

if (isset($_POST) and isset($_POST['change_pass_email']) and isset($_POST['new_pass'])) {
    updatePassword($_POST['change_pass_email'], $_POST['new_pass']);
}

//finalize the sign in
if (isset($_POST) and isset($_POST['signInEmail'])  and isset($_POST['SignInPass']) ) {
     signIn($_POST['signInEmail'], $_POST['SignInPass']);
}









function emailExists($email){
    $key_word = $email;
    if (Users::userExists($key_word)){
        echo ' 
                <p class="h-5 text-sm " style="color: forestgreen">
                    ایمیل معتبر است
                </p>
                <script !src="">
                $(()=>{
                    $("#submit_btn").attr("disabled", false);
                })
                </script>
            ';
    }
    else{
        echo '
                  <p class="h-5 text-sm text-red-500 dark:text-red-400">
                    <a href="sign-in.php">
                                  ایمیل نامعتبر است ،برای ثبت نام کلیک کنید
                    </a>
                </p>
                
                <script !src="">
                $(()=>{
                    $("#submit_btn").attr("disabled", true);
                })
                </script>
            ';
    }


}

function emailCheckForSignIn($email){
    $key_word = $email;
    if (!Users::userExists($key_word)){
        echo ' 
                <p class="h-5 text-sm " style="color: forestgreen">
                   
                </p>
                <script !src="">
                $(()=>{
                    $("#submit_btn").attr("disabled", false);
                })
                </script>
            ';
    }
    else{
        echo '
                  <p class="h-5 text-sm text-red-500 dark:text-red-400">
                    <a href="login.php">
                        حسابی با این ایمیل از قبل وجود دارد ،برای ورود کلیک کنید
                    </a>
                </p>
                
                <script !src="">
                $(()=>{
                    $("#submit_btn").attr("disabled", true);
                })
                </script>
            ';
    }


}

function resetPassword($email){
    $code = Users::resetPassword($email);
    echo $code;
}

function verficateEmail($email){
    $code = Users::emailVerification($email);
    echo $code;
}

function updatePassword($email,$newPassword){
    $result = Users::updatePassword($email,$newPassword);
    if ($result){
    echo "ok";
    }
    else{
        echo "error";
    }
}


function signIn($email,$password){
   return Users::signIn($email,$password);

}