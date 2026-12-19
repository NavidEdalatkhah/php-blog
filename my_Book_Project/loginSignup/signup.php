<?php

session_start();
$regName = $_SESSION["regName"] ?? "";
$regLastname = $_SESSION["regLastname"] ?? "";
$regEmail = $_SESSION["regEmail"] ?? "";
$regPassword = $_SESSION["regPassword"] ?? "";
$regPhone = $_SESSION["regPhone"] ?? "";



$regNameMsg = $_SESSION["regNameMsg"] ?? "";
$regLastnameMsg=$_SESSION["regLastnameMsg"] ?? "";
$regEmailMsg = $_SESSION["regEmailMsg"] ?? "";
$regPasswordMsg = $_SESSION["regPasswordMsg"] ?? "";
$regPhoneMsg = $_SESSION["regPhoneMsg"] ?? "";


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signUp</title>
</head>

<body style="background-color: darkgray;">

    <div style="text-align: center; margin-top:30px ;">
        <form action="validation.php" method="POST">
            <input type="hidden" name="action" value="signup">
            <label>Name :
                <input type="text" name="regName" value="<?= htmlspecialchars($regName, ENT_QUOTES, 'UTF-8') ?>">
                <br>
                <span style="color: red;"><?php echo $regNameMsg;
                unset($_SESSION["regNameMsg"]) ?>
                </span>
            </label>
            <br>
            <br>
            <label>Family :
                <input type="text" name="regLastname" value="<?= htmlspecialchars($regLastname, ENT_QUOTES, 'UTF-8') ?>">
                <br>
                <span style="color: red;"><?php echo $regLastnameMsg;
                unset($_SESSION["regLastnameMsg"]) ?>
                </span>
            </label>
            <br>
            <br>
            <label>Phone :
                <input type="number" name="regPhone" value="<?= htmlspecialchars($regPhone, ENT_QUOTES, 'UTF-8') ?>">
                <br>
                <span style="color: red;"><?php echo $regPhoneMsg;
                unset($_SESSION["regPhoneMsg"]) ?>
                </span>
            </label>
            <br>
            <br>
            <label>Email :
                <input type="text" name="regEmail" value="<?= htmlspecialchars($regEmail, ENT_QUOTES, 'UTF-8') ?>">
                <br>
                <span style="color: red;"><?php echo $regEmailMsg;
                unset($_SESSION["regEmailMsg"]) ?></span>
            </label>
            <br>
            <br>
            <label>Password :
                <input type="password" name="regPassword" value="<?php echo $regPassword ?>">
                <br>
                <span style="color: red;"><?php echo $regPasswordMsg;
                unset($_SESSION["regPasswordMsg"]) ?></span>
            </label>
            <br>
            <br>
            <input type="submit">
            <br>
            <br>
            <a href="login.php">Log in</a>
            <?php

            unset(
                $_SESSION["regName"],
                $_SESSION["regLastname"],
                $_SESSION["regEmail"],
                $_SESSION["regPhone"]
            );
            ?>

        </form>
    </div>
</body>

</html>