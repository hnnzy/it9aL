<?php
session_start();

// If no session, go back to login
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION["user"];
$cookieUser = isset($_COOKIE["user_email"]) ? $_COOKIE["user_email"] : "No cookie found";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome to Dashboard</h2>

<p><strong>Session User:</strong> <?php echo $user; ?></p>
<p><strong>Cookie User:</strong> <?php echo $cookieUser; ?></p>

<a href="logout.php">Logout</a>

</body>
</html>