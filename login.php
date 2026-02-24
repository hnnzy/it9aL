<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    // Simple login (for activity only)
    if ($email == "admin@gmail.com" && $password == "12345678") {

        // Create SESSION
        $_SESSION["user"] = $email;

        // Create COOKIE (expires in 1 hour)
        setcookie("user_email", $email, time() + 3600, "/");

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">
    Email:<br>
    <input type="text" name="email"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

<p style="color:red;"><?php echo $error; ?></p>

<p>Test Account:<br>
Email: admin@gmail.com<br>
Password: 12345678</p>

</body>
</html>