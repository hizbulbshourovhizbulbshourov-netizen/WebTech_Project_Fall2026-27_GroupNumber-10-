<?php require_once __DIR__ . "/../../Controller/ResOwner_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurant Owner Registration - FoodExpress</title>

  <link rel="stylesheet" href="../Design/style.css">

</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Restaurant Owner Registration</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="login.php">Login</a>

  </nav>

  <hr>

  <form id="ownerForm" action="" method="post" enctype="multipart/form-data" novalidate onsubmit="return validateForm()">

    <fieldset>
      <legend>Owner Information</legend>

      <p>
        <label for="ownername">Owner Name:</label><br>
        <input type="text" id="ownername" name="ownername" value="<?php echo old("ownername"); ?>">
        <span class="error"><?php echo $nameError; ?></span>
      </p>

      <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo old("email"); ?>">
        <span class="error"><?php echo $emailError; ?></span>
      </p>

      <p>
        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?php echo old("phone"); ?>">
        <span class="error"><?php echo $phoneError; ?></span>
      </p>

      <p>
        <label for="nid">Owner NID Number:</label><br>
        <input type="text" id="nid" name="nid" value="<?php echo old("nid"); ?>">
        <span class="error"><?php echo $nidError; ?></span>
      </p>
    </fieldset>

    <br>

    <fieldset>
      <legend>Restaurant Information</legend>

      <p>
        <label for="restname">Restaurant Name:</label><br>
        <input type="text" id="restname" name="restname" value="<?php echo old("restname"); ?>">
        <span class="error"><?php echo $restnameError; ?></span>
      </p>

      <p>
        <label for="cuisine">Cuisine Type:</label><br>
        <select id="cuisine" name="cuisine" required>
          <option value=""<?php echo oldSelected("cuisine", ""); ?>>-- Select Cuisine --</option>
          <option value="bangla"<?php echo oldSelected("cuisine", "bangla"); ?>>Bangla</option>
          <option value="fastfood"<?php echo oldSelected("cuisine", "fastfood"); ?>>Fast Food</option>
          <option value="chinese"<?php echo oldSelected("cuisine", "chinese"); ?>>Chinese</option>
          <option value="italian"<?php echo oldSelected("cuisine", "italian"); ?>>Italian</option>
          <option value="indian"<?php echo oldSelected("cuisine", "indian"); ?>>Indian</option>
          <option value="dessert"<?php echo oldSelected("cuisine", "dessert"); ?>>Dessert &amp; Bakery</option>
        </select>
        <span class="error"><?php echo $cuisineError; ?></span>
      </p>

      <p>
        <b>Services Offered:</b>
        <span class="error"><?php echo $servicesError; ?></span><br>
        <input type="checkbox" id="s1" name="services[]" value="delivery"<?php echo oldInArray("services", "delivery"); ?>>
        <label for="s1">Home Delivery</label><br>
        <input type="checkbox" id="s2" name="services[]" value="pickup"<?php echo oldInArray("services", "pickup"); ?>>
        <label for="s2">Pickup</label><br>
        <input type="checkbox" id="s3" name="services[]" value="dinein"<?php echo oldInArray("services", "dinein"); ?>>
        <label for="s3">Dine-in</label>
      </p>

      <p>
        <label for="area">Area:</label><br>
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
        <label for="opentime">Opening Time:</label><br>
        <input type="time" id="opentime" name="opentime" value="<?php echo old("opentime"); ?>">
        <span class="error"><?php echo $opentimeError; ?></span>
      </p>

      <p>
        <label for="closetime">Closing Time:</label><br>
        <input type="time" id="closetime" name="closetime" value="<?php echo old("closetime"); ?>">
        <span class="error"><?php echo $closetimeError; ?></span>
      </p>

      <p>
        <label for="mindelivery">Minimum Order Amount (BDT):</label><br>
        <input type="number" id="mindelivery" name="mindelivery" min="0" value="<?php echo oldOr("mindelivery", "0"); ?>">
        <span class="error"><?php echo $mindeliveryError; ?></span>
      </p>

      <p>
        <label for="logo">Restaurant Logo:</label><br>
        <input type="file" id="logo" name="logo" accept="image/*">
        <span class="error"><?php echo $fileError; ?></span>
      </p>
    </fieldset>

    <br>

    <fieldset>
      <legend>Payment Information</legend>

      
            <p>
        <label for="paymethod">Payout Method:</label><br>
        <select id="paymethod" name="paymethod">
          <option value=""<?php echo oldSelected("paymethod", ""); ?>>-- Select Method --</option>
          <option value="bkash"<?php echo oldSelected("paymethod", "bkash"); ?>>bKash</option>
          <option value="nagad"<?php echo oldSelected("paymethod", "nagad"); ?>>Nagad</option>
          <option value="cash"<?php echo oldSelected("paymethod", "cash"); ?>>Cash</option>
        </select>
        <span class="error"><?php echo $paymethodError; ?></span>
      </p>

    </fieldset>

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

    <br>

      <div id="ownerMessage"></div>
  

    <p>
      <button type="submit" name="submit">Register</button>
      <button type="button" onclick="clearForm('ownerForm')">Reset</button>
    </p>

</form>

<script src="../JS/form_utils.js"></script>
  <script src="../JS/owner_validation.js"></script>

</body>
</html>
