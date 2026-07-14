<?php
session_start();

// 1. Security Check: Ensure user is logged in
if (!isset($_SESSION['email'])) {
    $_SESSION['error'] = "Please log in to continue";
    header("Location: ../php/login.php");
    exit();
}

// 2. Database Connection
require_once __DIR__ . '/db.php';

$user_email = $_SESSION['email'];

// 3. Fetch cart items from the database
$stmt = $conn->prepare("
    SELECT product_id, product_name, product_image, price, quantity 
    FROM cart_items 
    WHERE user_email = ?
");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$res = $stmt->get_result();

$items = [];
$total = 0.0;

while ($row = $res->fetch_assoc()) {
    $row['line_total'] = (float)$row['price'] * (int)$row['quantity'];
    $total += $row['line_total'];
    $items[] = $row;
}

$stmt->close();

// Save data for the payment processing page
$_SESSION['checkout_items'] = $items;
$_SESSION['checkout_total'] = $total;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | Handcrafted Goods</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../css/style.css?v=1">
    <link rel="stylesheet" href="../css/shop.css">
    <link rel="stylesheet" href="../css/checkout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<?php include __DIR__ . '/../php/header.php'; ?>

<section class="checkout container">
    <h1 class="checkout-title">Checkout</h1>

    <?php if (empty($items)): ?>
        <p class="empty-cart">
            Your cart is empty.
            <a href="../php/shop.php">Shop now</a>
        </p>
    <?php else: ?>

    <div class="checkout-grid">

        <div class="checkout-box">
            <h2>Shipping Address</h2>

            <form action="../php/checkout_process.php" method="POST" class="checkout-form" id="checkoutForm">

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" required>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="2" required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" required>
                    </div>

                    <div class="form-group">
                        <label>State</label>
                        <input type="text" name="state" required>
                    </div>

                    
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" required>
                </div>

                <div class="form-group">
                    <label>Payment Method</label>
                    <select name="payment_method" id="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="cod">Cash on Delivery</option>
                        <option value="khalti">Khalti (E-Wallet)</option>
                        
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Place Order
                </button>
            </form>
        </div>

        <div class="checkout-box order-summary">
            <h2>Order Summary</h2>

            <?php foreach ($items as $item): ?>
                <div class="summary-item">
                    <img src="../img/<?= htmlspecialchars($item['product_image']) ?>" alt="Product">
                    <div>
                        <p><?= htmlspecialchars($item['product_name']) ?></p>
                        <small>Qty: <?= (int)$item['quantity'] ?></small>
                    </div>
                    <strong>$<?= number_format($item['line_total'], 2) ?></strong>
                </div>
            <?php endforeach; ?>

            <hr>

            <div class="summary-item">
                <p><strong>Total</strong></p>
                <strong>$<?= number_format($total, 2) ?></strong>
            </div>
        </div>

    </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../php/footer.php'; ?>

<script>
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const paymentMethod = document.getElementById('payment_method').value;
    
    // We REMOVE e.preventDefault() so the form actually submits to checkout_process.php
    // checkout_process.php will then handle the database entry and redirect to the payment page.
    if (paymentMethod === 'khalti') {
        console.log("Redirecting to process order first...");
    }
});
</script>

</body>
</html>