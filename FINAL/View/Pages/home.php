<?php
session_start();
require_once __DIR__ . "/../../Controller/helpers.php";

$dashboards = [
    "admin" => "admin_list.php",
    "customer" => "customer_list.php",
    "owner" => "owner_list.php",
    "delman" => "delman_list.php"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodExpress - Online Food Delivery System</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <p><i>Delivering happiness to your doorstep</i></p>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="#categories">User Categories</a> |
    <a href="#about">About</a> |
    <a href="#contact">Contact</a> |
    <?php if (isset($_SESSION["role"])) { ?>
      <a href="<?php echo $dashboards[$_SESSION["role"]]; ?>">My Dashboard</a> |
      <a href="../../Controller/logout_control.php">Logout</a>
      <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
    <?php } else { ?>
      <a href="login.php">Login</a>
    <?php } ?>
  </nav>

  <hr>

  <section id="intro">
    <h2>Welcome to FoodExpress</h2>
    <p>
      FoodExpress is an online food delivery system where customers can order
      food from their favorite restaurants, restaurant owners can manage their
      menu and orders, delivery men can deliver orders quickly, and admins can
      manage the whole system.
    </p>

  </section>

  <hr>

  <section id="categories">
    <h2>User Categories</h2>
    <p>Choose your category to register or go to your dashboard (login required).</p>

    <table>
      <tr>
        <th>Category</th>
        <th>What they do</th>
        <th>Links</th>
      </tr>
      <tr>
        <td>Admin</td>
        <td>Manages the whole system</td>
        <td><a href="admin_register.php">Register</a> | <a href="admin_list.php">Dashboard</a></td>
      </tr>
      <tr>
        <td>Customer</td>
        <td>Orders food from restaurants</td>
        <td><a href="customer_register.php">Register</a> | <a href="customer_list.php">Dashboard</a></td>
      </tr>
      <tr>
        <td>Restaurant Owner</td>
        <td>Manages restaurant and orders</td>
        <td><a href="ResOwner_register.php">Register</a> | <a href="owner_list.php">Dashboard</a></td>
      </tr>
      <tr>
        <td>Delivery Man</td>
        <td>Delivers orders to customers</td>
        <td><a href="delman_register.php">Register</a> | <a href="delman_list.php">Dashboard</a></td>
      </tr>
    </table>
  </section>

  <hr>


  <section id="about">
    <h2>About Us</h2>
    <p>
      FoodExpress is a university Web technology course group project that demonstrates a
      multi-user web system with four user categories: Admin, Customer,
      Restaurant Owner and Delivery Man.
    </p>
  </section>

  <hr>


  <footer id="contact">
    <h2>Contact</h2>
    <p>Email: author.xinox@gmail.com</p>
    <p>Phone: +8801711384445</p>
    <p>Address: Dhaka, Bangladesh</p>
    <p>&copy; 2026 FoodExpress. All rights reserved.</p>
  </footer>

</body>
</html>