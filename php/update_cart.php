<?php
session_start();
include 'db.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['email'])) {
    echo "not_logged_in";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'], $_POST['quantity'])) {
    $cart_id  = intval($_POST['id']);       // match JS field name
    $quantity = intval($_POST['quantity']);
    $user_email = $_SESSION['email'];

    if ($quantity > 0) {
        // ✅ Update correct row
        $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND user_email = ?");
        $stmt->bind_param("iis", $quantity, $cart_id, $user_email);

        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "db_error";
        }

        $stmt->close();
    } else {
        echo "invalid_quantity";
    }
} else {
    echo "invalid_request";
}

$conn->close();
?>
