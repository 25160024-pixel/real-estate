<?php
require_once 'config.php';
// Clear session and cookie for user
session_unset();
session_destroy();
// Clear remember cookie safely
set_secure_cookie('user_id', '', time() - 3600);
header('Location: index.php');
exit;
?>