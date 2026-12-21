<?php require_once __DIR__ . "/../../Controller/login_control.php"; require_once __DIR__ . "/../../Controller/helpers.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - FoodExpress</title>

  <link rel="stylesheet" href="../Design/style.css">

</head>
<body>

  <header>
    <h1>FoodExpress</h1>
  </header>

  <hr>

  <h2>Login to Your Account</h2>

  <form id="loginForm" action="" method="post" novalidate onsubmit="return validateForm()">

    <p>
      <label for="email">Username / Email:</label><br>
      <input type="text" id="email" name="email" placeholder="Enter your username or email" value="<?php echo h($formLogin); ?>">
      <span class="error"><?php echo $emailError; ?></span>
    </p>

    <p>
      <label for="password">Password:</label><br>
      <input type="password" id="password" name="password" placeholder="Enter your password">
      <span class="error"><?php echo $passwordError; ?></span>
    </p>

    <p>
      <b>Select User Type:</b>
      <span class="error"><?php echo $userTypeError; ?></span><br>
      <input type="radio" id="admin" name="user_type" value="admin"<?php if ($formType == "admin") echo " checked"; ?>>
      <label for="admin">Admin</label><br>

      <input type="radio" id="customer" name="user_type" value="customer"<?php if ($formType == "customer") echo " checked"; ?>>
      <label for="customer">Customer</label><br>

      <input type="radio" id="seller" name="user_type" value="seller"<?php if ($formType == "seller") echo " checked"; ?>>
      <label for="seller">Restaurant Owner</label><br>

      <input type="radio" id="manager" name="user_type" value="manager"<?php if ($formType == "manager") echo " checked"; ?>>
      <label for="manager">Delivery Man</label>
    </p>

    <p>
      <input type="checkbox" id="remember" name="remember"<?php if ($rememberChecked) echo " checked"; ?>>
      <label for="remember">Remember me</label>
    </p>

    <div id="loginMessage"></div>

    <p>
      <button type="submit" name="login">Login</button>
      
      <button type="button" onclick="clearForm('loginForm')">Clear</button>
    </p>

  </form>

  <hr>

  <h3>New here? Register as:</h3>
  <ul>
    <li><a href="customer_register.php">Customer</a></li>
    <li><a href="ResOwner_register.php">Restaurant Owner</a></li>
    <li><a href="delman_register.php">Delivery Man</a></li>
    <li><a href="admin_register.php">Admin</a></li>
  </ul>

  <p><a href="home.php"> Back to Home</a></p>

  <script src="../JS/form_utils.js"></script>
  <script src="../JS/login_validation.js"></script>
  

</body>
</html>