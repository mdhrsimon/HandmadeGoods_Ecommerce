<?php
include 'db.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM app_users WHERE id = $delete_id");
    header("Location: manage_user.php");
    exit();
}

// Handle update request
if (isset($_POST['update_user'])) {
    $id = intval($_POST['user_id']);
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $role = in_array($_POST['role'], ['user', 'admin']) ? $_POST['role'] : 'user';

    $conn->query("UPDATE app_users SET username='$username', email='$email', role='$role' WHERE id=$id");
    header("Location: manage_user.php");
    exit();
}

// Fetch users
$query = "SELECT id, username, email, role FROM app_users ORDER BY id DESC";
$result = $conn->query($query);
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Manage Users</title>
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
    background-color: #f5f1e9; /* Cream color */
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
    text-align: center;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  }
  th, td {
    padding: 10px 15px;
    border-bottom: 1px solid #ddd;
    text-align: left;
  }
  th {
    background: #7b4c00;
    color: white;
  }
  tr:nth-child(even) {
    background: #f2f2f2;
  }
  form {
    margin: 0;
  }
  input[type="text"], input[type="email"], select {
    padding: 5px 8px;
    width: 90%;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  button, a.button-link {
    background: #7b4c00;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
  }
  button:hover, a.button-link:hover {
    background: #a86f15;
  }
  .actions {
    display: flex;
    gap: 8px;
  }
</style>
</head>
<body>

<div class="sidebar">
  <h2>Admin Panel</h2>
  <a href="manage_product.php">Manage Products</a>
  <a href="manage_orders.php">View Orders</a>
  <a href="manage_user.php" style="background-color: rgb(218, 145, 20); color: #4b3202; font-weight: 900;">View Users</a>
  <a href="logout.php" class="logout">Logout</a>
</div>

<div class="main-content">
  <h2 class="page-title">Manage Users</h2>

  <?php if ($result->num_rows > 0): ?>
  <table>
    <thead>
      <tr>
        <th>User ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
    </thead>
      <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td>
            <form method="post" style="margin:0;">
              <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
              <input type="text" name="username" value="<?= htmlspecialchars($row['username']) ?>" required>
          </td>
          <td>
              <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
          </td>
          <td>
              <select name="role">
                <option value="user" <?= $row['role'] === 'user' ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $row['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
              </select>
          </td>
          <td class="actions">
              <button type="submit" name="update_user">Update</button>
              </form>
              <a class="button-link" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <?php else: ?>
    <p>No users found.</p>
  <?php endif; ?>
</div>

</body>
</html>