<?php
session_start();
include 'db.php';

// 1. Get identifiers from the URL (Khalti sends these back)
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : (isset($_GET['purchase_order_id']) ? $_GET['purchase_order_id'] : 0);
$status_from_url = isset($_GET['status']) ? $_GET['status'] : '';

// 2. Security: If no order ID, go home
if (!$order_id) {
    header("Location: index.php");
    exit();
}

// 3. Fetch order details from database
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    echo "Order not found.";
    exit();
}

// 4. If they came back from Khalti successfully, clear their cart!
if ($status_from_url === 'Completed' || $order['status'] === 'Completed') {
    $user_email = $_SESSION['email'];
    $clear_cart = $conn->prepare("DELETE FROM cart_items WHERE user_email = ?");
    $clear_cart->bind_param("s", $user_email);
    $clear_cart->execute();
    $clear_cart->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation | Handcrafted Goods</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f1e9; color: #4b3202; margin: 0; padding: 40px 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .confirmation-container { background: white; padding: 30px 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(123, 76, 0, 0.25); max-width: 450px; text-align: center; }
        h1 { color: #7b4c00; margin-bottom: 15px; font-weight: 700; font-size: 2.2rem; }
        p { font-size: 1.15rem; margin: 10px 0; line-height: 1.5; }
        .order-id { font-weight: 700; font-size: 1.4rem; color: #a86f15; margin: 15px 0; }
        .btn-home { display: inline-block; margin-top: 25px; padding: 12px 28px; background-color: #7b4c00; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 1.1rem; transition: 0.3s; }
        .btn-home:hover { background-color: #a86f15; }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <div style="font-size: 50px; color: green; margin-bottom: 10px;">✔</div>
        <h1>Thank you for your order!</h1>
        
        <p class="order-id">Order Number: <strong>#<?= htmlspecialchars($order_id) ?></strong></p>
        
        <p>Status: <span style="text-transform: capitalize; font-weight: bold;"><?= htmlspecialchars($order['status']) ?></span></p>
        
        <p>Total Paid: <strong>Rs. <?= number_format($order['total'], 2) ?></strong></p>
        
        <p style="color: #666; font-size: 0.9rem; margin-top: 20px;">
            A confirmation email has been sent to <?= htmlspecialchars($_SESSION['email']) ?>
        </p>

        <a href="index.php" class="btn-home">Return to Home</a>
    </div>
</body>
</html>