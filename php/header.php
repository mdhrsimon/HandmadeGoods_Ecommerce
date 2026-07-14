<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="header">
  <div class="container nav-container">

    <!-- Logo -->
    <div class="logo-box">
      <a href="../php/index.php">
        <img src="../img/logo2.png" alt="Logo">
      </a>
    </div>

    <!-- Navigation -->
    <nav class="nav">
      <a class="active" href="../php/index.php">Home</a>
      <a href="../php/shop.php">Shop</a>
      <a href="../php/aboutus.php">About Us</a>
      <a href="../php/customorder.php">Custom Order</a>
      <a href="../php/contact.php">Contact</a>
    </nav>

    <!-- Icons -->
    <div class="icons">
      <input type="text" placeholder="Search..." class="search-box" />

      <i class="fa-solid fa-magnifying-glass"></i>

      <a href="../php/cart.php">
        <i class="fa-solid fa-cart-shopping"></i>
      </a>

      <?php
        if (isset($_SESSION['email'])) {
            $targetPage = (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin')
                ? 'dashboard.php'
                : 'profile.php';
            echo '<a href="../php/'.$targetPage.'"><i class="fa-solid fa-user"></i></a>';
        } else {
            echo '<a href="../php/login.php"><i class="fa-solid fa-user"></i></a>';
        }
      ?>
    </div>

  </div>
</header>
