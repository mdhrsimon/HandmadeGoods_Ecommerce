<?php
session_start();


if (!isset($_SESSION['username']) || strtolower(trim($_SESSION['role'])) !== 'admin') {
    header("Location: ../php/index.php");
    exit();
}
include 'db.php'; // Your DB connection

// Query to get users and total products in their cart
$sql = "SELECT u.username, u.email, COALESCE(SUM(ci.quantity), 0) AS total_items
FROM app_users u
LEFT JOIN cart_items ci ON u.email = ci.user_email
GROUP BY u.id;
";

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard | Handmade Goods</title>
  <style>
    * {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      display: flex;
      min-height: 100vh;
      background-color: rgb(246, 225, 200);
      color: #333;
    }

    .sidebar {
      width: 250px;
      background-color: rgb(111, 69, 3);
      padding: 30px 15px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .sidebar h2 {
      color: white;
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      text-decoration: none;
      color: white;
      background-color: rgb(123, 77, 3);
      padding: 12px;
      text-align: center;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background-color: rgb(218, 145, 20);
    }

    .main-content {
      flex-grow: 1;
      padding: 30px;
    }

    .main-content h1 {
      margin-bottom: 20px;
      color: rgb(123, 77, 3);
    }

    .container {
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    table, th, td {
      border: 1px solid #ccc;
    }

    th, td {
      padding: 12px;
      text-align: center;
    }

    th {
      background-color: rgb(126, 85, 2);
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    .no-data {
      text-align: center;
      color: #888;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="../php/manage_product.php">Manage Products</a>
    <a href="../php/manage_orders.php">View Orders</a>
    <a href="../php/manage_user.php">View Users</a>
    <a href="../php/logout.php">Logout</a>
  </div>

  <div class="main-content">
    <h1>Welcome, Admin</h1>

    <div class="container">
      <h2>Users and Cart Summary</h2>

      <?php if ($result->num_rows > 0): ?>
        <table>
          <thead>
            <tr>
              <th>Username</th>
              <th>Email</th>
              <th>No. of Products in Cart</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo $row['total_items']; ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="no-data">No users have added products to their cart yet.</p>
      <?php endif; ?>
    </div>
  </div>

</body>
</html>
