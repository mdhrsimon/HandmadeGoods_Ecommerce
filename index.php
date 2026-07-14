 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Handcrafted Goods</title>
  <!-- CSS path relative to php folder -->
  <link rel="stylesheet" href="css/style.css?v=1" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
 
</head>
<body>
<?php session_start(); ?>
 <?php include 'php/header.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Handcrafted with Love, Delivered with Care</h1>
      <a href="php/shop.php">
  <button>Shop Now</button>
</a>

    </div>
  </section>

  <!-- Featured Categories -->
  <section class="categories" id="feature">
    <h2>Featured Categories</h2>
    <h3 style="color: gray;">
      Discover our most popular handcrafted items, each one unique and made
      with passion.
    </h3>
    <div class="category-grid">
      <!-- Category Cards -->
      <div class="category-card">
        <img src="img/ceramic3.jpeg" alt="Ceramics" /><br />
        <p>Ceramics</p>
      </div>
      <div class="category-card">
        <img src="img/orna1.jpeg" alt="Ornaments" /><br />
        <p>Ornaments</p>
      </div>
      <div class="category-card">
        <img src="img/wooden5.jpeg" alt="Wooden Products" /><br />
        <p>Wooden Products</p>
      </div>
      <div class="category-card">
        <img src="img/fabrics.jpeg" alt="Fabrics" /><br />
        <p>Fabrics</p>
      </div>
      <div class="category-card">
        <img src="img/stat5.jpeg" alt="Stationary" /><br />
        <p>Paper & Stationary</p>
      </div>
    </div>
  </section>

  <!-- Best Sellers -->
  <section class="best-sellers">
  <h2>Best Sellers</h2>
  <p>
    Discover our most popular products that customers can't get enough of!
  </p>

  <div class="product-grid" id="best-sellers">

<?php
include 'db.php';

$sql = "SELECT id, name, price, image 
        FROM products 
        ORDER BY id DESC 
        LIMIT 8";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) :
?>
    <div class="product-card"
         data-id="<?= $row['id']; ?>"
         data-price="<?= $row['price']; ?>">

     <a href="sproduct.php?id=<?= $row['id']; ?>" class="product-image-link">
        <img src="img/<?= htmlspecialchars($row['image']); ?>"  alt="<?= htmlspecialchars($row['name']); ?>">
      </a>

      <p><?= htmlspecialchars($row['name']); ?></p>
       <br>
      <div class="star">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>

      <h4>Rs<?= number_format($row['price'], 2); ?></h4>

      <button class="add-to-cart">Add to Cart</button>
    </div>
<?php endwhile; ?>

  </div>
</section>
  <!-- Trending Artists -->
  <section class="artists">
    <h2 style="text-align: center;">Trending Artists</h2>
    <div class="artist-grid">
      <div class="artist-card">
        <img  src="img/ar3.avif"  alt="Artist 1"/><br />
        <h4>Sailesh Mishra</h4>
        <p class="bio">
          John is a contemporary artist known for his abstract wooden works.
          He explores themes of human connection through dynamic shapes and
          patterns.
        </p>
      </div>
      <div class="artist-card">
        <img  src="img/ar1.avif"  alt="Artist 2"/><br />
        <h4>Jane Smith</h4>
        <p class="bio">
          Jane specializes in pottery making, capturing the beauty of nature
          through her vibrant oil paints and textured strokes.
        </p>
      </div>
      <div class="artist-card">
        <img src="img/ar2.jpg" alt="Artist 3"/><br />
        <h4>Emily Rose</h4>
        <p class="bio">
          Emily’s art combines art and ornaments, offering a unique blend of
          realism and surrealism.
        </p>
      </div>
    </div>
  </section>
  <!-- Our Story Section -->
  <section class="our-story">
    <div class="story-container">
      <div class="story-image">
        <!-- Replace with your actual image -->
        <img src="img/os.webp" alt="Our Story" />
      </div>
      <div class="story-text">
        <h2>Our Story</h2>
        <p>
          Artisanal Treasures began with a simple mission: to connect skilled
          artisans with people who appreciate handcrafted quality.
        </p>
        <p>
          We travel the world to find exceptional craftspeople who pour their
          heart and soul into every piece they create. Each item in our
          collection has a story, a purpose, and a person behind it.
        </p>
        <p>
          When you purchase from Artisanal Treasures, you're not just buying a
          product – you're supporting a tradition, preserving a craft, and
          becoming part of a global community that values authenticity and human
          connection.
        </p>
        <a href="php/aboutus.php" class="btn-learn-more">Learn More </a>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials">
    <div class="testimonials-header">
      <h2>What Our Customers Say</h2>
      <p>
        Don't just take our word for it — hear from the people who have
        experienced the quality of our artisanal products.
      </p>
    </div>
    <div class="testimonials-container">
      <div class="testimonial">
        <h3>Emily Johnson</h3>
        <span class="date">May 12, 2023</span>
        <div class="stars">★★★★★</div>
        <p>
          The ceramic vase I purchased is absolutely stunning. The craftsmanship
          is exceptional, and it’s become the centerpiece of my living room.
          I’ll definitely be ordering more items!
        </p>
      </div>
      <div class="testimonial">
        <h3>Michael Rodriguez</h3>
        <span class="date">April 3, 2023</span>
        <div class="stars">★★★★★</div>
        <p>
          I bought a hand-carved wooden bowl as a gift for my wife, and she
          loves it! The attention to detail is remarkable, and knowing it was
          made by a skilled artisan makes it even more special.
        </p>
      </div>
      <div class="testimonial">
        <h3>Sarah Thompson</h3>
        <span class="date">June 20, 2023</span>
        <div class="stars">★★★★☆</div>
        <p>
          The macramé wall hanging is beautiful and exactly as pictured.
          Shipping was fast, and it came in eco-friendly packaging. Would
          recommend this shop to anyone looking for unique home decor.
        </p>
      </div>
    </div>
  </section>

  <?php include 'php/footer.php'; ?>
<script src="js/cart.js"></script>

</body>
</html> 