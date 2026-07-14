<?php
header('Content-Type: application/json');
session_start();

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(null);
    exit;
}

$id = intval($_GET['id']);
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(null);
    exit;
}

// Database connection (adjust credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "handmade_store";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(null);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, description, price, image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(null);
    exit;
}

$product = $result->fetch_assoc();

echo json_encode($product);

$conn->close();
?>
<?php
header('Content-Type: application/json');
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
error_log("Requested product id: $id"); // Logs to server error log

// Connect to DB
// Your DB connection code here

// Query for product by ID
$query = "SELECT * FROM products WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
    echo json_encode($product);
} else {
    echo json_encode(null);
}
?>
