<?php
ob_start();

require_once "../includes/includes.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['logout_btn'])) {
    Login::LogOut($_SESSION["user_id"]);
    unset($_SESSION["user_id"]);
    unset($_SESSION);
}
if (empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

require_once "../includes/links.html";
require_once "../components/profile_dashboard/profile_sections/profile-favorite-empty.php";

ob_end_flush();
?>