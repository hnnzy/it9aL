<?php
session_start();

$loginErr = "";
$email = "";

// Get registered user safely
$registered_email = $_SESSION["registered_email"] ?? "";
$registered_password = $_SESSION["registered_password"] ?? "";

// Cookie autofill
if (isset($_COOKIE["user_email"])) {
    $email = $_COOKIE["user_email"];
}

// Show GET message
if (isset($_GET["status"]) && $_GET["status"] == "registered") {
    echo "<p style='color:green;'>Signup successful. Please login.</p>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    if ($email == $registered_email && $password == $registered_password) {

        // Session login
        $_SESSION["user"] = $email;

        // Cookie (1 hour)
        setcookie("user_email", $email, time() + 3600, "/");

        header("Location: dashboard.php?login=success");
        exit();

    } else {
        $loginErr = "Invalid email or password";
    }
}
?>

<h2>Login</h2>
<form method="POST">
Email:<br>
<input type="text" name="email" value="<?php echo $email; ?>"><br><br>

Password:<br>
<input type="password" name="password"><br><br>

<button type="submit">Login</button>
</form>

<p style="color:red;"><?php echo $loginErr; ?></p>

<a href="signup.php">Create Account</a>