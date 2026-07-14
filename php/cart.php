<?php
session_start();
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['email'])) {
    header("Location: ../php/login.php?message=login_required");
    exit();
}

$user_email = $_SESSION['email'];

$cart_items = [];
$total = 0.0;

// Fetch cart items
$stmt = $conn->prepare("
    SELECT id AS cart_id, product_name, product_image, price, quantity
    FROM cart_items
    WHERE user_email = ?
");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $subtotal = (float)$row['price'] * (int)$row['quantity'];
    $total += $subtotal;
    $cart_items[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart | Handcrafted Goods</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Main CSS -->
    <link rel="stylesheet" href="../css/style.css?v=1">

    <!-- Shop CSS -->
    <link rel="stylesheet" href="../css/shop.css">

    <!-- Cart CSS -->
    <link rel="stylesheet" href="../css/cart.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<?php include __DIR__ . '/../php/header.php'; ?>

<section class="cart-section container">

<?php if (empty($cart_items)): ?>
    <div class="empty-cart">
        <p>Your cart is empty.</p>
        <a href="../php/shop.php" class="btn continue">← Continue Shopping</a>
    </div>

<?php else: ?>

<div class="cart-grid">

    <!-- Cart Items -->
    <div class="cart-items">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <img src="<?= htmlspecialchars($item['product_image']) ?>" alt="">
                            <h3><?= htmlspecialchars($item['product_name']) ?></h3>
                        </div>
                    </td>

                    <td class="price">$<?= number_format($item['price'], 2) ?></td>

                    <td>
                        <div class="quantity-selector">
                            <button onclick="updateQuantity(<?= $item['cart_id'] ?>, <?= $item['quantity'] - 1 ?>)">-</button>

                            <input type="number" min="1"
                                   value="<?= (int)$item['quantity'] ?>"
                                   onchange="updateQuantity(<?= $item['cart_id'] ?>, this.value)">

                            <button onclick="updateQuantity(<?= $item['cart_id'] ?>, <?= $item['quantity'] + 1 ?>)">+</button>
                        </div>
                    </td>

                    <td class="price">
                        Rs<?= number_format($item['price'] * $item['quantity'], 2) ?>
                    </td>

                    <td>
                        <button class="btn-remove"
                                onclick="removeCartItem(<?= $item['cart_id'] ?>)">
                            <i class="far fa-times-circle"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>
    </div>

    <!-- Cart Summary -->
    <div class="cart-summary">
        <h2>Order Summary</h2>

        <table>
            <tr>
                <td>Subtotal</td>
                <td>Rs<?= number_format($total, 2) ?></td>
            </tr>
            <tr>
                <td>Shipping</td>
                <td>Free</td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td><strong>Rs<?= number_format($total, 2) ?></strong></td>
            </tr>
        </table>

        <div class="checkout-actions">
            <a href="../php/shop.php" class="btn continue">← Continue Shopping</a>

            <form action="../php/checkout.php" method="POST">
                <input type="hidden" name="total_amount" value="<?= $total ?>">
                <button type="submit" class="btn primary">
                    Proceed to Checkout
                </button>
            </form>
        </div>

        <div class="payment-methods">
            <p>We accept:</p>
            <div class="payment-icons">
                <i class="fab fa-cc-visa"></i>
                <i class="fab fa-cc-mastercard"></i>
                <i class="fab fa-cc-paypal"></i>
            </div>
        </div>
    </div>

</div>

<?php endif; ?>
</section>

<?php include __DIR__ . '/../php/footer.php'; ?>

<script src="../js/cart.js"></script>
<script src="../js/script.js"></script>

</body>
</html>
