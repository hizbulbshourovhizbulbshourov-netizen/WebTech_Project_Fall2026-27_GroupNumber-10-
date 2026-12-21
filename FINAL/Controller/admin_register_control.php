<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
$nameError = $usernameError = $emailError = $phoneError = $empidError = "";
$deptError = $joindateError = $accessError = $permissionError = "";
$fileError = $passwordError = $cpasswordError = $termsError = "";
$hasError = "";

if (isset($_POST["submit"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $empid = trim($_POST["empid"] ?? "");
    $department = $_POST["department"] ?? "";
    $joindate = $_POST["joindate"] ?? "";
    $access = $_POST["access"] ?? "";
    $permissions = $_POST["permissions"] ?? array();
    $password = $_POST["password"] ?? "";
    $cpassword = $_POST["cpassword"] ?? "";

    if (empty($fullname)) {
        $nameError = "Full name cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[A-Za-z]+([ .'-][A-Za-z]+)*$/", $fullname)) {
        $nameError = "Name should contain only letters.";
        $hasError = 1;
    }

    if (empty($username)) {
        $usernameError = "Username cannot be empty.";
        $hasError = 1;
    } elseif (strlen($username) < 3) {
        $usernameError = "Username must contain at least 3 characters.";
        $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Email cannot be empty.";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
        $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneError = "Enter a valid Bangladeshi phone number.";
        $hasError = 1;
    }

    if (empty($empid)) {
        $empidError = "Employee ID cannot be empty.";
        $hasError = 1;
    }

    if (empty($department)) {
        $deptError = "Please select a department.";
        $hasError = 1;
    } elseif (!in_array($department, ["operations", "finance", "support", "it"], true)) {
        $deptError = "Invalid department selection.";
        $hasError = 1;
    }

    if (empty($joindate)) {
        $joindateError = "Please select joining date.";
        $hasError = 1;
    }

    if (empty($access)) {
        $accessError = "Please select an access level.";
        $hasError = 1;
    } elseif (!in_array($access, ["super", "moderator"], true)) {
        $accessError = "Invalid access level.";
        $hasError = 1;
    }

    if (empty($permissions)) {
        $permissionError = "Please select at least one permission.";
        $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password cannot be empty.";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = 1;
    } elseif (!preg_match("/[0-9]/", $password)) {
        $passwordError = "Password must contain at least one number.";
        $hasError = 1;
    }

    if (empty($cpassword)) {
        $cpasswordError = "Please confirm your password.";
        $hasError = 1;
    } elseif ($password !== $cpassword) {
        $cpasswordError = "Passwords do not match.";
        $hasError = 1;
    }

    if (!isset($_POST["terms"])) {
        $termsError = "Please accept the authorization confirmation.";
        $hasError = 1;
    }

    if (empty($_FILES["photo"]["name"])) {
        $fileError = "Please upload a profile photo.";
        $hasError = 1;
    } else {
        $extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        if (!in_array($extension, ["jpg", "jpeg", "png", "gif"], true)) {
            $fileError = "Only jpg, jpeg, png or gif files are allowed.";
            $hasError = 1;
        }
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if ($mydb->valueExists($connobj, "admin", "username", $username)) {
            $usernameError = "This username is already taken.";
            $hasError = 1;
        }
        if ($mydb->valueExists($connobj, "admin", "email", $email)) {
            $emailError = "This email is already registered.";
            $hasError = 1;
        }

        if (empty($hasError)) {
            $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $safeFileName = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES["photo"]["name"]));
            $filename = "uploads/" . $safeFileName;
            $targetPath = $uploadDir . $safeFileName;

            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetPath)) {
                $saved = $mydb->insertAdmin($connobj, "admin", $fullname, $username, $email,
                    $phone, $empid, $department, $joindate, $access,
                    implode(",", $permissions), password_hash($password, PASSWORD_DEFAULT), $filename);

                if ($saved) {
                    $mydb->closeConn($connobj);
                    header("Location: ../../View/Pages/submit.php");
                    exit();
                } else {
                    echo $connobj->error;
                }
            } else {
                $fileError = "File upload failed.";
            }
        }
        $mydb->closeConn($connobj);
    }
}
?>
