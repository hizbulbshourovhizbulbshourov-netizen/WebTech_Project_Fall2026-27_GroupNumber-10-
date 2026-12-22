<?php require_once __DIR__ . "/../../Controller/delman_edit_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Delivery Man - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Edit Delivery Man</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="delman_list.php">Delivery Man List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <form action="" method="post" novalidate>

    <fieldset>
      <legend>Edit Delivery Man</legend>

      <p>
        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" value="<?php echo h($row["fullname"]); ?>">
        <span class="error"><?php echo $errors["fullname"] ?? ""; ?></span>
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
        <label for="dob">Date of Birth:</label><br>
        <input type="date" id="dob" name="dob" value="<?php echo h($row["dob"]); ?>">
        <span class="error"><?php echo $errors["dob"] ?? ""; ?></span>
      </p>
      <p>
        <b>Gender:</b>
        <span class="error"><?php echo $errors["gender"] ?? ""; ?></span><br>
        <input type="radio" id="gender_male" name="gender" value="male"<?php if ($row["gender"] == "male") echo " checked"; ?>>
        <label for="gender_male">Male</label><br>
        <input type="radio" id="gender_female" name="gender" value="female"<?php if ($row["gender"] == "female") echo " checked"; ?>>
        <label for="gender_female">Female</label><br>
        <input type="radio" id="gender_other" name="gender" value="other"<?php if ($row["gender"] == "other") echo " checked"; ?>>
        <label for="gender_other">Other</label><br>
      </p>
      <p>
        <label for="nid">NID Number:</label><br>
        <input type="text" id="nid" name="nid" value="<?php echo h($row["nid"]); ?>">
        <span class="error"><?php echo $errors["nid"] ?? ""; ?></span>
      </p>
      <p>
        <label for="vehicle">Vehicle Type:</label><br>
        <select id="vehicle" name="vehicle">
          <option value="">-- Select --</option>
          <option value="bicycle"<?php if ($row["vehicle"] == "bicycle") echo " selected"; ?>>Bicycle</option>
          <option value="motorbike"<?php if ($row["vehicle"] == "motorbike") echo " selected"; ?>>Motorbike</option>
          <option value="scooter"<?php if ($row["vehicle"] == "scooter") echo " selected"; ?>>Scooter</option>
        </select>
        <span class="error"><?php echo $errors["vehicle"] ?? ""; ?></span>
      </p>
      <p>
        <label for="plate">Vehicle Plate Number:</label><br>
        <input type="text" id="plate" name="plate" value="<?php echo h($row["plate"]); ?>">
        <span class="error"><?php echo $errors["plate"] ?? ""; ?></span>
      </p>
      <p>
        <label for="license">Driving License Number:</label><br>
        <input type="text" id="license" name="license" value="<?php echo h($row["license"]); ?>">
        <span class="error"><?php echo $errors["license"] ?? ""; ?></span>
      </p>
      <p>
        <label for="area">Working Area:</label><br>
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
        <b>Availability Shift:</b>
        <span class="error"><?php echo $errors["shift"] ?? ""; ?></span><br>
        <input type="radio" id="shift_morning" name="shift" value="morning"<?php if ($row["shift"] == "morning") echo " checked"; ?>>
        <label for="shift_morning">Morning (8AM - 2PM)</label><br>
        <input type="radio" id="shift_evening" name="shift" value="evening"<?php if ($row["shift"] == "evening") echo " checked"; ?>>
        <label for="shift_evening">Evening (2PM - 10PM)</label><br>
        <input type="radio" id="shift_fulltime" name="shift" value="fulltime"<?php if ($row["shift"] == "fulltime") echo " checked"; ?>>
        <label for="shift_fulltime">Full Time</label><br>
      </p>
      <p>
        <label for="experience">Delivery Experience (years):</label><br>
        <input type="number" id="experience" name="experience" value="<?php echo h($row["experience"]); ?>" min="0">
        <span class="error"><?php echo $errors["experience"] ?? ""; ?></span>
      </p>
      <p>
        <label for="emergency_contact">Emergency Contact Number:</label><br>
        <input type="tel" id="emergency_contact" name="emergency_contact" value="<?php echo h($row["emergency_contact"]); ?>">
        <span class="error"><?php echo $errors["emergency_contact"] ?? ""; ?></span>
      </p>
    </fieldset>

    <p>
      <button type="submit" name="update">Update</button>
      <a href="delman_list.php">Cancel</a>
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
