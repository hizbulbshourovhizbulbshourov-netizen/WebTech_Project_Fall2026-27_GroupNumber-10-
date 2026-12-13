<?php
require_once __DIR__ . "/../../Controller/AdminRegistrationController.php";
?>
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
    <a href="Home.php">Home</a> |
    <a href="Login.php">Login</a>
  </nav>

  <hr>

  <form id="adminForm" method="post" action="" novalidate>

    <fieldset>
      <legend>Admin Information</legend>

      <p>
        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($FullName); ?>">
        <span class="error"><?php echo $FullNameError; ?></span>
      </p>

      <p>
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>">
        <span class="error"><?php echo $UserNameError; ?></span>
      </p>

      <p>
        <label for="email">Official Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($Email); ?>">
        <span class="error"><?php echo $EmailError; ?></span>
      </p>

      <p>
        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
        <span class="error"><?php echo $PhoneError; ?></span>
      </p>

      <p>
        <label for="department">Department:</label><br>
        <select id="department" name="department">
          <option value="">-- Select Department --</option>
          <option value="operations" <?php if($Department == "operations") echo "selected"; ?>>Operations</option>
          <option value="finance" <?php if($Department == "finance") echo "selected"; ?>>Finance</option>
          <option value="support" <?php if($Department == "support") echo "selected"; ?>>Customer Support</option>
          <option value="it" <?php if($Department == "it") echo "selected"; ?>>IT &amp; System</option>
        </select>
        <span class="error"><?php echo $DepartmentError; ?></span>
      </p>

      <p>
        <label for="joindate">Joining Date:</label><br>
        <input type="date" id="joindate" name="joindate" value="<?php echo htmlspecialchars($JoinDate); ?>">
        <span class="error"><?php echo $JoinDateError; ?></span>
      </p>

      <p>
        <b>Access Level:</b><br>
        <input type="radio" id="super" name="access" value="super" <?php if($Access == "super") echo "checked"; ?>>
        <label for="super">Super Admin</label><br>
        <input type="radio" id="moderator" name="access" value="moderator" <?php if($Access == "moderator") echo "checked"; ?>>
        <label for="moderator">Moderator</label>
        <span class="error"><?php echo $AccessError; ?></span>
      </p>
    </fieldset>

    <br>

    <fieldset>
      <legend>Account Security</legend>

      <p>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password">
        <span class="error"><?php echo $PasswordError; ?></span>
      </p>

      <p>
        <label for="cpassword">Confirm Password:</label><br>
        <input type="password" id="cpassword" name="cpassword">
        <span class="error"><?php echo $CPasswordError; ?></span>
      </p>
    </fieldset>

    <p>
      <input type="checkbox" id="terms" name="terms" <?php if($Terms) echo "checked"; ?>>
      <label for="terms">I confirm that I am an authorized person</label>
      <span class="error"><?php echo $TermsError; ?></span>
    </p>

    <div id="adminMessage"><?php echo $Message; ?></div>

    <p>
      <button type="submit">Register</button>
      <button type="reset">Reset</button>
    </p>

  </form>

  <p>Already have an account? <a href="Login.php">Login here</a></p>

</body>
</html>
