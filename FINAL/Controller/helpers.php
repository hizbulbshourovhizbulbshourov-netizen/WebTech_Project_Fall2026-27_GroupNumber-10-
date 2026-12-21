<?php
// html e dekhanor age special character safe kore (XSS theke bachar jonno)
function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// ?msg=... theke success message
function flashMessage()
{
    $messages = [
        "deleted"     => "Record deleted successfully.",
        "updated"     => "Record updated successfully.",
        "passchanged" => "Password changed successfully.",
        "lastadmin"   => "The last admin account cannot be deleted."
    ];
    $key = $_GET["msg"] ?? "";
    return $messages[$key] ?? "";
}

// login chara ba onno role e dhukle login page e pathay (json=true hole 401 json dey)
function requireRole($role, $json = false)
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== $role) {
        if ($json) {
            http_response_code(401);
            header("Content-Type: application/json");
            echo json_encode(["error" => "Please login first."]);
        } else {
            header("Location: ../../View/Pages/login.php");
        }
        exit();
    }
}

// ---- form e ager lekha ferot dewar jonno (PHP validation e atkale jate sob muche na jay) ----
function old($name)
{
    return h($_POST[$name] ?? "");
}

function oldOr($name, $default)
{
    return h($_POST[$name] ?? $default);
}

function oldSelected($name, $value)
{
    return (($_POST[$name] ?? "") === $value) ? " selected" : "";
}

function oldChecked($name, $value)
{
    return (($_POST[$name] ?? "") === $value) ? " checked" : "";
}

function oldInArray($name, $value)
{
    $list = $_POST[$name] ?? array();
    return (is_array($list) && in_array($value, $list, true)) ? " checked" : "";
}
?>
