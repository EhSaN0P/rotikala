
<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['password']) and isset($_POST['email'])) {
    $user_email = $_POST['email'];
    $user_password = $_POST['password'];
}
else{
    header("Location: sign-in.php");
}


?>

<?php require_once "../includes/includes.php"?>
<script src= "../assets/scripts/sign-in-otp.js"></script>

<div class="flex min-h-screen items-center justify-center bg-background">
    <div class="container">
        <div
                class="relative mx-auto max-w-[450px] rounded-xl bg-muted p-5 shadow-base md:p-10"
        >
            <!-- Return -->
            <a
                    href="sign-in.php"
                    class="absolute -top-3.5 -right-3.5 shadow-base hover:bg-muted dark:hover:bg-muted text-white hover:text-primary transition-all duration-200 hover:text-primary w-10 h-10 flex items-center justify-center rounded-full bg-primary"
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
            <h1 class="mb-10 text-lg">کد تایید را وارد کنید</h1>
            <div class="mb-4 space-y-4">
                <form
                        id="otp-form"
                        class="flex items-center justify-between gap-x-2"
                        dir="ltr"
                >
                    <input
                            type="number"
                            inputmode="numeric"
                            class="otp-input h-14 w-14 rounded-lg border bg-muted text-center text-lg outline-hidden xs:h-16 xs:w-16"
                            maxlength="1"
                    />
                    <input
                            type="number"
                            inputmode="numeric"
                            class="otp-input h-14 w-14 rounded-lg border bg-muted text-center text-lg outline-hidden xs:h-16 xs:w-16"
                            maxlength="1"
                    />
                    <input
                            type="number"
                            inputmode="numeric"
                            class="otp-input h-14 w-14 rounded-lg border bg-muted text-center text-lg outline-hidden xs:h-16 xs:w-16"
                            maxlength="1"
                    />
                    <input
                            type="number"
                            inputmode="numeric"
                            class="otp-input h-14 w-14 rounded-lg border bg-muted text-center text-lg outline-hidden xs:h-16 xs:w-16"
                            maxlength="1"
                    />
                </form>
                <div class="">

                </div>
            </div>
            <ul class="mb-8 space-y-4">
                <li>
                    <p
                            class="text-sky-500 dark:text-sky-400 text-sm"
                            id="countdownSection"
                    >
                        زمان باقی‌مانده تا ارسال مجدد
                        <span id="countdown" class="font-bold">2:00</span>
                    </p>
                    <button
                            id="resendButton"
                            onclick="resendOTP()"
                            class="hidden! btn-primary-nobg text-sm w-fit"
                    >
                        <span> ارسال مجدد </span>
                        <span>
                  <svg class="h-5 w-5">
                    <use xlink:href="#chevron-left" />
                  </svg>
                </span>
                    </button>
                </li>
            </ul>

        </div>
    </div>
</div>


<script !src="">
    $(function () {
        let code
        const userEmail = "<?= addslashes($user_email) ?>";
        const userPass = "<?= addslashes($user_password) ?>";

        // ارسال اولیه OTP
        $.post("../features/authentication.php", { sign_in_email_otp: userEmail }, (response) => {
            code = response
            console.log(code)
        });

        let countdownMinutes = 2;
        let countdownSeconds = 0;
        let countdownInterval;

        function updateCountdown() {
            $("#countdown").text(`${countdownMinutes}:${countdownSeconds.toString().padStart(2, "0")}`);
        }

        function startCountdown() {
            clearInterval(countdownInterval);
            updateCountdown();

            countdownInterval = setInterval(() => {
                if (countdownMinutes === 0 && countdownSeconds === 0) {
                    clearInterval(countdownInterval);
                    $("#resendButton").removeClass("hidden!").prop("disabled", false);
                    $("#countdownSection").addClass("hidden");
                } else {
                    if (countdownSeconds === 0) {
                        countdownMinutes--;
                        countdownSeconds = 59;
                    } else {
                        countdownSeconds--;
                    }
                    updateCountdown();
                }
            }, 1000);
        }

        function resendOTP() {
            if (countdownMinutes !== 0 || countdownSeconds !== 0) return;

            $.post("../features/authentication.php", { sign_in_email_otp: userEmail }, (response) => {
                code = response

            });

            countdownMinutes = 2;
            countdownSeconds = 0;
            updateCountdown();
            $("#resendButton").addClass("hidden!").prop("disabled", true);
            $("#countdownSection").removeClass("hidden");

            startCountdown();
        }

        startCountdown();

        const $form = $("#otp-form");
        const $inputs = $(".otp-input");
        const $verifyBtn = $("#verify-btn");

        $inputs.first().focus();

        const isAllInputFilled = () => $inputs.toArray().every((i) => $(i).val());
        const getOtpText = () => $inputs.map((_, i) => $(i).val()).get().join("");

        const toggleFilledClass = (field) => {
            $(field).val()
                ? $(field).addClass("border-primary!")
                : $(field).removeClass("border-primary!");
        };

        const verifyOTP = () => {
            if (isAllInputFilled()) {
                const text = getOtpText();
                if (text == code){

                    $.post("../features/authentication.php", { signInEmail: userEmail ,SignInPass:userPass }, (response) => {
                        console.log(response)
                    });

                    swal({
                        icon: "success",
                        title:"موفق",
                        text:"اکانت شما با موفقیت ساخته شد"
                    }).then(()=>{
                        window.location.href = `login.php`;
                    })
                }
                else {
                    swal({
                        icon: "error",
                        title:"خطا",
                        text:"عدم هماهنگی کد تایید،لطفا تا ارسال مجدد صبر کنید "
                    })

                }


            }
        };

        $form.on("input", ".otp-input", function (e) {
            const $target = $(e.target);
            toggleFilledClass($target);
            const $next = $target.next(".otp-input");
            if ($next.length) $next.focus();
            verifyOTP();
        });

        $inputs.each(function (index) {
            const $input = $(this);
            toggleFilledClass($input);

            $input.on("paste", function (e) {
                e.preventDefault();
                const text = e.originalEvent.clipboardData.getData("text");
                $inputs.each(function (i) {
                    if (i >= index && text[i - index]) {
                        $(this).focus().val(text[i - index]);
                        toggleFilledClass(this);
                        verifyOTP();
                    }
                });
            });

            $input.on("keydown", function (e) {
                if (e.keyCode === 8) {
                    e.preventDefault();
                    $input.val("");
                    toggleFilledClass(this);
                    const $prev = $input.prev(".otp-input");
                    if ($prev.length) $prev.focus();
                } else if ($input.val() && $input.next(".otp-input").length) {
                    $input.next(".otp-input").focus();
                }
            });
        });

        $verifyBtn.on("click", verifyOTP);
        $("#resendButton").on("click", resendOTP);
    });
</script>