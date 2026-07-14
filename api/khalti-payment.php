<?php
session_start();
require_once __DIR__ . '/../php/db.php';

$khalti_order_id = $_GET['order_id'] ?? null;

if (!$khalti_order_id) {
    die("Invalid Order ID");
}

/* ✅ FETCH ORDER USING khalti_order_id */
$stmt = $conn->prepare("
    SELECT total_amount, user_email 
    FROM orders 
    WHERE khalti_order_id = ?
");

if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}

$stmt->bind_param("s", $khalti_order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found");
}

/* ✅ Khalti expects amount in paisa */
$postFields = [
    "return_url" => "http://localhost/project1/api/khalti-verify.php",
    "website_url" => "http://localhost/project1/",
    "amount" => (int) round($order['total_amount'] * 100),
    "purchase_order_id" => $khalti_order_id,
    "purchase_order_name" => "Order " . $khalti_order_id,
    "customer_info" => [
        "name" => "Customer",
        "email" => $order['user_email'],
        "phone" => "9800000000"
    ]
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://a.khalti.com/api/v2/epayment/initiate/",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($postFields),
    CURLOPT_HTTPHEADER => [
        "Authorization: Key live_secret_key_68791341fdd94846a146f0457ff7b455",
        "Content-Type: application/json"
    ]
]);

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

if (!empty($result['payment_url'])) {
    header("Location: " . $result['payment_url']);
    exit();
}

echo "<pre>";
print_r($result);
echo "</pre>";
