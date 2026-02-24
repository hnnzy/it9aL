<?php
session_start();
session_destroy();

// Delete cookie
setcookie("user_email", "", time() - 3600, "/");

// Redirect to login
header("Location: login.php");
exit();