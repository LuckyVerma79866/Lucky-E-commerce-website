<?php
include 'includes/config.php';

if (is_user_logged_in()) {
    session_destroy();
    $_SESSION = [];
}

header('Location: login.php');
exit();
?>
