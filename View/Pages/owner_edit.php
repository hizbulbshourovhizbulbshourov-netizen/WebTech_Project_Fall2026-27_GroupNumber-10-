<?php require_once __DIR__ . "/../../Controller/owner_edit_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Restaurant Owner - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Edit Restaurant Owner</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="owner_list.php">Restaurant Owner List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <form action="" method="post" novalidate>

    <fieldset>
      <legend>Edit Restaurant Owner</legend>

      <p>
        <label for="ownername">Owner Name:</label><br>
        <input type="text" id="ownername" name="ownername" value="<?php echo h($row["ownername"]); ?>">
        <span class="error"><?php echo $errors["ownername"] ?? ""; ?></span>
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
        <label for="nid">NID Number:</label><br>
        <input type="text" id="nid" name="nid" value="<?php echo h($row["nid"]); ?>">
        <span class="error"><?php echo $errors["nid"] ?? ""; ?></span>
      </p>
      <p>
        <label for="restaurant_name">Restaurant Name:</label><br>
        <input type="text" id="restaurant_name" name="restaurant_name" value="<?php echo h($row["restaurant_name"]); ?>">
        <span class="error"><?php echo $errors["restaurant_name"] ?? ""; ?></span>
      </p>
      <p>
        <label for="cuisine">Cuisine Type:</label><br>
        <select id="cuisine" name="cuisine">
          <option value="">-- Select --</option>
          <option value="bangla"<?php if ($row["cuisine"] == "bangla") echo " selected"; ?>>Bangla</option>
          <option value="fastfood"<?php if ($row["cuisine"] == "fastfood") echo " selected"; ?>>Fast Food</option>
          <option value="chinese"<?php if ($row["cuisine"] == "chinese") echo " selected"; ?>>Chinese</option>
          <option value="italian"<?php if ($row["cuisine"] == "italian") echo " selected"; ?>>Italian</option>
          <option value="indian"<?php if ($row["cuisine"] == "indian") echo " selected"; ?>>Indian</option>
          <option value="dessert"<?php if ($row["cuisine"] == "dessert") echo " selected"; ?>>Dessert &amp; Bakery</option>
        </select>
        <span class="error"><?php echo $errors["cuisine"] ?? ""; ?></span>
      </p>
      <p>
        <b>Services Offered:</b>
        <span class="error"><?php echo $errors["services"] ?? ""; ?></span><br>
        <input type="checkbox" id="services_delivery" name="services[]" value="delivery"<?php if (in_array("delivery", explode(",", $row["services"]))) echo " checked"; ?>>
        <label for="services_delivery">Home Delivery</label><br>
        <input type="checkbox" id="services_pickup" name="services[]" value="pickup"<?php if (in_array("pickup", explode(",", $row["services"]))) echo " checked"; ?>>
        <label for="services_pickup">Pickup</label><br>
        <input type="checkbox" id="services_dinein" name="services[]" value="dinein"<?php if (in_array("dinein", explode(",", $row["services"]))) echo " checked"; ?>>
        <label for="services_dinein">Dine-in</label><br>
      </p>
      <p>
        <label for="area">Area:</label><br>
        <select id="area" name="area">
          <option value="">-- Select --</option>
          <option value="uttara"<?php if ($row["area"] == "uttara") echo " selected"; ?>>Uttara</option>
          <option value="mirpur"<?php if ($row["area"] == "mirpur") echo " selected"; ?>>Mirpur</option>
          <option value="dhanmondi"<?php if ($row["area"] == "dhanmondi") echo " selected"; ?>>Dhanmondi</option>
          <option value="gulshan"<?php if ($row["area"] == "gulshan") echo " selected"; ?>>Gulshan</option>
          <option value="banani"<?php if ($row["area"] == "banani") echo " selected"; ?>>Banani</option>
          <option value="mohammadpur"<?php if ($row["area"] == "mohammadpur") echo " selected"; ?>>Mohammadpur</option>
        </select>
        <span class="error"><?php echo $errors["area"] ?? ""; ?></span>
      </p>
      <p>
        <label for="open_time">Opening Time:</label><br>
        <input type="time" id="open_time" name="open_time" value="<?php echo h($row["open_time"]); ?>">
        <span class="error"><?php echo $errors["open_time"] ?? ""; ?></span>
      </p>
      <p>
        <label for="close_time">Closing Time:</label><br>
        <input type="time" id="close_time" name="close_time" value="<?php echo h($row["close_time"]); ?>">
        <span class="error"><?php echo $errors["close_time"] ?? ""; ?></span>
      </p>
      <p>
        <label for="min_order">Minimum Order Amount (BDT):</label><br>
        <input type="number" id="min_order" name="min_order" value="<?php echo h($row["min_order"]); ?>" min="0">
        <span class="error"><?php echo $errors["min_order"] ?? ""; ?></span>
      </p>
      <p>
        <label for="payout_method">Payout Method:</label><br>
        <select id="payout_method" name="payout_method">
          <option value="">-- Select --</option>
          <option value="bkash"<?php if ($row["payout_method"] == "bkash") echo " selected"; ?>>bKash</option>
          <option value="nagad"<?php if ($row["payout_method"] == "nagad") echo " selected"; ?>>Nagad</option>
          <option value="cash"<?php if ($row["payout_method"] == "cash") echo " selected"; ?>>Cash</option>
        </select>
        <span class="error"><?php echo $errors["payout_method"] ?? ""; ?></span>
      </p>
    </fieldset>

    <p>
      <button type="submit" name="update">Update</button>
      <a href="owner_list.php">Cancel</a>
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
