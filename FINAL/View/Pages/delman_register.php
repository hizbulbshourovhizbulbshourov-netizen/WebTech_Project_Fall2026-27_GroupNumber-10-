<?php require_once __DIR__ . "/../../Controller/delman_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delivery Man Registration</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Delivery Man Registration</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="login.php">Login</a>
  </nav>

  <hr>

  <form id="delmanForm" action="" method="post" enctype="multipart/form-data" novalidate onsubmit="return validateForm()">

    <fieldset>
      <legend>Personal Information</legend>

      <p>
        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" required value="<?php echo old("fullname"); ?>">
        <span class="error"><?php echo $nameError; ?></span>
      </p>

      <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required value="<?php echo old("email"); ?>">
        <span class="error"><?php echo $emailError; ?></span>
      </p>

      <p>
        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" required value="<?php echo old("phone"); ?>">
        <span class="error"><?php echo $phoneError; ?></span>
      </p>

      <p>
        <label for="dob">Date of Birth:</label><br>
        <input type="date" id="dob" name="dob" required value="<?php echo old("dob"); ?>">
        <span class="error"><?php echo $dobError; ?></span>
      </p>

      <p>
        <b>Gender:</b>
        <span class="error"><?php echo $genderError; ?></span><br>
        <input type="radio" id="male" name="gender" value="male" required<?php echo oldChecked("gender", "male"); ?>>
        <label for="male">Male</label>
        <input type="radio" id="female" name="gender" value="female"<?php echo oldChecked("gender", "female"); ?>>
        <label for="female">Female</label>
        <input type="radio" id="other" name="gender" value="other"<?php echo oldChecked("gender", "other"); ?>>
        <label for="other">Other</label>
      </p>

      <p>
        <label for="nid">NID Number:</label><br>
        <input type="text" id="nid" name="nid" required value="<?php echo old("nid"); ?>">
        <span class="error"><?php echo $nidError; ?></span>
      </p>

      <p>
        <label for="photo">Profile Photo:</label><br>
        <input type="file" id="photo" name="photo" accept="image/*" required>
        <span class="error"><?php echo $fileError; ?></span>
      </p>
    </fieldset>

    <br>

    <fieldset>
      <legend>Vehicle &amp; Work Information</legend>

      <p>
        <label for="vehicle">Vehicle Type:</label><br>
        <select id="vehicle" name="vehicle" required>
          <option value=""<?php echo oldSelected("vehicle", ""); ?>>-- Select Vehicle --</option>
          <option value="bicycle"<?php echo oldSelected("vehicle", "bicycle"); ?>>Bicycle</option>
          <option value="motorbike"<?php echo oldSelected("vehicle", "motorbike"); ?>>Motorbike</option>
          <option value="scooter"<?php echo oldSelected("vehicle", "scooter"); ?>>Scooter</option>
        </select>
        <span class="error"><?php echo $vehicleError; ?></span>
      </p>

      <p>
        <label for="plate">Vehicle Plate Number:</label><br>
        <input type="text" id="plate" name="plate" value="<?php echo old("plate"); ?>">
        <span class="error"><?php echo $plateError; ?></span>
      </p>

      <p>
        <label for="license">Driving License Number:</label><br>
        <input type="text" id="license" name="license" value="<?php echo old("license"); ?>">
        <span class="error"><?php echo $licenseError; ?></span>
      </p>

      <p>
        <label for="area">Working Area:</label><br>
        <select id="area" name="area" required>
          <option value=""<?php echo oldSelected("area", ""); ?>>-- Select Area --</option>
          <option value="uttara"<?php echo oldSelected("area", "uttara"); ?>>Uttara</option>
          <option value="mirpur"<?php echo oldSelected("area", "mirpur"); ?>>Mirpur</option>
          <option value="dhanmondi"<?php echo oldSelected("area", "dhanmondi"); ?>>Dhanmondi</option>
          <option value="gulshan"<?php echo oldSelected("area", "gulshan"); ?>>Gulshan</option>
          <option value="banani"<?php echo oldSelected("area", "banani"); ?>>Banani</option>
          <option value="mohammadpur"<?php echo oldSelected("area", "mohammadpur"); ?>>Mohammadpur</option>
        </select>
        <span class="error"><?php echo $areaError; ?></span>
      </p>

      <p>
        <b>Availability Shift:</b>
        <span class="error"><?php echo $shiftError; ?></span><br>
        <input type="radio" id="morning" name="shift" value="morning" required<?php echo oldChecked("shift", "morning"); ?>>
        <label for="morning">Morning (8AM - 2PM)</label><br>
        <input type="radio" id="evening" name="shift" value="evening"<?php echo oldChecked("shift", "evening"); ?>>
        <label for="evening">Evening (2PM - 10PM)</label><br>
        <input type="radio" id="fulltime" name="shift" value="fulltime"<?php echo oldChecked("shift", "fulltime"); ?>>
        <label for="fulltime">Full Time</label>
      </p>

      <p>
        <label for="experience">Delivery Experience (years):</label><br>
        <input type="number" id="experience" name="experience" min="0" max="30" value="<?php echo oldOr("experience", "0"); ?>">
        <span class="error"><?php echo $experienceError; ?></span>
      </p>

      <p>
        <label for="emergency">Emergency Contact Number:</label><br>
        <input type="tel" id="emergency" name="emergency" required value="<?php echo old("emergency"); ?>">
        <span class="error"><?php echo $emergencyError; ?></span>
      </p>

    </fieldset>

    <br>

    <fieldset>
      <legend>Account Security</legend>

      <p>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" minlength="6" required>
        <span class="error"><?php echo $passwordError; ?></span>
      </p>

      <p>
        <label for="cpassword">Confirm Password:</label><br>
        <input type="password" id="cpassword" name="cpassword" minlength="6" required>
        <span class="error"><?php echo $cpasswordError; ?></span>
      </p>
    </fieldset>

    <p>
      <input type="checkbox" id="terms" name="terms" required<?php if (isset($_POST["terms"])) echo " checked"; ?>>
      <label for="terms">I agree to the terms and conditions</label>
      <span class="error"><?php echo $termsError; ?></span>
    </p>

    <div id="delmanMessage"></div>

    <p>
      <button type="submit" name="submit">Register</button>
      <button type="button" onclick="clearForm('delmanForm')">Reset</button>
    </p>

  </form>

  <p>Already have an account? <a href="login.php">Login here</a></p>

  <script src="../JS/form_utils.js"></script>
  <script src="../JS/delman_validation.js"></script>

</body>
</html>
