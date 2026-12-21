<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("admin", true);

$q = trim($_GET["q"] ?? "");

$mydb = new mydb();
$connobj = $mydb->openConn();

if ($q === "") {
    $rows = $mydb->getAll($connobj, "admin");
} else {
    $rows = $mydb->searchUsers($connobj, "admin", ["fullname", "username", "email"], $q);
}
$mydb->closeConn($connobj);

// AJAX er jonno JSON response
header("Content-Type: application/json");
echo json_encode($rows);
?>
