<?php
// Header include
include('../php/header.php');

// Success flag
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Later you can insert into database here
    $success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Custom Orders | Handcrafted Goods</title>

  <!-- CSS -->
  <link rel="stylesheet" href="../css/style.css?v=1">
  <link rel="stylesheet" href="../css/custo.css?v=1">

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<section class="custom-order-hero">
  <div class="container">
    <h1>Custom Orders</h1>
    <p>Looking for something unique? Our artisans can create custom pieces tailored to your specifications.</p>
  </div>
</section>

<main class="container custom-order-form-container">

  <!-- ✅ SUCCESS MESSAGE -->
  <?php if ($success): ?>
    <div class="order-success">
      <i class="fa-solid fa-circle-check"></i>
      <h3>Order Submitted Successfully!</h3>
      <p>Thank you for your custom order. Our team will contact you soon.</p>
    </div>
  <?php endif; ?>

  <form class="custom-order-form" method="POST">

    <h2>Custom Order Form</h2>
    <p>Fill out the form below with details about your custom order request.</p>

    <fieldset>
      <legend>Personal Information</legend>

      <div class="form-row">
        <div class="form-group">
          <label>First Name</label>
          <input type="text" name="fname" required>
        </div>

        <div class="form-group">
          <label>Last Name</label>
          <input type="text" name="lname" required>
        </div>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>

      <div class="form-group">
        <label>Phone</label>
        <input type="tel" name="phone">
      </div>
    </fieldset>

    <fieldset>
      <legend>Product Information</legend>

      <div class="form-group">
        <label>Product Type</label>
        <select name="product_type" required>
          <option disabled selected>Select product type</option>
          <option>Wooden Art</option>
          <option>Ceramic</option>
          <option>Fabrics</option>
        </select>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" required></textarea>
      </div>

      <div class="form-group">
        <label>Budget</label>
        <select name="budget" required>
          <option disabled selected>Select budget</option>
          <option>Rs50 - Rs150</option>
          <option>Rs150 - Rs300</option>
          <option>Rs300 - Rs500</option>
          <option>Rs500+</option>
        </select>
      </div>
    </fieldset>

    <fieldset>
      <legend>Timeline</legend>
      <label><input type="radio" name="time" required> ASAP</label>
      <label><input type="radio" name="time"> 1 Month</label>
      <label><input type="radio" name="time"> 3 Months</label>
      <label><input type="radio" name="time"> No Rush</label>
    </fieldset>

    <button type="submit" class="submit-btn">
      Submit Custom Order
    </button>

  </form>
</main>

<?php include('../php/footer.php'); ?>

</body>
</html>
