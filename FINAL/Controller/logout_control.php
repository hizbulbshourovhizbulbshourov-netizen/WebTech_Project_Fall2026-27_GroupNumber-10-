<?php
session_start();

$_SESSION = array();
session_destroy();

// "Remember me" cookie logout e muchbe na, tai ager username login page e ashbe
header("Location: ../View/Pages/home.php");
exit();
?>
