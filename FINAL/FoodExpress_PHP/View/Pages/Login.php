<?php
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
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

  <form id="loginForm" method="post" action="" novalidate>

    <p>
      <label for="email">Username / Email:</label><br>
      <input type="text" id="email" name="email" placeholder="Enter your username or email" value="<?php echo htmlspecialchars($Login); ?>">
      <span class="error"><?php echo $LoginError; ?></span>
    </p>

    <p>
      <label for="password">Password:</label><br>
      <input type="password" id="password" name="password" placeholder="Enter your password">
      <span class="error"><?php echo $PasswordError; ?></span>
    </p>

    <p>
      <b>Select User Type:</b><br>
      <input type="radio" id="admin" name="user_type" value="admin" <?php if($UserType == "admin") echo "checked"; ?>>
      <label for="admin">Admin</label><br>

      <input type="radio" id="customer" name="user_type" value="customer" <?php if($UserType == "customer") echo "checked"; ?>>
      <label for="customer">Customer</label><br>

      <input type="radio" id="seller" name="user_type" value="seller" <?php if($UserType == "seller") echo "checked"; ?>>
      <label for="seller">Restaurant Owner</label><br>

      <input type="radio" id="manager" name="user_type" value="manager" <?php if($UserType == "manager") echo "checked"; ?>>
      <label for="manager">Delivery Man</label>
      <span class="error"><?php echo $UserTypeError; ?></span>
    </p>

    <p>
      <input type="checkbox" id="remember" name="remember" value="1" <?php if($Remember) echo "checked"; ?>>
      <label for="remember">Remember Me</label>
    </p>

    <div id="loginMessage"><?php echo $Message; ?></div>

    <p>
      <button type="submit">Login</button>
      <button type="reset">Clear</button>
    </p>

  </form>

  <hr>

  <h3>New here? Register as:</h3>
  <ul>
    <li><a href="AdminRegistration.php">Admin</a></li>
  </ul>

  <p><a href="Home.php"> Back to Home</a></p>

</body>
</html>
