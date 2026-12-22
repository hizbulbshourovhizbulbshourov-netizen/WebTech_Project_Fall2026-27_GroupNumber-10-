<?php require_once __DIR__ . "/../../Controller/delman_list_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delivery Man List - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Delivery Man List</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="delman_list.php">Delivery Man List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <div class="details">
    <h2>Delivery Man List</h2>
    <p>Total delivery man records: <b><?php echo $total; ?></b></p>
    <?php if ($message != "") { ?>
      <div class="success"><?php echo h($message); ?></div>
    <?php } ?>
  </div>

  <form action="" method="get">
    <input type="text" name="q" id="searchkey" placeholder="Search by name or email" autocomplete="off" onkeyup="loadData('delman', ['id', 'fullname', 'email', 'phone', 'vehicle', 'area', 'shift'])" value="<?php echo h($q); ?>">
    <button type="submit">Search</button>
    <a href="delman_list.php">Show all</a> |
    <a href="delman_register.php">Register new delivery man</a>
  </form>

  <table>
    <thead>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Vehicle</th>
      <th>Area</th>
      <th>Shift</th>
      <th>Actions</th>
    </tr>
    </thead>
    <tbody id="resultBody">
    <?php if (count($rows) == 0) { ?>
    <tr><td colspan="8">No records found.</td></tr>
    <?php } ?>
    <?php foreach ($rows as $r) { ?>
    <tr>
        <td><?php echo h($r["id"]); ?></td>
        <td><?php echo h($r["fullname"]); ?></td>
        <td><?php echo h($r["email"]); ?></td>
        <td><?php echo h($r["phone"]); ?></td>
        <td><?php echo h($r["vehicle"]); ?></td>
        <td><?php echo h($r["area"]); ?></td>
        <td><?php echo h($r["shift"]); ?></td>
        <td class="actions">
          <a href="delman_view.php?id=<?php echo h($r["id"]); ?>">View</a> |
          <a href="delman_edit.php?id=<?php echo h($r["id"]); ?>">Edit</a> |
          <form action="" method="post" onsubmit="return confirm('Delete this record?')">
            <input type="hidden" name="id" value="<?php echo h($r["id"]); ?>">
            <button type="submit" name="delete">Delete</button>
          </form>
        </td>
    </tr>
    <?php } ?>
    </tbody>
  </table>

  <script src="../JS/ajax_search.js"></script>

</body>
</html>
