<?php
session_start();
include '../php/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Handcrafted Goods</title>

  <link rel="stylesheet" href="../css/shop.css">
  <link rel="stylesheet" href="../css/style.css?v=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<?php include '../php/header.php'; ?>

<section class="shop-header">
  <h1>Shop All Products</h1>
  <p>Browse our collection of unique handcrafted items made by skilled artisans.</p>
</section><br>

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
  <h2>All Category Products</h2>
  <p>
    Discover our most popular products that customers can't get enough of!
  </p>

  <div class="product-grid" id="best-sellers">

<?php
$sql = "SELECT id, name, price, image FROM products ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) :
?>
    <div class="product-card"
         data-id="<?= $row['id']; ?>"
         data-name="<?= htmlspecialchars($row['name']); ?>"
         data-price="<?= $row['price']; ?>"
         data-image="<?= htmlspecialchars($row['image']); ?>">

      <a href="sproduct.php?id=<?= $row['id']; ?>" class="product-image-link">
        <img src="../img/<?= htmlspecialchars($row['image']); ?>"  alt="<?= htmlspecialchars($row['name']); ?>">
      </a>

      <p class="product-name"><?= htmlspecialchars($row['name']); ?></p>
      <h4>Rs<?= number_format($row['price'], 2); ?></h4>
      <button class="add-to-cart">Add to Cart</button>
    </div>
<?php endwhile; ?>

  </div>
</section>

<br><br>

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

const productGrid = document.getElementById('best-sellers');
const productCards = Array.from(productGrid.querySelectorAll('.product-card'));
const originalProducts = [...productCards];

document.querySelector('.sort-dropdown').addEventListener('change', function () {
  let sortedProducts;
  const value = this.value;

  if (value === 'price-low-high') {
    sortedProducts = [...originalProducts].sort(
      (a, b) => parseFloat(a.dataset.price) - parseFloat(b.dataset.price)
    );
  } else if (value === 'price-high-low') {
    sortedProducts = [...originalProducts].sort(
      (a, b) => parseFloat(b.dataset.price) - parseFloat(a.dataset.price)
    );
  } else {
    sortedProducts = [...originalProducts];
  }

  productGrid.innerHTML = '';
  sortedProducts.forEach(p => productGrid.appendChild(p));
});
</script>

<script src="../js/cart.js"></script>

</body>
</html>
