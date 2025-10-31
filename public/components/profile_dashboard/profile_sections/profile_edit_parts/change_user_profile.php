<?php

if (!isset($_SESSION["upload_token"])) {
    $_SESSION["upload_token"] = bin2hex(random_bytes(32));
}
$upload_token = $_SESSION["upload_token"];

if ($_SERVER["REQUEST_METHOD"] == "POST" &&
        isset($_SESSION["user_id"]) &&
        isset($_FILES["profile_photo"]) &&
        isset($_POST["upload_token"]) &&
        $_POST["upload_token"] === $_SESSION["upload_token"]
) {
    unset($_SESSION["upload_token"]);

    $img = $_FILES["profile_photo"];
    $tmp_name = $img["tmp_name"];
    $original_name = basename($img["name"]);
    $extension = pathinfo($original_name, PATHINFO_EXTENSION);

    $prefix = "usr";
    $date = date("Ymd");
    $unique = uniqid();
    $final_name = $prefix . "_" . $date . "_" . $unique . "." . $extension;

    $base_path = "../user_profiles/";
    $final_path = $base_path . $final_name;

    if (move_uploaded_file($tmp_name, $final_path)) {
        $_SESSION["upload_success"] = true;
        $_SESSION["avatar_url"] = $final_path;
        Users::editUserProfile($final_path,$_SESSION["user_id"]);
    } else {
        $_SESSION["upload_success"] = false;
    }

    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}
?>

<?php if (isset($_SESSION["upload_success"])): ?>
    <script>
        window.addEventListener("DOMContentLoaded", () => {
            const modal = document.getElementById("profilePhoto-modal");
            if (modal) modal.classList.add("hidden");
        });
    </script>
    <?php unset($_SESSION["upload_success"]); ?>
<?php endif; ?>

<div id="profilePhoto-modal" class="main-scroll fixed left-0 right-0 top-0 z-50 h-auto w-full p-4 hidden">
    <div class="relative w-full max-w-md mx-auto">
        <div class="rounded-lg bg-muted shadow-sm ring-1 ring-gray-100 dark:ring-white/5">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                <h3 class="md:text-lg">تغییر عکس پروفایل</h3>
                <button type="button" onclick="document.getElementById('profilePhoto-modal').classList.add('hidden')">
                    <svg class="h-5 w-5"><use xlink:href="#close"></use></svg>
                    <span class="sr-only">بستن</span>
                </button>
            </div>

            <form id="profile-photo-form" enctype="multipart/form-data" class="space-y-6 px-4 py-5 sm:p-6" method="post" action="">
                <div class="flex flex-col items-center gap-4">
                    <img
                            src="<?= isset($_SESSION["avatar_url"]) ? htmlspecialchars($_SESSION["avatar_url"]) : 'default.jpg' ?>"
                            alt="Preview"
                            id="profile-preview"
                            class="h-24 w-24 rounded-full object-cover border"
                    />

                    <input
                            type="file"
                            name="profile_photo"
                            id="profile-photo-input"
                            accept="image/*"
                            class="block w-full text-sm text-gray-600 file:mr-4 file:rounded file:border file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-200"
                    />
                    <input type="hidden" name="upload_token" value="<?= $upload_token ?>">
                </div>

                <div class="flex items-center justify-end gap-x-4">
                    <button type="submit" class="btn-primary w-full px-4 py-2 xs:w-24">تأیید</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const input = document.getElementById("profile-photo-input");
    const preview = document.getElementById("profile-preview");

    input.addEventListener("change", function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>