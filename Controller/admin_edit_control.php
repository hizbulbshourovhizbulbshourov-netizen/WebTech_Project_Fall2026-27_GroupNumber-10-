<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("admin");

$errors = array();
$passErrors = array();

$id = $_GET["id"] ?? "";
if (!ctype_digit($id)) {
    header("Location: ../../View/Pages/admin_list.php");
    exit();
}

$mydb = new mydb();
$connobj = $mydb->openConn();
$row = $mydb->getById($connobj, "admin", $id);

if (!$row) {
    $mydb->closeConn($connobj);
    header("Location: ../../View/Pages/admin_list.php");
    exit();
}

// ---------- UPDATE profile ----------
if (isset($_POST["update"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $row["fullname"] = $fullname;

    $username = trim($_POST["username"] ?? "");
    $row["username"] = $username;

    $email = trim($_POST["email"] ?? "");
    $row["email"] = $email;

    $phone = trim($_POST["phone"] ?? "");
    $row["phone"] = $phone;

    $empid = trim($_POST["empid"] ?? "");
    $row["empid"] = $empid;

    $department = $_POST["department"] ?? "";
    $row["department"] = $department;

    $joindate = $_POST["joindate"] ?? "";
    $row["joindate"] = $joindate;

    $access_level = $_POST["access_level"] ?? "";
    $row["access_level"] = $access_level;

    $permissions = $_POST["permissions"] ?? array();
    if (!is_array($permissions)) {
        $permissions = array();
    }
    $row["permissions"] = implode(",", $permissions);

    if (empty($fullname)) {
        $errors["fullname"] = "Full name cannot be empty.";
    } elseif (!preg_match("/^[A-Za-z]+([ .'-][A-Za-z]+)*$/", $fullname)) {
        $errors["fullname"] = "Name should contain only letters.";
    }

    if (empty($username)) {
        $errors["username"] = "Username cannot be empty.";
    } elseif (strlen($username) < 3) {
        $errors["username"] = "Username must contain at least 3 characters.";
    }

    if (empty($email)) {
        $errors["email"] = "Email cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    if (empty($phone)) {
        $errors["phone"] = "Phone number cannot be empty.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors["phone"] = "Enter a valid Bangladeshi phone number.";
    }

    if (empty($empid)) {
        $errors["empid"] = "Employee ID cannot be empty.";
    }

    if (empty($department)) {
        $errors["department"] = "Please select a department.";
    } elseif (!in_array($department, ["operations", "finance", "support", "it"], true)) {
        $errors["department"] = "Invalid selection.";
    }

    if (empty($joindate)) {
        $errors["joindate"] = "Please select joining date.";
    } elseif (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $joindate) || !strtotime($joindate)) {
        $errors["joindate"] = "Invalid date.";
    }

    if (empty($access_level)) {
        $errors["access_level"] = "Please select an access level.";
    } elseif (!in_array($access_level, ["super", "moderator"], true)) {
        $errors["access_level"] = "Invalid selection.";
    }

    if (empty($permissions)) {
        $errors["permissions"] = "Please select at least one permission.";
    } else {
        foreach ($permissions as $item) {
            if (!in_array($item, ["manage_users", "manage_restaurants", "manage_orders", "view_reports"], true)) {
                $errors["permissions"] = "Invalid permission selected.";
                break;
            }
        }
    }


    // duplicate check (nijer record bade)
    if (!isset($errors["username"]) && $mydb->valueExistsExcept($connobj, "admin", "username", $username, $id)) {
        $errors["username"] = "This username is already taken.";
    }
    if (!isset($errors["email"]) && $mydb->valueExistsExcept($connobj, "admin", "email", $email, $id)) {
        $errors["email"] = "This email is already registered.";
    }

    if (count($errors) == 0) {
        $data = [
            "fullname" => $row["fullname"],
            "username" => $row["username"],
            "email" => $row["email"],
            "phone" => $row["phone"],
            "empid" => $row["empid"],
            "department" => $row["department"],
            "joindate" => $row["joindate"],
            "access_level" => $row["access_level"],
            "permissions" => $row["permissions"]
        ];

        if ($mydb->updateUser($connobj, "admin", $id, $data)) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/admin_view.php?id=" . $id . "&msg=updated");
            exit();
        } else {
            echo $connobj->error;
        }
    }
}

// ---------- UPDATE password ----------
if (isset($_POST["changepass"])) {
    $newpassword = $_POST["newpassword"] ?? "";
    $cnewpassword = $_POST["cnewpassword"] ?? "";

    if (empty($newpassword)) {
        $passErrors["newpassword"] = "Password cannot be empty.";
    } elseif (strlen($newpassword) < 6) {
        $passErrors["newpassword"] = "Password must contain at least 6 characters.";
    } elseif (!preg_match("/[0-9]/", $newpassword)) {
        $passErrors["newpassword"] = "Password must contain at least one number.";
    }

    if (empty($cnewpassword)) {
        $passErrors["cnewpassword"] = "Please confirm your password.";
    } elseif ($newpassword !== $cnewpassword) {
        $passErrors["cnewpassword"] = "Passwords do not match.";
    }

    if (count($passErrors) == 0) {
        if ($mydb->changePassword($connobj, "admin", $id, password_hash($newpassword, PASSWORD_DEFAULT))) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/admin_view.php?id=" . $id . "&msg=passchanged");
            exit();
        }
    }
}

$mydb->closeConn($connobj);
?>
