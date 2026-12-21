<?php require_once __DIR__ . "/../../Controller/owner_view_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurant Owner Details - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Restaurant Owner Details</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="owner_list.php">Restaurant Owner List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <div class="details">
    <h2>Restaurant Owner Details</h2>
    <?php if ($message != "") { ?>
      <div class="success"><?php echo h($message); ?></div>
    <?php } ?>
    <?php if (!empty($row["logo"])) { ?>
      <p><img src="<?php echo h("../../" . ltrim($row["logo"], "/")); ?>" alt="uploaded image" width="140"></p>
    <?php } ?>
    <p><b>ID:</b> <?php echo h($row["id"]); ?></p>
    <p><b>Owner Name:</b> <?php echo h($row["ownername"]); ?></p>
    <p><b>Email:</b> <?php echo h($row["email"]); ?></p>
    <p><b>Phone Number:</b> <?php echo h($row["phone"]); ?></p>
    <p><b>NID Number:</b> <?php echo h($row["nid"]); ?></p>
    <p><b>Restaurant Name:</b> <?php echo h($row["restaurant_name"]); ?></p>
    <p><b>Cuisine Type:</b> <?php echo h($row["cuisine"]); ?></p>
    <p><b>Services Offered:</b> <?php echo h($row["services"]); ?></p>
    <p><b>Area:</b> <?php echo h($row["area"]); ?></p>
    <p><b>Opening Time:</b> <?php echo h($row["open_time"]); ?></p>
    <p><b>Closing Time:</b> <?php echo h($row["close_time"]); ?></p>
    <p><b>Minimum Order Amount (BDT):</b> <?php echo h($row["min_order"]); ?></p>
    <p><b>Payout Method:</b> <?php echo h($row["payout_method"]); ?></p>
    <p><b>Registered at:</b> <?php echo h($row["created_at"]); ?></p>

    <p>
      <a href="owner_edit.php?id=<?php echo h($row["id"]); ?>">Edit</a> |
      <a href="owner_list.php">Back to list</a>
    </p>
  </div>

</body>
</html>
