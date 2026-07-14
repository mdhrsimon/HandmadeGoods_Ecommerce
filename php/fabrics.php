<?php
session_start();
include '../php/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fabric Products | Handcrafted Goods</title>

  <link rel="stylesheet" href="../css/shop.css">
  <link rel="stylesheet" href="../css/style.css?v=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<?php include '../php/header.php'; ?>

<!-- Page Header -->
<section class="shop-header">
  <h1>Fabric Products</h1>
  <p>Beautiful handcrafted fabric items made by skilled artisans.</p>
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
        <option value="../php/ceramics">Ceramics</option>
        <option value="../php/wooden">Wooden products</option>
        <option value="../php/fabrics" selected>Fabrics</option>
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
  <h2>Fabric Products</h2>
  <p>Discover unique fabric creations crafted with love and tradition.</p>

  <!-- ⚠ SAME ID & STRUCTURE AS SHOP PAGE -->
  <div class="product-grid" id="best-sellers">

<?php
$sql = "SELECT * FROM products WHERE category = 'fabrics'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
?>
   <div class="product-card" data-id="<?= $row['id']; ?>" data-price="<?= $row['price']; ?>">

      <a href="sproduct.php?id=<?= $row['id']; ?>" class="product-image-link">
        <img src="<?= htmlspecialchars($row['image']); ?>"
             alt="<?= htmlspecialchars($row['name']); ?>">
      </a>

      <p class="product-name"><?= htmlspecialchars($row['name']); ?></p>
      <h4>Rs<?= number_format($row['price'], 2); ?></h4>

      <button class="add-to-cart">Add to Cart</button>
    </div>
<?php
  }
} else {
  echo "<p>No fabric products available.</p>";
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
/* Category redirect */
document.querySelector('.category-dropdown').addEventListener('change', function () {
  if (this.value) {
    window.location.href = this.value +'.php';
  }
});

/* Sorting – EXACT same logic as shop page */
const productGrid = document.getElementById('best-sellers');
const productCards = Array.from(productGrid.querySelectorAll('.product-card'));
const originalProducts = [...productCards];

document.querySelector('.sort-dropdown').addEventListener('change', function () {
  let sorted;

  if (this.value === 'price-low-high') {
    sorted = [...originalProducts].sort((a, b) =>
      parseFloat(a.dataset.price) - parseFloat(b.dataset.price)
    );
  } else if (this.value === 'price-high-low') {
    sorted = [...originalProducts].sort((a, b) =>
      parseFloat(b.dataset.price) - parseFloat(a.dataset.price)
    );
  } else {
    sorted = [...originalProducts];
  }

  productGrid.innerHTML = '';
  sorted.forEach(card => productGrid.appendChild(card));
});
</script>

<script src="../js/cart.js"></script>

</body>
</html>
