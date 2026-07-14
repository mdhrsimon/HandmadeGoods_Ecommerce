<?php
include 'db.php';

// Handle Add Product
if (isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);

    if (!empty($name) && $price > 0 && !empty($category)) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, category) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $name, $price, $category);
        $stmt->execute();
        $stmt->close();
    }
}

// Handle Delete Product
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $id");
}

// Handle Update Product
if (isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);

    if (!empty($name) && $price > 0 && !empty($category)) {
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ? WHERE id = ?");
        $stmt->bind_param("sdsi", $name, $price, $category, $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch all products
$result = $conn->query("SELECT id, name, price, category FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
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


    /* Main content */
    .main-content {
      flex-grow: 1;
      padding: 30px;
      overflow-y: auto;
    }

    h2, h3 {
      color: #4b3202;
      margin-bottom: 20px;
    }

    form.add-product {
      margin-bottom: 30px;
    }

    input[type="text"],
    input[type="number"] {
      padding: 8px 12px;
      margin: 5px 10px 5px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      width: 200px;
    }

    button {
      padding: 8px 20px;
      background-color: #7b4c00;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
    }
    button:hover {
      background-color: #a86f15;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    a.delete {
      color: red;
      text-decoration: none;
      font-weight: bold;
      margin-left: 10px;
    }
    a.delete:hover {
      text-decoration: underline;
    }

    .action-buttons {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0;
    }

    .no-products {
      margin-top: 20px;
      font-style: italic;
      color: #888;
    }
     table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
        }
        th, td {
            padding: 10px;
            border: 1px solid #bbb;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 6px;
            box-sizing: border-box;
        }
        .btn {
            padding: 6px 10px;
            text-decoration: none;
            background-color: #d9534f;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-edit {
            background-color: #0275d8;
        }
  </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="manage_product.php">Manage Products</a>
    <a href="manage_orders.php">View Orders</a>
    <a href="manage_user.php">View Users</a>
    <a href="logout.php" style="margin-top:auto; background-color:rgb(182, 123, 5);">Logout</a>
</div>

<div class="main-content">
    <h2>Manage Products</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price (Rs)</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php if (isset($_GET['edit']) && $_GET['edit'] == $row['id']): ?>
                    <form method="POST">
                        <tr>
                            <td><?= $row['id'] ?><input type="hidden" name="id" value="<?= $row['id'] ?>"></td>
                            <td><input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>"></td>
                            <td><input type="number" step="0.01" name="price" value="<?= $row['price'] ?>"></td>
                            <td><input type="text" name="category" value="<?= htmlspecialchars($row['category']) ?>"></td>
                            <td>
                                <button type="submit" name="update_product" class="btn btn-edit">Save</button>
                                <a href="manage_product.php" class="btn">Cancel</a>
                            </td>
                        </tr>
                    </form>
                <?php else: ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= number_format($row['price'], 2) ?></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td>
                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="?delete=<?= $row['id'] ?>" class="btn" onclick="return confirm('Are you sure to delete this product?')">Delete</a>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="no-products">No products available.</p>
    <?php endif; ?>
</div>


</body>
</html>
