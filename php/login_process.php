<?php
session_start();
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = trim($_POST['text'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) && empty($email)) {
        echo "❌ Please enter username or email.";
        exit();
    }

    if (empty($password)) {
        echo "❌ Please enter password.";
        exit();
    }

    if (!empty($username)) {
        $sql = "SELECT id, username, email, role, password FROM app_users WHERE username = ?";
        $param = $username;
    } else {
        $sql = "SELECT id, username, email, role, password FROM app_users WHERE email = ?";
        $param = $email;
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL error: " . $conn->error);
    }

    $stmt->bind_param("s", $param);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $db_username, $db_email, $db_role, $hashed_password);
        $stmt->fetch();

       if (password_verify($password, $hashed_password)) {
    $_SESSION['username'] = $db_username;  // Add this line!
    $_SESSION['email'] = $db_email;
    $_SESSION['role'] = $db_role;

    if (strtolower(trim($db_role)) === 'admin') {
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: index.php");
        exit();
    }
}

    } else {
        echo "❌ User not found.";
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    echo "❌ Invalid request.";
    exit();
}
?>
