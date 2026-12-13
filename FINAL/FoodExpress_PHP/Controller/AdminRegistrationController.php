<?php
require_once __DIR__ ."/../Model/db.php";

function validateFullName(string $FullName): string
{
    if($FullName == "")
        {
            return "Full name cannot be empty.";
        }
    if(!preg_match("/^[A-Za-z]+(?:[ .'-][A-Za-z]+)*$/", $FullName))
        {
            return "Name should contain only letters.";
        }
    return "";
}

function validateUserName(string $UserName): string
{
    if($UserName == "")
        {
            return "Username cannot be empty.";
        }
    if(!preg_match("/^[A-Za-z0-9_]{3,20}$/", $UserName))
        {
            return "Username must contain 3-20 characters (letters, numbers or underscore).";
        }
    return "";
}

function validateEmail(string $Email): string
{
    if($Email == "")
        {
            return "Official email cannot be empty.";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a valid email address.";
        }
    return "";
}

function validatePhone(string $Phone): string
{
    if($Phone == "")
        {
            return "Phone number cannot be empty.";
        }
    if(!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
        {
            return "Enter a valid 11-digit Bangladeshi mobile number.";
        }
    return "";
}

function validateDepartment(string $Department): string
{
    if($Department == "")
        {
            return "Please select a department.";
        }
    if(!in_array($Department, ["operations", "finance", "support", "it"]))
        {
            return "Please select a department.";
        }
    return "";
}

function validateJoinDate(string $JoinDate): string
{
    if($JoinDate == "")
        {
            return "Please select your joining date.";
        }
    if(!preg_match("/^\d{4}-\d{2}-\d{2}$/", $JoinDate))
        {
            return "Please select a valid joining date.";
        }
    $Parts = explode("-", $JoinDate);
    if(!checkdate((int)$Parts[1], (int)$Parts[2], (int)$Parts[0]))
        {
            return "Please select a valid joining date.";
        }
    if($JoinDate > date("Y-m-d"))
        {
            return "Joining date cannot be in the future.";
        }
    return "";
}

function validateAccess(string $Access): string
{
    if($Access == "")
        {
            return "Please select an access level.";
        }
    if(!in_array($Access, ["super", "moderator"]))
        {
            return "Please select an access level.";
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
    if(!preg_match("/[0-9]/", $Password))
        {
            return "Password must contain at least one number.";
        }
    return "";
}

function validateCPassword(string $Password, string $CPassword): string
{
    if($CPassword == "")
        {
            return "Please confirm your password.";
        }
    if($Password !== $CPassword)
        {
            return "Passwords do not match.";
        }
    return "";
}

function validateTerms(bool $Terms): string
{
    if(!$Terms)
        {
            return "Please confirm that you are an authorized person.";
        }
    return "";
}

$FullName = $UserName = $Email = $Phone = $Department = $JoinDate = $Access = "";
$Password = $CPassword = "";
$Terms = false;

$FullNameError = $UserNameError = $EmailError = $PhoneError = $DepartmentError = $JoinDateError = "";
$AccessError = $PasswordError = $CPasswordError = $TermsError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $FullName = trim($_POST["fullname"] ?? "");
        $UserName = trim($_POST["username"] ?? "");
        $Email = trim($_POST["email"] ?? "");
        $Phone = trim($_POST["phone"] ?? "");
        $Department = $_POST["department"] ?? "";
        $JoinDate = $_POST["joindate"] ?? "";
        $Access = $_POST["access"] ?? "";
        $Password = $_POST["password"] ?? "";
        $CPassword = $_POST["cpassword"] ?? "";
        $Terms = isset($_POST["terms"]);

        $FullNameError = validateFullName($FullName);
        $UserNameError = validateUserName($UserName);
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $DepartmentError = validateDepartment($Department);
        $JoinDateError = validateJoinDate($JoinDate);
        $AccessError = validateAccess($Access);
        $PasswordError = validatePassword($Password);
        $CPasswordError = validateCPassword($Password, $CPassword);
        $TermsError = validateTerms($Terms);

        if($FullNameError == "" && $UserNameError == "" && $EmailError == "" && $PhoneError == "" && $DepartmentError == "" && $JoinDateError == "" && $AccessError == "" && $PasswordError == "" && $CPasswordError == "" && $TermsError == "")
            {
                $db = new Database();
                if($db->adminExist($UserName, $Email))
                    {
                        $Message = "Username or Email already exists.";
                    }
                else
                    {
                        if($db->createAdmin($FullName, $UserName, $Email, $Phone, $Department, $JoinDate, $Access, $Password))
                            {
                                header("Location: Login.php");
                                exit();
                            }
                        else
                            {
                                $Message = "Failed for Registration";
                            }
                    }
            }
    }
