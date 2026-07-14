<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    echo "not_logged_in";
    exit();
}

if (isset($_POST['id'])) {
    $cart_id = intval($_POST['id']);
    $user_email = $_SESSION['email'];

    $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND user_email = ?");
    $stmt->bind_param("is", $cart_id, $user_email);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "db_error";
    }
} else {
    echo "missing_id";
}
?>
