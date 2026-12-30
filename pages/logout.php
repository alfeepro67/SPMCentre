<?php
session_start();

$_SESSION['logout_message'] = "You have logged out successfully.";

unset($_SESSION['user_id']);

header("Location: ../index.php");
exit;
?>