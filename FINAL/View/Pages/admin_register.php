<?php require_once __DIR__ . "/../../Controller/admin_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Registration</title>

  <link rel="stylesheet" href="../Design/style.css">


</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Admin Registration</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="login.php">Login</a>
  </nav>

  <hr>

  <form id="adminForm" action="" method="post" enctype="multipart/form-data" novalidate onsubmit="return validateForm()">

    <fieldset>
      <legend>Admin Information</legend>

      <p>
        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" value="<?php echo old("fullname"); ?>">
        <span class="error"><?php echo $nameError; ?></span>
      </p>

      <p>
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="<?php echo old("username"); ?>">
        <span class="error"><?php echo $usernameError; ?></span>
      </p>

      <p>
        <label for="email">Official Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo old("email"); ?>">
        <span class="error"><?php echo $emailError; ?></span>
      </p>

      <p>
        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?php echo old("phone"); ?>">
        <span class="error"><?php echo $phoneError; ?></span>
      </p>

      <p>
        <label for="empid">Employee ID:</label><br>
        <input type="text" id="empid" name="empid" value="<?php echo old("empid"); ?>">
        <span class="error"><?php echo $empidError; ?></span>
      </p>

      <p>
        <label for="department">Department:</label><br>
        <select id="department" name="department" required>
          <option value=""<?php echo oldSelected("department", ""); ?>>-- Select Department --</option>
          <option value="operations"<?php echo oldSelected("department", "operations"); ?>>Operations</option>
          <option value="finance"<?php echo oldSelected("department", "finance"); ?>>Finance</option>
          <option value="support"<?php echo oldSelected("department", "support"); ?>>Customer Support</option>
          <option value="it"<?php echo oldSelected("department", "it"); ?>>IT &amp; System</option>
        </select>
        <span class="error"><?php echo $deptError; ?></span>
      </p>

      <p>
        <label for="joindate">Joining Date:</label><br>
        <input type="date" id="joindate" name="joindate" value="<?php echo old("joindate"); ?>">
        <span class="error"><?php echo $joindateError; ?></span>
      </p>

      <p>
        <b>Access Level:</b>
        <span class="error"><?php echo $accessError; ?></span><br>
        <input type="radio" id="super" name="access" value="super" required<?php echo oldChecked("access", "super"); ?>>
        <label for="super">Super Admin</label><br>
        <input type="radio" id="moderator" name="access" value="moderator"<?php echo oldChecked("access", "moderator"); ?>>
        <label for="moderator">Moderator</label>
      </p>

      <p>
        <b>Permissions:</b>
        <span class="error"><?php echo $permissionError; ?></span><br>
        <input type="checkbox" id="p1" name="permissions[]" value="manage_users"<?php echo oldInArray("permissions", "manage_users"); ?>>
        <label for="p1">Manage Users</label><br>
        <input type="checkbox" id="p2" name="permissions[]" value="manage_restaurants"<?php echo oldInArray("permissions", "manage_restaurants"); ?>>
        <label for="p2">Manage Restaurants</label><br>
        <input type="checkbox" id="p3" name="permissions[]" value="manage_orders"<?php echo oldInArray("permissions", "manage_orders"); ?>>
        <label for="p3">Manage Orders</label><br>
        <input type="checkbox" id="p4" name="permissions[]" value="view_reports"<?php echo oldInArray("permissions", "view_reports"); ?>>
        <label for="p4">View Reports</label>
      </p>

      <p>
        <label for="photo">Profile Photo:</label><br>
        <input type="file" id="photo" name="photo" accept="image/*">
        <span class="error"><?php echo $fileError; ?></span>
      </p>
    </fieldset>

    <br>

    <fieldset>
      <legend>Account Security</legend>


      <p>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password">
        <span class="error"><?php echo $passwordError; ?></span>
      </p>

      <p>
        <label for="cpassword">Confirm Password:</label><br>
        <input type="password" id="cpassword" name="cpassword">
        <span class="error"><?php echo $cpasswordError; ?></span>
      </p>
    </fieldset>

    <p>
      <input type="checkbox" id="terms" name="terms"<?php if (isset($_POST["terms"])) echo " checked"; ?>>
      <label for="terms">I confirm that I am an authorized person</label>
      <span class="error"><?php echo $termsError; ?></span>
    </p>


    <div id="adminMessage"></div>

    <p>
      <button type="submit" name="submit">Register</button>
      <button type="button" onclick="clearForm('adminForm')">Reset</button>
    </p>

  </form>

  <p>Already have an account? <a href="login.php">Login here</a></p>

  <script src="../JS/form_utils.js"></script>
  <script src="../JS/admin_validation.js"></script>

</body>
</html>