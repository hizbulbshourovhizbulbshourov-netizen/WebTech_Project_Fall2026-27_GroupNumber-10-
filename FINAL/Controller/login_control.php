<?php
require_once __DIR__ . "/../Model/db.php";

session_start();
$emailError = $passwordError = $userTypeError = "";
$hasError = "";

// Remember me cookie theke ager login (password cookie te rakha hoy na)
$formLogin = $_COOKIE["remember_login"] ?? "";
$formType = $_COOKIE["remember_type"] ?? "";
if (!in_array($formType, ["admin", "customer", "seller", "manager"], true)) {
    $formType = "";
}
$rememberChecked = ($formLogin !== "");

if (isset($_POST["login"])) {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $userType = $_POST["user_type"] ?? "";

    // error holeo form e ager lekha thakbe
    $formLogin = $email;
    $formType = $userType;
    $rememberChecked = isset($_POST["remember"]);

    if (empty($email)) {
        $emailError = "Username / Email cannot be empty.";
        $hasError = 1;
    } elseif (strpos($email, "@") !== false && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
        $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password cannot be empty.";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = 1;
    }

    if (empty($userType)) {
        $userTypeError = "Please select a user type.";
        $hasError = 1;
    } elseif (!in_array($userType, ["admin", "customer", "seller", "manager"], true)) {
        $userTypeError = "Invalid user type.";
        $hasError = 1;
    }

    // user type => [table, username diye login hobe kina, dashboard page, session role, name column]
    $tables = [
        "admin"    => ["admin", true, "admin_list.php", "admin", "fullname"],
        "customer" => ["customer", true, "customer_list.php", "customer", "fullname"],
        "seller"   => ["restaurant_owner", false, "owner_list.php", "owner", "ownername"],
        "manager"  => ["delivery_man", false, "delman_list.php", "delman", "fullname"]
    ];

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();
        $user = $mydb->checkLogin($connobj, $tables[$userType][0], $email, $password, $tables[$userType][1]);
        $mydb->closeConn($connobj);

        if ($user !== false) {
            // ---------- SESSION ----------
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"] = $tables[$userType][3];
            $_SESSION["name"] = $user[$tables[$userType][4]];

            // ---------- COOKIE (Remember me) ----------
            $cookieOptions = ["expires" => time() + 7 * 24 * 60 * 60, "path" => "/", "httponly" => true, "samesite" => "Lax"];
            if (isset($_POST["remember"])) {
                setcookie("remember_login", $email, $cookieOptions);
                setcookie("remember_type", $userType, $cookieOptions);
            } else {
                setcookie("remember_login", "", ["expires" => time() - 3600, "path" => "/"]);
                setcookie("remember_type", "", ["expires" => time() - 3600, "path" => "/"]);
            }

            header("Location: ../../View/Pages/" . $tables[$userType][2]);
            exit();
        } else {
            $passwordError = "Invalid username/email or password.";
        }
    }
}
?>
