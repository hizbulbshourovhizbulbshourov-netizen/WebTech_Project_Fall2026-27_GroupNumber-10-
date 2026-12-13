<?php
require_once __DIR__ ."/../Model/db.php";
session_start();

if(!empty($_SESSION["loged_in"]))
    {
        header("Location: Dashboard.php");
        exit();
    }

function validateLogin(string $Login): string
{
    if($Login == "")
        {
            return "Username / Email cannot be empty.";
        }
    if(strpos($Login, "@") !== false && !filter_var($Login, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a valid email address.";
        }
    return "";
}

function validatePassword(string $Password): string
{
    if(trim($Password) == "")
        {
            return "Password cannot be empty.";
        }
    if(strlen($Password) < 6)
        {
            return "Password must contain at least 6 characters.";
        }
    return "";
}

function validateUserType(string $UserType): string
{
    if($UserType == "")
        {
            return "Please select a user type.";
        }
    if(!in_array($UserType, ["admin", "customer", "seller", "manager"]))
        {
            return "Please select a user type.";
        }
    return "";
}

$Login = "";
$Password = "";
$UserType = "";
$LoginError = "";
$PasswordError = "";
$UserTypeError = "";
$Message = "";

// Remember Me: GET e (page prothom khulle) cookie theke username ar tick bosabe
$Remember = isset($_COOKIE["remember_user"]);
if($Remember)
    {
        $Login = $_COOKIE["remember_user"];
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Login = trim($_POST["email"] ?? "");
        $Password = $_POST["password"] ?? "";
        $UserType = $_POST["user_type"] ?? "";
        $Remember = isset($_POST["remember"]);

        $LoginError = validateLogin($Login);
        $PasswordError = validatePassword($Password);
        $UserTypeError = validateUserType($UserType);

        if($LoginError == "" && $PasswordError == "" && $UserTypeError == "")
            {
                $user = null;

                if($UserType == "admin")
                    {
                        $db = new Database();
                        $user = $db->loginAdmin($Login, $Password);
                    }

                if($user)
                    {
                        session_regenerate_id(true);
                        $_SESSION["loged_in"] = true;
                        $_SESSION["username"] = $user["username"];
                        $_SESSION["fullname"] = $user["fullname"];
                        $_SESSION["user_type"] = $UserType;

                        // setcookie() obosshoi header("Location") er age
                        if($Remember)
                            {
                                setcookie("remember_user", $user["username"], time() + (86400 * 30), "/");
                            }
                        else
                            {
                                setcookie("remember_user", "", time() - 3600, "/");
                            }

                        header("Location: Dashboard.php");
                        exit();
                    }
                else
                    {
                        $Message = "Invalid Username or Password";
                    }
            }
    }
