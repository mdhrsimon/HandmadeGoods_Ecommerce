<?php
// aboutus.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us | Handcrafted Goods</title>

  <link rel="stylesheet" href="../css/style.css?v=1">
  <link rel="stylesheet" href="../css/aboutus.css">
   <link rel="stylesheet" href="../css/shop.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<!-- Header -->
<?php include '../php/header.php'; ?>

<div class="section">
  <div class="container">
    <div class="title">
      <h1>About Us</h1><br><br><br>

      <div class="content">
        <div class="article">
          <h3>How We Started?</h3>
          <p>
            Artisanal Treasures began in 2015 when founders Elena and David traveled through Southeast Asia and were captivated by the incredible craftsmanship they encountered in small villages and markets.They noticed that many skilled artisans struggled to reach customers beyond their local communities, while consumers in other parts of the world were increasingly seeking authentic, handcrafted goods with stories and meaning.What started as a small collection of handmade items from their travels has grown into a global marketplace connecting artisans from over 30 countries with customers who value craftsmanship, tradition, and sustainability.
          </p>

          <div class="more-text">
            <p>
              One memorable moment was meeting Amina, a potter in northern Thailand, whose delicate ceramic work was admired locally but remained unseen by the world. Inspired by her story, Elena and David envisioned a global platform to connect gifted artisans like Amina to people who truly appreciate handmade goods. They started small, selling just a few items at weekend markets. Today, Artisanal Treasures works with over 300 artisans across 30 countries, ensuring fair wages, promoting sustainable practices, and sharing cultural stories behind each piece. Their journey continues — driven by the belief that every handcrafted item tells a story worth sharing.
            </p>

            <h3>When We Started?</h3>
            <p>
              Our journey began in early 2015 with a vision to bring handcrafted artistry from remote regions to global markets. Starting with a small collection sourced during our travels, we’ve since expanded our network while staying true to the values of authenticity and respect for tradition.
            </p>

            <h3>What Makes Our Platform Different?</h3>
            <p>
              Unlike typical e-commerce sites, Artisanal Treasures focuses on building lasting relationships with artisans, ensuring fair pay and sustainable methods. We also emphasize storytelling — each product comes with the artisan’s background, preserving cultural heritage and fostering a deeper connection between maker and buyer.
            </p>
          </div>

          <div class="button">
            <a href="javascript:void(0);" class="read-more-btn">Read More</a>
          </div>
        </div>
      </div>

      <div class="image-section">
        <img src="../img/os.webp" alt="Our Story">
      </div>

      <div class="social">
        <a href="https://www.facebook.com/share/1EzL8FcZAq/"
             target="_blank"
             rel="noopener noreferrer"
             aria-label="Facebook">
             <i class="fa-brands fa-facebook" style="color:#ac691c;"></i>
            </a>

        <a href="https://www.instagram.com/handcrafted_goods100?igsh=MWcwZ3lybG9hdXBiYg=="
             target="_blank"
             rel="noopener noreferrer"
             aria-label="Instagram">
             <i class="fa-brands fa-instagram" style="color:#ac691c;">
             </i></a>
      </div>

    </div>
  </div>
</div>

<div class="mission-vision">
  <div class="mission">
    <h3>Our Mission</h3>
    <p>
      To empower artisans globally by providing them a fair-trade platform where their stories and craftsmanship can reach the world, promoting sustainable and ethical consumption.
    </p>
  </div>

  <div class="vision">
    <h3>Our Vision</h3>
    <p>
      To become the leading online destination for unique, handcrafted products that celebrate cultural heritage and artisan livelihoods.
    </p>
  </div>
</div>

<br><br>

<div class="team-section">
  <h2>Meet Our Team</h2>
  <div class="team-members">

    <div class="team-card">
      <img src="../img/pho2.png" alt="Elena Rossi">
      <h4>Elena Rossi</h4>
      <p>Co-Founder & Creative Head</p>
    </div>

    <div class="team-card">
      <img src="../img/pho3.png" alt="David Lee">
      <h4>David Lee</h4>
      <p>Co-Founder & Operations Head</p>
    </div>

    <div class="team-card">
      <img src="../img/pho1.png" alt="Priya Sharma">
      <h4>Priya Sharma</h4>
      <p>Marketing & Community Manager</p>
    </div>

  </div>
</div>

<br><br>

<!-- Testimonials -->
<section class="testimonials" id="test1">
  <div class="testimonials-header">
    <h2>What Our Customers Say</h2>
    <p>Hear from the people who love our handcrafted products.</p>
  </div>

  <div class="testimonials-container">
    <div class="testimonial">
      <h3>Emily Johnson</h3>
      <span class="date">May 12, 2023</span>
      <div class="stars">★★★★★</div>
      <p>The ceramic vase I purchased is stunning. Exceptional craftsmanship!</p>
    </div>

    <div class="testimonial">
      <h3>Michael Rodriguez</h3>
      <span class="date">April 3, 2023</span>
      <div class="stars">★★★★★</div>
      <p>The hand-carved wooden bowl was a perfect gift. Beautiful detail.</p>
    </div>

    <div class="testimonial">
      <h3>Sarah Thompson</h3>
      <span class="date">June 20, 2023</span>
      <div class="stars">★★★★☆</div>
      <p>Lovely wall hanging and eco-friendly packaging. Highly recommend.</p>
    </div>
  </div>
</section>

<!-- Footer -->
<?php include '../php/footer.php'; ?>

<div class="copyright">
  <p>© 2025 Handcrafted Goods. All Rights Reserved.</p>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const readMoreBtn = document.querySelector(".read-more-btn");
  const article = document.querySelector(".article");

  if (readMoreBtn && article) {
    readMoreBtn.addEventListener("click", function () {
      article.classList.toggle("expanded");
      readMoreBtn.textContent =
        article.classList.contains("expanded") ? "Read Less" : "Read More";
    });
  }
});
</script>

</body>
</html>