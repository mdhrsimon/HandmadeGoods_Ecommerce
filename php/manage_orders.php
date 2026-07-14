<?php
include 'db.php';

/* ===== FETCH ORDERS ===== */
$query = "
    SELECT 
        id,
        user_email,
        total_amount,
        created_at
    FROM orders
    ORDER BY created_at DESC
";

$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Orders</title>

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
      background-color: rgb(241, 232, 222);
      color: #333;
      overflow: hidden;
    }

    .sidebar {
      width: 250px;
      background-color: rgb(111, 69, 3);
      padding: 30px 15px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      flex-shrink: 0;
      height: 100vh;
    }

    .sidebar h2 {
      color: white;
      text-align: center;
      margin-bottom: 30px;
      font-size: 1.8rem;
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

    .sidebar a.logout {
      margin-top: auto;
      background-color: rgb(182, 123, 5);
    }

    .sidebar a.logout:hover {
      background-color: rgb(218, 145, 20);
    }

    .main-content {
      flex-grow: 1;
      padding: 30px;
      overflow-y: auto;
    }

    h2.page-title {
      color: #4b3202;
      margin-bottom: 20px;
    }

    table {
      width: 700px;
      max-width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #7b4c00;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    p.no-orders {
      font-style: italic;
      color: #888;
      margin-top: 20px;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="manage_product.php">Manage Products</a>
    <a href="manage_orders.php" style="background-color: rgb(218, 145, 20); color: #4b3202; font-weight: 900;">View Orders</a>
    <a href="manage_user.php">View Users</a>
    <a href="logout.php" class="logout">Logout</a>
  </div>

  <div class="main-content">
    <h2 class="page-title">View Orders</h2>

    <?php if ($result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer Email</th>
            <th>Total Amount (Rs.)</th>
            <th>Order Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><?= htmlspecialchars($row['user_email']) ?></td>
              <td><?= number_format($row['total_amount'], 2) ?></td>
              <td><?= htmlspecialchars($row['created_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="no-orders">No orders found.</p>
    <?php endif; ?>
  </div>

</body>
</html>
