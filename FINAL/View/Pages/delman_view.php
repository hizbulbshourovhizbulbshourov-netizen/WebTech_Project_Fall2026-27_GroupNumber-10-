<?php require_once __DIR__ . "/../../Controller/delman_view_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delivery Man Details - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Delivery Man Details</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="delman_list.php">Delivery Man List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <div class="details">
    <h2>Delivery Man Details</h2>
    <?php if ($message != "") { ?>
      <div class="success"><?php echo h($message); ?></div>
    <?php } ?>
    <?php if (!empty($row["photo"])) { ?>
      <p><img src="<?php echo h("../../" . ltrim($row["photo"], "/")); ?>" alt="uploaded image" width="140"></p>
    <?php } ?>
    <p><b>ID:</b> <?php echo h($row["id"]); ?></p>
    <p><b>Full Name:</b> <?php echo h($row["fullname"]); ?></p>
    <p><b>Email:</b> <?php echo h($row["email"]); ?></p>
    <p><b>Phone Number:</b> <?php echo h($row["phone"]); ?></p>
    <p><b>Date of Birth:</b> <?php echo h($row["dob"]); ?></p>
    <p><b>Gender:</b> <?php echo h($row["gender"]); ?></p>
    <p><b>NID Number:</b> <?php echo h($row["nid"]); ?></p>
    <p><b>Vehicle Type:</b> <?php echo h($row["vehicle"]); ?></p>
    <p><b>Vehicle Plate Number:</b> <?php echo h($row["plate"]); ?></p>
    <p><b>Driving License Number:</b> <?php echo h($row["license"]); ?></p>
    <p><b>Working Area:</b> <?php echo h($row["area"]); ?></p>
    <p><b>Availability Shift:</b> <?php echo h($row["shift"]); ?></p>
    <p><b>Delivery Experience (years):</b> <?php echo h($row["experience"]); ?></p>
    <p><b>Emergency Contact Number:</b> <?php echo h($row["emergency_contact"]); ?></p>
    <p><b>Registered at:</b> <?php echo h($row["created_at"]); ?></p>

    <p>
      <a href="delman_edit.php?id=<?php echo h($row["id"]); ?>">Edit</a> |
      <a href="delman_list.php">Back to list</a>
    </p>
  </div>

</body>
</html>
