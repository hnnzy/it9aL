<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION["user"];
$cookieUser = $_COOKIE["user_email"] ?? "No cookie found";
?>

<h2>Dashboard</h2>

<?php
// GET usage
if (isset($_GET["login"])) {
    echo "<p style='color:green;'>Login successful!</p>";
}
?>

<p><strong>Session User:</strong> <?php echo $user; ?></p>
<p><strong>Cookie User:</strong> <?php echo $cookieUser; ?></p>

<a href="logout.php">Logout</a>