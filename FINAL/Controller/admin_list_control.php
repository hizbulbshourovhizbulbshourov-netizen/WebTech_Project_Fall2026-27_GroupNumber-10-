<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("admin");

$mydb = new mydb();
$connobj = $mydb->openConn();

// ---------- DELETE ----------
$selfDeleted = false;
if (isset($_POST["delete"])) {
    $id = $_POST["id"] ?? "";

    if (ctype_digit($id)) {
        if ($mydb->countAll($connobj, "admin") <= 1) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/admin_list.php?msg=lastadmin");
            exit();
        }
        $record = $mydb->getById($connobj, "admin", $id);
        if ($record) {
            $mydb->deleteById($connobj, "admin", $id);
            if ($id == $_SESSION["user_id"]) {
                $selfDeleted = true;
            }
            if (!empty($record["filename"])) {
                $storedPath = str_replace(["/", "\\"], DIRECTORY_SEPARATOR, $record["filename"]);
                $storedPath = preg_replace('#^(\.\.[/\\\\])+#', '', $storedPath);
                $absolutePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . ltrim($storedPath, "/\\\\");
                if (is_file($absolutePath)) {
                    unlink($absolutePath);
                }
            }
        }
    }
    $mydb->closeConn($connobj);
    if ($selfDeleted) {
        // nijer account delete korle logout hoye jabe
        session_destroy();
        header("Location: ../../View/Pages/home.php");
        exit();
    }
    header("Location: ../../View/Pages/admin_list.php?msg=deleted");
    exit();
}

// ---------- READ (list + search + count) ----------
$q = trim($_GET["q"] ?? "");

if ($q === "") {
    $rows = $mydb->getAll($connobj, "admin");
} else {
    $rows = $mydb->searchUsers($connobj, "admin", ["fullname", "username", "email"], $q);
}

$total = $mydb->countAll($connobj, "admin");
$mydb->closeConn($connobj);
$message = flashMessage();
?>
