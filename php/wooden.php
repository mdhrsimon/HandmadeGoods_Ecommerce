<?php
$conn = new mysqli("localhost", "root", "", "handmade_store");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM products WHERE category = 'wooden'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Wooden Products</title>

<link rel="stylesheet" href="../css/shop.css">
<link rel="stylesheet" href="../css/style.css?v=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
</head>

<body>

<?php include "../php/header.php"; ?>

<section class="shop-header">
    <h1>Wooden Products</h1>
    <p>Exquisite handcrafted wooden items crafted with care and precision.</p>
</section>

<section class="buttons">
<div class="shop-controls">
    <div class="left-controls">
        <button class="filter-btn"><i class="fa-solid fa-filter"></i> Filter</button>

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
<div class="product-grid" id="best-sellers">

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        ?>
        <div class="product-card"  data-id="<?= $row['id']; ?>"  data-price="<?= $row['price']; ?>">

            <img src="../img/<?= $row['image']; ?>" alt="<?= $row['name']; ?>"><br>
            <p><?= $row['name']; ?></p>
            <h4>Rs<?= $row['price']; ?></h4>
            <button class="add-to-cart">Add to Cart</button>
        </div>
        <?php
    }
} else {
    echo "<p>No wooden products found.</p>";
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


<?php $conn->close(); ?>
