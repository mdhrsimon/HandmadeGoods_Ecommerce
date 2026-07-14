<?php
// contact.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us | Handcrafted Goods</title>

  <link rel="stylesheet" href="../css/style.css?v=1">
  <link rel="stylesheet" href="../css/contact.css">
  <link rel="stylesheet" href="../css/shop.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<!-- Header -->
<?php include '../php/header.php'; ?>

<section class="about-us" id="page-header">
  <h2>#Let's Talk</h2>
  <p>Leave a message we love to hear from you</p>
</section>

<section id="contact-details" class="section-p1">
  <div class="details">
    <span>GET IN TOUCH</span>
    <h2>Visit one of our agency locations or contact us today</h2>
    <h3>Contact Information</h3>

    <ul>
      <li>
        <i class="fas fa-map-marker-alt"></i>
        <strong>Address</strong>
        <p>Nakhipot-13, Lalitpur, Nepal</p>
      </li>

      <li>
        <i class="fas fa-envelope"></i>
        <strong>Email</strong>
        <p>hello@craftedtreasures.com</p>
        <p>support@artisanaltreasures.com</p>
      </li>

      <li>
        <i class="fa-solid fa-phone"></i>
        <strong>Contact</strong>
        <p>+977-9812345678, 15925471</p>
        <p>Mon–Fri: 9am–5pm</p>
      </li>
    </ul>
  </div>

  <div class="map">
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7068.220337087526!2d85.3174844!3d27.652063!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb170046e0613f%3A0xca885f4d4db24680!2sNakhipot!5e0!3m2!1sen!2snp!4v1749724906578!5m2!1sen!2snp"
      width="600" height="450" style="border:0;" allowfullscreen loading="lazy">
    </iframe>
  </div>
</section>

<br>

<section id="form-detail">
  <div class="form-container">

    <!-- Contact Form -->
    <form action="" method="post">
      <span>LEAVE A MESSAGE</span>
      <h2>We love to hear from you</h2>

      <label>Name</label>
      <input type="text" name="name" placeholder="Your Name" required>

      <label>Email</label>
      <input type="email" name="email" placeholder="E-mail" required>

      <label>Subject</label>
      <input type="text" name="subject" placeholder="Subject">

      <label>Message</label>
      <textarea name="message" cols="30" rows="10" placeholder="Your Message"></textarea>

      <button class="normal" type="submit">Submit</button>
    </form>

    <!-- Profiles -->
    <div class="profile-cards">
      <div class="profile-card">
        <img src="../img/pho1.png" alt="Sophia">
        <p>
          <span>Sophia</span><br>
          Natural Dye Artisan<br>
          Phone: 0253615<br>
          Email: sophia@crafted.com
        </p>
      </div>

      <div class="profile-card">
        <img src="../img/pho2.png" alt="Meera">
        <p>
          <span>Meera</span><br>
          Embroidery Artist<br>
          Phone: 0253615<br>
          Email: meera@crafted.com
        </p>
      </div>

      <div class="profile-card">
        <img src="../img/pho3.png" alt="Sonam">
        <p>
          <span>Sonam</span><br>
          Ceramics Curator<br>
          Phone: 0253615<br>
          Email: sonam@crafted.com
        </p>
      </div>
    </div>

  </div>
</section>

<!-- Footer -->
<?php include '../php/footer.php'; ?>

<div class="copyright">
  <p>© 2025 Handcrafted Goods. All Rights Reserved.</p>
</div>

<script src="../js/script.js"></script>
</body>
</html>
