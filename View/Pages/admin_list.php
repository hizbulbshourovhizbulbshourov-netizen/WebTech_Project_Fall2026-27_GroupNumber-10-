<?php require_once __DIR__ . "/../../Controller/admin_list_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin List - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Admin List</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="admin_list.php">Admin List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <div class="details">
    <h2>Admin List</h2>
    <p>Total admin records: <b><?php echo $total; ?></b></p>
    <?php if ($message != "") { ?>
      <div class="success"><?php echo h($message); ?></div>
    <?php } ?>
  </div>

  <form action="" method="get">
    <input type="text" name="q" id="searchkey" placeholder="Search by name or email" autocomplete="off" onkeyup="loadData('admin', ['id', 'fullname', 'username', 'email', 'department', 'access_level', 'joindate'])" value="<?php echo h($q); ?>">
    <button type="submit">Search</button>
    <a href="admin_list.php">Show all</a> |
    <a href="admin_register.php">Register new admin</a>
  </form>

  <table>
    <thead>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Username</th>
      <th>Email</th>
      <th>Department</th>
      <th>Access Level</th>
      <th>Joining Date</th>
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
        <td><?php echo h($r["username"]); ?></td>
        <td><?php echo h($r["email"]); ?></td>
        <td><?php echo h($r["department"]); ?></td>
        <td><?php echo h($r["access_level"]); ?></td>
        <td><?php echo h($r["joindate"]); ?></td>
        <td class="actions">
          <a href="admin_view.php?id=<?php echo h($r["id"]); ?>">View</a> |
          <a href="admin_edit.php?id=<?php echo h($r["id"]); ?>">Edit</a> |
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
