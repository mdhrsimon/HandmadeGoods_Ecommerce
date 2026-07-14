<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get session data
$username = $_SESSION['username'];
$email = $_SESSION['email'] ?? 'Not provided';
$role = $_SESSION['role'] ?? 'user'; // default role if missing

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Profile | Handmade Goods</title>
  <style>
    /* Reset & base */
    * {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #f6e1c8; /* Cream background */
      color: #3a2e0f; /* Dark brown text */
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .profile-container {
      background: #fff;
      width: 100%;
      max-width: 450px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      padding: 30px 40px;
      text-align: center;
    }

    h1 {
      color: #6f4503; /* Your dark warm brown */
      margin-bottom: 15px;
      font-weight: 700;
      font-size: 2rem;
    }

    p {
      font-size: 1.1rem;
      margin-bottom: 10px;
      color: #5a4202; /* Slightly lighter brown */
    }

    .label {
      font-weight: 600;
      color: #8c6201;
      margin-right: 8px;
    }

    .btn-logout {
      margin-top: 30px;
      background-color: #6f4503;
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
      width: 100%;
    }

    .btn-logout:hover {
      background-color: #a27118;
    }

    @media (max-width: 500px) {
      .profile-container {
        padding: 20px 25px;
      }
      h1 {
        font-size: 1.6rem;
      }
      p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>
  <div class="profile-container">
    <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>

    <p><span class="label">Email:</span> <?php echo htmlspecialchars($email); ?></p>
    <p><span class="label">Role:</span> <?php echo htmlspecialchars(ucfirst($role)); ?></p>

    <form action="logout.php" method="POST">
      <button type="submit" class="btn-logout">Logout</button>
    </form>
  </div>
</body>
</html>
