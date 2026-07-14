function updateQuantity(cartItemId, newQuantity) {
  if (newQuantity < 1) {
    alert('Quantity cannot be less than 1.');
    return;
  }
  fetch('update_cart.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + encodeURIComponent(cartItemId) + '&quantity=' + encodeURIComponent(newQuantity)
  })
  .then(response => response.text())
  .then(data => {
    if (data.trim() === 'success') {
      location.reload();
    } else {
      alert('❌ Failed to update quantity: ' + data);
    }
  })
  .catch(() => alert('⚠️ Something went wrong.'));
}

function removeCartItem(cartItemId) {
  if (!confirm('Are you sure you want to remove this item?')) return;

  fetch('remove_cart_item.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'id=' + encodeURIComponent(cartItemId)
  })
  .then(response => response.text())
  .then(data => {
    if (data.trim() === 'success') {
      location.reload();
    } else {
      alert('❌ Failed to remove item: ' + data);
    }
  })
  .catch(() => alert('⚠️ Something went wrong.'));
}

function confirmLogout(e) {
  e.preventDefault();
  if (confirm("Are you sure you want to logout?")) {
    window.location.href = '../php/logout.php';
  }
}

document.addEventListener("DOMContentLoaded", () => {
  // ✅ Handle "Add to Cart" buttons (no forms needed)
  const buttons = document.querySelectorAll(".add-to-cart");

  buttons.forEach(btn => {
    btn.addEventListener("click", function () {
      const card = this.closest(".product-card");
      const product_id = card.dataset.id;
      const quantity = 1; // default = 1

      let formData = new FormData();
      formData.append("product_id", product_id);
      formData.append("quantity", quantity);

      fetch("../php/add_to_cart.php", {
        method: "POST",
        body: formData
      })
      .then(res => res.text())
      .then(data => {
        console.log("Server Response:", data);
        if (data.trim() === "success") {
          alert("✅ Item added to cart!");
        } else if (data.trim() === "not_logged_in") {
          alert("⚠️ Please login first.");
          window.location.href = "../php/login.php";
        } else {
          alert("❌ Error: " + data);
        }
      })
      .catch(err => console.error("Fetch Error:", err));
    });
  });
});
