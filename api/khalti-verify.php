<?php
session_start();
require_once __DIR__ . '/../php/db.php';

$pidx = $_GET['pidx'] ?? null;
if (!$pidx) {
    die("Transaction ID missing");
}

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://a.khalti.com/api/v2/epayment/lookup/",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(["pidx" => $pidx]),
    CURLOPT_HTTPHEADER => [
        "Authorization: Key live_secret_key_68791341fdd94846a146f0457ff7b455",
        "Content-Type: application/json"
    ]
]);

$response = json_decode(curl_exec($curl), true);
curl_close($curl);

if (isset($response['status']) && $response['status'] === 'Completed') {
    $order_id = (int) $response['purchase_order_id'];

    $stmt = $conn->prepare("UPDATE orders SET status = 'Completed' WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();

    header("Location: ../php/order_confirmation.php?order_id=$order_id&status=Completed");
    exit();
}

echo "Payment Failed or Cancelled";
