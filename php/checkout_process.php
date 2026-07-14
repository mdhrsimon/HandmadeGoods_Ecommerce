<?php
session_start();
require_once 'db.php';

/* ===== AUTH CHECK ===== */
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['email'];

/* ===== FETCH CART ===== */
$stmt = $conn->prepare("
    SELECT product_id, product_name, quantity, price
    FROM cart_items
    WHERE user_email = ?
");

if (!$stmt) {
    die("SQL Error (cart fetch): " . $conn->error);
}

$stmt->bind_param("s", $user_email);
$stmt->execute();
$res = $stmt->get_result();

$total_amount = 0;
$items = [];

while ($row = $res->fetch_assoc()) {
    $total_amount += $row['price'] * $row['quantity'];
    $items[] = $row;
}

$stmt->close();

if (empty($items)) {
    header("Location: cart.php");
    exit();
}

/* ===== CREATE ORDER ===== */
$conn->begin_transaction();

try {
    $khalti_order_id = uniqid("ORDER_");
    $transaction_id = "";
    $status = "pending";

    /* ---- INSERT INTO orders ---- */
    $stmt = $conn->prepare("
        INSERT INTO orders 
        (khalti_order_id, transaction_id, user_email, total_amount, status)
        VALUES (?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        throw new Exception("Order insert error: " . $conn->error);
    }

    $stmt->bind_param(
        "sssds",
        $khalti_order_id,
        $transaction_id,
        $user_email,
        $total_amount,
        $status
    );

    $stmt->execute();
    $order_db_id = $stmt->insert_id;
    $stmt->close();

    /* ---- INSERT INTO order_items ---- */
    $stmt_item = $conn->prepare("
        INSERT INTO order_items (order_id, product_name, price, quantity)
        VALUES (?, ?, ?, ?)
    ");

    if (!$stmt_item) {
        throw new Exception("Order item error: " . $conn->error);
    }

    foreach ($items as $item) {
        $stmt_item->bind_param(
            "isdi",
            $order_db_id,
            $item['product_name'],
            $item['price'],
            $item['quantity']
        );
        $stmt_item->execute();
    }

    $stmt_item->close();

    /* ---- CLEAR CART ---- */
    $clear = $conn->prepare("DELETE FROM cart_items WHERE user_email = ?");
    $clear->bind_param("s", $user_email);
    $clear->execute();
    $clear->close();

    $conn->commit();

    /* ===== REDIRECT TO KHALTI ===== */
    header("Location: khalti-payment-page.php?order_id=" . $khalti_order_id);
    exit();

} catch (Exception $e) {
    $conn->rollback();
    die("Checkout Error: " . $e->getMessage());
}
