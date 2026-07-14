const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('nav-menu');

hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('active');
  navMenu.classList.toggle('active');
});

/* Product details image swapping */
var mainImg = document.getElementById("mainImg");
var smallImg = document.getElementsByClassName("small-img");

if (mainImg && smallImg.length) {
  for (let i = 0; i < smallImg.length; i++) {
    smallImg[i].onclick = function() {
      mainImg.src = smallImg[i].src;
    }
  }
}

/*ceramics page*/

 document.addEventListener('DOMContentLoaded', () => {
  const productGrid = document.getElementById('best-sellers');
  if (productGrid) {
    const productCards = productGrid.querySelectorAll('.product-card');

    // Add data-price attributes from price text dynamically
    productCards.forEach(card => {
      const priceText = card.querySelector('h4')?.textContent.trim();
      if (priceText) {
        const price = parseFloat(priceText.replace(/[^0-9.]/g, ''));
        card.dataset.price = price;
      }
    });

    const originalProducts = Array.from(productCards);

    const sortDropdown = document.querySelector('.sort-dropdown');
    if (sortDropdown) {
      sortDropdown.addEventListener('change', function () {
        const sortValue = this.value;
        let sortedProducts;

        if (sortValue === 'price-low-high') {
          sortedProducts = [...originalProducts].sort((a, b) => a.dataset.price - b.dataset.price);
        } else if (sortValue === 'price-high-low') {
          sortedProducts = [...originalProducts].sort((a, b) => b.dataset.price - a.dataset.price);
        } else {
          // featured or default - original order
          sortedProducts = [...originalProducts];
        }

        productGrid.innerHTML = '';
        sortedProducts.forEach(product => productGrid.appendChild(product));
      });
    }
  }
});

/*search*/
document.addEventListener("DOMContentLoaded", function () {
  const searchIcon = document.querySelector(".fa-magnifying-glass");
  const searchBox = document.querySelector(".search-box");

  if (searchIcon && searchBox) {
    searchIcon.addEventListener("click", function () {
      const query = searchBox.value.trim();
      if (query) {
        // Redirect to a search page with the query
        window.location.href = `search.html?query=${encodeURIComponent(query)}`;
      } else {
        alert("Please enter a search term.");
      }
    });

    // Optional: Press Enter to search
    searchBox.addEventListener("keydown", function (e) {
      if (e.key === "Enter") {
        e.preventDefault(); // prevent form submission (if inside one)
        searchIcon.click(); // trigger the icon click
      }
    });
  }
});
/*buttons*/
document.querySelectorAll('.add-to-cart').forEach(button => {
  button.addEventListener('click', (e) => {
    e.stopPropagation();  // So it doesn't trigger the product-card onclick redirect

    const name = button.dataset.name;
    const image = button.dataset.image;
    const price = button.dataset.price;
    const quantity = button.dataset.quantity || 1;

    // Prepare data for POST
    const data = new URLSearchParams();
    data.append('product_name', name);
    data.append('product_image', image);
    data.append('price', price);
    data.append('quantity', quantity);

    fetch('add_to_cart.php', {
      method: 'POST',
      body: data,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(response => response.text())
    .then(result => {
      if (result.trim() === 'success') {
        alert('Added to cart!');
      } else {
        alert('Failed to add to cart: ' + result);
      }
    })
    .catch(() => alert('Error adding to cart.'));
  });
});
