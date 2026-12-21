<?php require_once __DIR__ . "/../../Controller/admin_view_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Details - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Admin Details</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="admin_list.php">Admin List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <div class="details">
    <h2>Admin Details</h2>
    <?php if ($message != "") { ?>
      <div class="success"><?php echo h($message); ?></div>
    <?php } ?>
    <?php if (!empty($row["filename"])) { ?>
      <p><img src="<?php echo h("../../" . ltrim($row["filename"], "/")); ?>" alt="uploaded image" width="140"></p>
    <?php } ?>
    <p><b>ID:</b> <?php echo h($row["id"]); ?></p>
    <p><b>Full Name:</b> <?php echo h($row["fullname"]); ?></p>
    <p><b>Username:</b> <?php echo h($row["username"]); ?></p>
    <p><b>Email:</b> <?php echo h($row["email"]); ?></p>
    <p><b>Phone Number:</b> <?php echo h($row["phone"]); ?></p>
    <p><b>Employee ID:</b> <?php echo h($row["empid"]); ?></p>
    <p><b>Department:</b> <?php echo h($row["department"]); ?></p>
    <p><b>Joining Date:</b> <?php echo h($row["joindate"]); ?></p>
    <p><b>Access Level:</b> <?php echo h($row["access_level"]); ?></p>
    <p><b>Permissions:</b> <?php echo h($row["permissions"]); ?></p>
    <p><b>Registered at:</b> <?php echo h($row["created_at"]); ?></p>

    <p>
      <a href="admin_edit.php?id=<?php echo h($row["id"]); ?>">Edit</a> |
      <a href="admin_list.php">Back to list</a>
    </p>
  </div>

</body>
</html>
