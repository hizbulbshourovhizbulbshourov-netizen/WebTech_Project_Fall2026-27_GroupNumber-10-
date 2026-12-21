<?php require_once __DIR__ . "/../../Controller/admin_edit_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Admin - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Edit Admin</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="admin_list.php">Admin List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <form action="" method="post" novalidate>

    <fieldset>
      <legend>Edit Admin</legend>

      <p>
        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" value="<?php echo h($row["fullname"]); ?>">
        <span class="error"><?php echo $errors["fullname"] ?? ""; ?></span>
      </p>
      <p>
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="<?php echo h($row["username"]); ?>">
        <span class="error"><?php echo $errors["username"] ?? ""; ?></span>
      </p>
      <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo h($row["email"]); ?>">
        <span class="error"><?php echo $errors["email"] ?? ""; ?></span>
      </p>
      <p>
        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" value="<?php echo h($row["phone"]); ?>">
        <span class="error"><?php echo $errors["phone"] ?? ""; ?></span>
      </p>
      <p>
        <label for="empid">Employee ID:</label><br>
        <input type="text" id="empid" name="empid" value="<?php echo h($row["empid"]); ?>">
        <span class="error"><?php echo $errors["empid"] ?? ""; ?></span>
      </p>
      <p>
        <label for="department">Department:</label><br>
        <select id="department" name="department">
          <option value="">-- Select --</option>
          <option value="operations"<?php if ($row["department"] == "operations") echo " selected"; ?>>Operations</option>
          <option value="finance"<?php if ($row["department"] == "finance") echo " selected"; ?>>Finance</option>
          <option value="support"<?php if ($row["department"] == "support") echo " selected"; ?>>Customer Support</option>
          <option value="it"<?php if ($row["department"] == "it") echo " selected"; ?>>IT &amp; System</option>
        </select>
        <span class="error"><?php echo $errors["department"] ?? ""; ?></span>
      </p>
      <p>
        <label for="joindate">Joining Date:</label><br>
        <input type="date" id="joindate" name="joindate" value="<?php echo h($row["joindate"]); ?>">
        <span class="error"><?php echo $errors["joindate"] ?? ""; ?></span>
      </p>
      <p>
        <b>Access Level:</b>
        <span class="error"><?php echo $errors["access_level"] ?? ""; ?></span><br>
        <input type="radio" id="access_level_super" name="access_level" value="super"<?php if ($row["access_level"] == "super") echo " checked"; ?>>
        <label for="access_level_super">Super Admin</label><br>
        <input type="radio" id="access_level_moderator" name="access_level" value="moderator"<?php if ($row["access_level"] == "moderator") echo " checked"; ?>>
        <label for="access_level_moderator">Moderator</label><br>
      </p>
      <p>
        <b>Permissions:</b>
        <span class="error"><?php echo $errors["permissions"] ?? ""; ?></span><br>
        <input type="checkbox" id="permissions_manage_users" name="permissions[]" value="manage_users"<?php if (in_array("manage_users", explode(",", $row["permissions"]))) echo " checked"; ?>>
        <label for="permissions_manage_users">Manage Users</label><br>
        <input type="checkbox" id="permissions_manage_restaurants" name="permissions[]" value="manage_restaurants"<?php if (in_array("manage_restaurants", explode(",", $row["permissions"]))) echo " checked"; ?>>
        <label for="permissions_manage_restaurants">Manage Restaurants</label><br>
        <input type="checkbox" id="permissions_manage_orders" name="permissions[]" value="manage_orders"<?php if (in_array("manage_orders", explode(",", $row["permissions"]))) echo " checked"; ?>>
        <label for="permissions_manage_orders">Manage Orders</label><br>
        <input type="checkbox" id="permissions_view_reports" name="permissions[]" value="view_reports"<?php if (in_array("view_reports", explode(",", $row["permissions"]))) echo " checked"; ?>>
        <label for="permissions_view_reports">View Reports</label><br>
      </p>
    </fieldset>

    <p>
      <button type="submit" name="update">Update</button>
      <a href="admin_list.php">Cancel</a>
    </p>

  </form>

  <form action="" method="post" novalidate>

    <fieldset>
      <legend>Change Password</legend>

      <p>
        <label for="newpassword">New Password:</label><br>
        <input type="password" id="newpassword" name="newpassword">
        <span class="error"><?php echo $passErrors["newpassword"] ?? ""; ?></span>
      </p>

      <p>
        <label for="cnewpassword">Confirm New Password:</label><br>
        <input type="password" id="cnewpassword" name="cnewpassword">
        <span class="error"><?php echo $passErrors["cnewpassword"] ?? ""; ?></span>
      </p>
    </fieldset>

    <p>
      <button type="submit" name="changepass">Change Password</button>
    </p>

  </form>

</body>
</html>
