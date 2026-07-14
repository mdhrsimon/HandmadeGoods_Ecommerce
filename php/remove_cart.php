<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo "not_logged_in";
    exit;
}

if (!isset($_POST['id'])) {
    http_response_code(400);
    echo "missing_id";
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_id = intval($_POST['id']);

// Verify ownership
$stmt = $conn->prepare("SELECT id FROM cart_items WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(403);
    echo "access_denied";
    exit;
}

$stmt->close();

// Delete item
$del = $conn->prepare("DELETE FROM cart_items WHERE id = ?");
$del->bind_param("i", $cart_id);

if ($del->execute()) {
    echo "success";
} else {
    http_response_code(500);
    echo "error";
}
?>
