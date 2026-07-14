<?php
session_start();
include 'db.php';   // ceramics.php is already inside /php folder
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ceramic Products | Handcrafted Goods</title>

  <link rel="stylesheet" href="../css/shop.css">
  <link rel="stylesheet" href="../css/style.css?v=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<?php include 'header.php'; ?>

<!-- Page Header -->
<section class="shop-header">
  <h1>Ceramic Products</h1>
  <p>Beautifully handcrafted ceramic items from local artisans.</p>
</section>

<!-- Controls -->
<section class="buttons">
  <div class="shop-controls">
    <div class="left-controls">
      <button class="filter-btn">
        <i class="fa-solid fa-filter"></i> Filter
      </button>

      <select class="category-dropdown">
        <option value="">Category</option>
        <option value="../php/ceramics" selected>Ceramics</option>
        <option value="../php/wooden">Wooden Products</option>
        <option value="../php/fabrics">Fabrics</option>
      </select>
    </div>

    <div class="right-controls">
      <select class="sort-dropdown">
        <option value="featured">Sort by: Featured</option>
        <option value="price-low-high">Price: Low to High</option>
        <option value="price-high-low">Price: High to Low</option>
      </select>
    </div>
  </div>
</section>

<!-- Products -->
<section class="best-sellers">
  <h2>Ceramic Products</h2>
  <p>Discover our handcrafted ceramic collection.</p>

  <div class="product-grid" id="best-sellers">

<?php
$sql = "SELECT * FROM products WHERE category = 'ceramics'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
?>
   <div class="product-card"
     data-id="<?= $row['id']; ?>"
     data-price="<?= $row['price']; ?>">

      <img src="<?= htmlspecialchars($row['image']); ?>" 
           alt="<?= htmlspecialchars($row['name']); ?>">

      <p><?= htmlspecialchars($row['name']); ?></p>
      <h4>Rs<?= number_format($row['price'], 2); ?></h4>

      <button class="add-to-cart">
        Add to Cart
      </button>
    </div>
<?php
  }
} else {
  echo "<p>No ceramic products available.</p>";
}
?>

  </div>
</section>

<!-- Footer -->
<?php include '../php/footer.php'; ?>

<div class="copyright">
  <p>© 2025 Handcrafted Goods. All Rights Reserved.</p>
</div>

<!-- Scripts -->
<script>
document.querySelector('.category-dropdown').addEventListener('change', function () {
  if (this.value) {
    window.location.href = this.value + '.php';
  }
});

/* Sorting */
const productGrid = document.getElementById('best-sellers');
const cards = Array.from(productGrid.querySelectorAll('.product-card'));
const originalCards = [...cards];

document.querySelector('.sort-dropdown').addEventListener('change', function () {
  let sorted;

  if (this.value === 'price-low-high') {
    sorted = [...cards].sort((a, b) => a.dataset.price - b.dataset.price);
  } else if (this.value === 'price-high-low') {
    sorted = [...cards].sort((a, b) => b.dataset.price - a.dataset.price);
  } else {
    sorted = originalCards;
  }

  productGrid.innerHTML = '';
  sorted.forEach(card => productGrid.appendChild(card));
});
</script>

<script src="../js/cart.js"></script>

</body>
</html>
