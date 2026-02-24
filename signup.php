<?php
session_start();

$nameErr = $emailErr = $passErr = $confirmErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    }

    if (strlen($_POST["password"]) < 6) {
        $passErr = "Password must be at least 6 characters";
    }

    if ($_POST["password"] != $_POST["confirm"]) {
        $confirmErr = "Passwords do not match";
    }

    // If no errors → redirect
    if ($emailErr == "" && $passErr == "" && $confirmErr == "") {

        $_SESSION["registered_email"] = $_POST["email"];
        $_SESSION["registered_password"] = $_POST["password"];

        header("Location: login.php?status=registered");
        exit(); // VERY IMPORTANT
    }
}
?>

<h2>Signup</h2>
<form method="POST">
Name:<br>
<input type="text" name="name"> <?php echo $nameErr; ?><br><br>

Email:<br>
<input type="text" name="email"> <?php echo $emailErr; ?><br><br>

Password:<br>
<input type="password" name="password"> <?php echo $passErr; ?><br><br>

Confirm Password:<br>
<input type="password" name="confirm"> <?php echo $confirmErr; ?><br><br>

<button type="submit">Signup</button>
</form>

<a href="login.php">Go to Login</a>