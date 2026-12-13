<?php
session_start();

if(empty($_SESSION["loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

$UserName = $_SESSION["username"] ?? "";
$FullName = $_SESSION["fullname"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Admin Dashboard</h2>
  </header>

  <hr>

  <section>
    <p>Welcome, <?php echo htmlspecialchars($FullName); ?> (<?php echo htmlspecialchars($UserName); ?>)!</p>
    <p><a href="Logout.php">Log Out</a></p>
  </section>

</body>
</html>
