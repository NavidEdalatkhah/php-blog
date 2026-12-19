<?php

session_start();

$email = $_SESSION["email"] ?? "";
$password = $_SESSION["password"] ?? "";
$emailMsg = $_SESSION["emailMsg"] ?? "";
$passwordMsg = $_SESSION["passwordMsg"] ?? "";
$signupMsg = $_SESSION["signupMsg"] ?? "";
$test = $_SESSION["test"] ?? "";

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
</head>

<body>
    <div style="text-align: center; margin-top:30px ;">
        <form action="validation.php" method="POST">
            <input type="hidden" name="action" value="login">
            <label>Email :
                <input id="email" type="text" name="email" value="<?php echo $email;
                unset($_SESSION["email"]); ?>">
                <br>
                <span style="color: red;"><?php echo $emailMsg;
                unset($_SESSION["emailMsg"]); ?></span>
            </label>
            <br>
            <br>
            <label>Password :
                <input id="password" type="password" name="password" value="<?php echo $password;
                unset($_SESSION["password"]); ?>">
                <br>
                <span style="color: red;"><?php echo $passwordMsg;
                unset($_SESSION["passwordMsg"]); ?>
                </span>
            </label>
            <br>
            <br>
            <input type="submit">
            <br>
            <br>
            <a href="signup.php">Sign up</a>
            <br>
            <span style="color: red;"><?php echo $signupMsg;
            unset($_SESSION["signupMsg"]) ?></span>
            <br>
            <br>
            <br>
            <span style="color: green;"><?php echo $test;
            unset($_SESSION["logMsg"])?></span>
        </form>
    </div>
</body>

</html>