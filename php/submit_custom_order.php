<?php
session_start();
header('Content-Type: text/plain; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    // Return error message in plain text
    echo "You must be logged in to submit a custom order.";
    exit;
}

require 'db.php';

$user_id = $_SESSION['user_id'];

$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$productType = $_POST['productType'] ?? '';
$description = $_POST['description'] ?? '';
$materials = isset($_POST['material']) ? implode(', ', $_POST['material']) : '';
$budget = $_POST['budget'] ?? '';
$timeline = $_POST['timeline'] ?? '';
$notes = $_POST['additionalNotes'] ?? '';

// Optional: Basic validation (you can enhance this)
if (empty($firstName) || empty($lastName) || empty($email) || empty($productType) || empty($description) || empty($budget) || empty($timeline)) {
    echo "Please fill in all required fields.";
    exit;
}

// Handle file uploads (if any)
$imagePaths = [];
if (!empty($_FILES['referenceImages']['name'][0])) {
    foreach ($_FILES['referenceImages']['tmp_name'] as $index => $tmpName) {
        $fileName = basename($_FILES['referenceImages']['name'][$index]);
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true); // create folder if not exist
        }
        $targetPath = $targetDir . time() . "_" . uniqid() . "_" . $fileName;
        if (move_uploaded_file($tmpName, $targetPath)) {
            $imagePaths[] = $targetPath;
        }
    }
}
$refImages = implode(',', $imagePaths);

$sql = "INSERT INTO custom_orders (user_id, first_name, last_name, email, phone, product_type, description, material_preferences, budget_range, timeline, additional_notes, reference_images) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo "Prepare failed: " . $conn->error;
    exit;
}

$stmt->bind_param("isssssssssss", $user_id, $firstName, $lastName, $email, $phone, $productType, $description, $materials, $budget, $timeline, $notes, $refImages);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "Error: " . $stmt->error;
}
?>
