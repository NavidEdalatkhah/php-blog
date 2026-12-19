<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

$logValid = true;
$regValid = true;

$action = $_POST["action"] ?? "";

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "formDB";

try {
    $conn = new mysqli($servername, $dbusername, $dbpassword);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    die("خطا در اتصال به پایگاه داده");
}

/* register section */
if ($action == "signup") {

    $regName = trim($_POST["regName"] ?? "");
    $regLastname = trim($_POST["regLastname"] ?? "");
    $regEmail = strtolower(trim($_POST["regEmail"] ?? ""));
    $regPassword = $_POST["regPassword"] ?? "";
    $regPhone = trim($_POST["regPhone"] ?? "");



    $_SESSION["regName"] = $regName;
    $_SESSION["regLastname"] = $regLastname;
    $_SESSION["regEmail"] = $regEmail;
    $_SESSION["regPhone"] = $regPhone;


    if (empty($regName)) {
        $regValid = false;
        $_SESSION["regNameMsg"] = "نام خود را وارد کنید";
    } elseif (mb_strlen($regName) > 50) {
        $regValid = false;
        $_SESSION["regNameMsg"] = "نام حداکثر ۵۰ کاراکتر باشد";
    }elseif(mb_strlen($regLastname) > 50){
        $regValid=false;
        $_SESSION["regLastnameMsg"]="نام خانوادگی حداکثر 50 کاراکتر باشد";
    }
    if (empty($regPhone)) {
        $regValid = false;
        $_SESSION["regPhoneMsg"] = "شماره تلفن همراه خود را وارد کنید";

    } elseif (!preg_match('/^09[0-9]{9}$/', $regPhone)) {
        $regValid = false;
        $_SESSION["regPhoneMsg"] = "شماره موبایل را به صورت 09123456789 وارد کنید";
    }
    if (empty($regEmail)) {
        $regValid = false;
        $_SESSION["regEmailMsg"] = "ایمیل خود را وارد کنید";
    } elseif (!filter_var($regEmail, FILTER_VALIDATE_EMAIL)) {
        $regValid = false;
        $_SESSION["regEmailMsg"] = "ایمیل را به درستی وارد کنید";
    } elseif (mb_strlen($regEmail) > 255) {
        $regValid = false;
        $_SESSION["regEmailMsg"] = "ایمیل حداکثر 255 کاراکتر باشد";
    }
    if (empty($regPassword)) {
        $regValid = false;
        $_SESSION["regPasswordMsg"] = "رمز عبور را وارد کنید";
    } elseif (!filter_var($regPassword, FILTER_VALIDATE_REGEXP, array("options" => array("regexp" => "/^.{8,50}$/")))) {
        $regValid = false;
        $_SESSION["regPasswordMsg"] = "حداقل 8 و حداکثر 50 کارکتر وارد کنید";
    }
    if (!$regValid) {
        header("Location: signup.php");
        exit();
    } else {
        $createDB = "CREATE DATABASE IF NOT EXISTS formDB";
        $conn->query($createDB);
        $conn->select_db($dbname);

        $createUserTable = "CREATE TABLE IF NOT EXISTS users (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        firstname VARCHAR(50) NOT NULL,
        lastname VARCHAR(50),
        phone VARCHAR(20) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL)";

        $conn->query($createUserTable);

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $regEmail);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $_SESSION["regEmailMsg"] = "این ایمیل قبلا ثبت شده است";
            header("Location: signup.php");
            exit();
        }
        $check->close();

        $passHash = password_hash($regPassword, PASSWORD_DEFAULT);

        $insertDataUserTable = $conn->prepare("INSERT INTO users(firstname,lastname,phone,email,password)
        VALUES(?,?,?,?,?)");
        $insertDataUserTable->bind_param("sssss", $regName, $regLastname, $regPhone, $regEmail, $passHash);
        try {
            $insertDataUserTable->execute();
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {   // کد خطای مقدار تکراری
                $_SESSION["regEmailMsg"] = "این ایمیل قبلا ثبت شده است";
                header("Location: signup.php");
                exit();
            }
            error_log($e->getMessage());
            die("خطا در ثبت اطلاعات");
        }
        $insertDataUserTable->close();


        $userId = $conn->insert_id;
        session_regenerate_id(true);
        $_SESSION["user_id"] = $userId;

        unset(
            $_SESSION["regName"],
            $_SESSION["regLastname"],
            $_SESSION["regEmail"],
            $_SESSION["regPhone"]
        );
        header("Location: ../bookWebSite/pages/layout.php");
        exit();
    }
}

/* Login Section*/
if ($action == "login") {

    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    $_SESSION["email"] = $email;

    if (empty($email)) {
        $logValid = false;
        $_SESSION["emailMsg"] = "ایمیل خود را وارد کنید";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $logValid = false;
        $_SESSION["emailMsg"] = "ایمیل به درستی وارد شود";
    }
    if (empty($password)) {
        $logValid = false;
        $_SESSION["passwordMsg"] = "رمز عبور خود را وارد کنید";
    }
    if (!$logValid) {
        header("Location: login.php");
        exit();
    }
    $conn->select_db($dbname);
    $loginCheck = $conn->prepare("SELECT id,firstname, email, password,phone FROM users WHERE email=?");
    $loginCheck->bind_param("s", $email);
    $loginCheck->execute();
    $loginResult = $loginCheck->get_result();


    if ($loginResult->num_rows > 0) {

        $loginArray = $loginResult->fetch_assoc();

        if (password_verify($password, $loginArray["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $loginArray["id"];
        } else {
            $logValid = false;
            $_SESSION["logMsg"] = "نام کاربری یا رمز عبور اشتباه است";
        }
    } else {
        $logValid = false;
        $_SESSION["logMsg"] = "نام کاربری یا رمز عبور اشتباه است";
    }
    $loginCheck->close();

}
if ($action === "login" && $logValid) {
    unset($_SESSION["email"]);
    header("Location: ../bookWebSite/pages/layout.php");
} else {
    header("Location: login.php");
}
exit();



?>