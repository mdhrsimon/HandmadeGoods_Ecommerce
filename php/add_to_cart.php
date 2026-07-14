<?php
session_start();
include 'db.php';

$user_email = $_SESSION['email'] ?? null;

if (!$user_email) {
    echo "not_logged_in";
    exit();
}

if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
    echo "missing_fields";
    exit();
}

$product_id = (int) $_POST['product_id'];
$quantity   = (int) $_POST['quantity'];

/// Fetch product details
$checkProduct = $conn->prepare(
    "SELECT id, name, price, image FROM products WHERE id = ?"
);
$checkProduct->bind_param("i", $product_id);
$checkProduct->execute();
$product = $checkProduct->get_result()->fetch_assoc();
$checkProduct->close();

if (!$product) {
    echo "invalid_product";
    exit();
}

$product_name  = $product['name'];
$product_image = $product['image'];
$price         = $product['price'];

/* ✅ Normalize image path */
if ($product_image && !preg_match('#^(\.\./|https?://)#', $product_image)) {
    $product_image = "../" . ltrim($product_image, "/");
}

/* ✅ Check cart */
$check = $conn->prepare(
    "SELECT id, quantity FROM cart_items WHERE user_email = ? AND product_id = ?"
);
$check->bind_param("si", $user_email, $product_id);
$check->execute();
$existing = $check->get_result();

if ($existing->num_rows > 0) {
    $row = $existing->fetch_assoc();
    $new_qty = $row['quantity'] + $quantity;

    $update = $conn->prepare(
        "UPDATE cart_items SET quantity = ? WHERE id = ?"
    );
    $update->bind_param("ii", $new_qty, $row['id']);
    $update->execute();
    $update->close();
} else {
    $insert = $conn->prepare(
        "INSERT INTO cart_items 
        (user_email, product_id, product_name, product_image, price, quantity)
        VALUES (?, ?, ?, ?, ?, ?)"
    );
    $insert->bind_param(
        "sissdi",
        $user_email,
        $product_id,
        $product_name,
        $product_image,
        $price,
        $quantity
    );
    $insert->execute();
    $insert->close();
}

$check->close();
$conn->close();

echo "success";
?>
