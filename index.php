<?php
session_start();
include("config.php");

// Get category & search
$category = isset($_GET['category']) ? $_GET['category'] : '';
$search   = isset($_GET['search']) ? $_GET['search'] : '';

// Build SQL query
$sql = "SELECT * FROM products WHERE 1";
if ($category && $category !== "all") {
    $sql .= " AND category='" . mysqli_real_escape_string($conn, $category) . "'";
}
if ($search) {
    $sql .= " AND name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SHOPPING_BD</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="script.js"></script>
</head>

<body>

<!-- Header with cart -->
<header>
  <h1>SHOPPING_BD</h1>
  <nav>
  <a href="index.php">🏠︎</a>
  <a href="cart.php">🛒 (<span id="cart-count">0</span>)</a>

  <?php if (isset($_SESSION['username'])): ?>
    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
    <a href="logout.php">⏻</a>
  <?php else: ?>
    <a href="login.php">👤</a>
  <?php endif; ?>
</nav>

  <p>Created by Sumaiya_2103148</p>
</header>


<!-- Cover Photo -->
<div class="cover">
  <img src="images/cover.jpg" alt="Cover Photo">
  <div class="cover-text">
    <h1>Welcome to SHOPPING_BD</h1>
    <p>Where Style Meets Simplicity</p>
  </div>
</div>

<!-- Search Bar -->
<div class="search-bar">
  <form method="GET" action="index.php">
    <input type="text" name="search" placeholder="Search products..." 
      value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">🔎</button>
  </form>
</div>

<!-- Category Cards -->
<div class="categories">
  <h2>Shop by Category</h2>
  <div class="category-grid">
    <div class="category-card" data-category="all">
      <img src="images/all.jpg" alt="All Products">
      <h3>All Products</h3>
    </div>
    <div class="category-card" data-category="Saree">
      <img src="images/saree_cover.jpg" alt="Saree">
      <h3>Saree</h3>
    </div>
    <div class="category-card" data-category="Kurti">
      <img src="images/kurti_cover.jpg" alt="Kurti">
      <h3>Kurti</h3>
    </div>
    <div class="category-card" data-category="Panjabi">
      <img src="images/panjabi_cover.jpg" alt="Panjabi">
      <h3>Panjabi</h3>
    </div>
    <div class="category-card" data-category="T-shirt">
      <img src="images/tshirt_cover.jpg" alt="T-shirt">
      <h3>T-shirt</h3>
    </div>
    <div class="category-card" data-category="Accessories">
      <img src="images/accessories_cover.jpg" alt="Accessories">
      <h3>Accessories</h3>
    </div>
  </div>
</div>

<!-- Products -->
<div class="products">
  <h2 id="product-title">
    <?php 
      if ($search) {
        echo "Search results for: <em>" . htmlspecialchars($search) . "</em>";
      } elseif ($category && $category !== "all") {
        echo ucfirst($category);
      } else {
        echo "All Products";
      }
    ?>
  </h2>
  <div id="products-grid">
   <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <div class="product-card" data-id="<?php echo $row['id']; ?>">
        <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="zoom-img" />

        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p>৳<?php echo $row['price']; ?></p>
        <button class="add-to-cart">Add to Cart</button>
      </div>
    <?php } ?>
  </div>
</div>

<!-- Image Modal -->
<div id="imgModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="fullImg">
  <div id="caption"></div>
</div>

<!-- Scripts -->
<script >
$(function() {
  // Cart functions
  function getCart() {
    return JSON.parse(localStorage.getItem("cart")) || [];
  }
  function saveCart(cart) {
    localStorage.setItem("cart", JSON.stringify(cart));
  }
  function updateCartCount() {
    $("#cart-count").text(getCart().length);
  }

  updateCartCount();

  // Add to Cart
  $('.add-to-cart').click(function() {
    const card = $(this).closest('.product-card');
    const product = {
      id: card.data("id"),
      name: card.find('h3').text(),
      price: parseFloat(card.find('p').text().replace('৳', '').trim()),

      image: card.find('img').attr('src')
    };

    const cart = getCart();
    cart.push(product);
    saveCart(cart);
    updateCartCount();

    alert(product.name + " added to cart!");
  });

    // Category filtering
  $('.category-card').click(function() {
    const cat = $(this).data('category');
    if (cat === 'all') {
      window.location.href = 'index.php';
    } else {
      window.location.href = 'index.php?category=' + cat;
    }
  });

  // Login handler (AJAX)
  $("#login-form").submit(function(e){
    e.preventDefault();
    $.post("login.php", $(this).serialize(), function(res){
      if(res.success){
        location.reload(); // refresh page to show welcome + logout
      } else {
        $("#login-message").text(res.message).css("color","red");
      }
    }, "json");
  });
});
</script>


<!-- Footer -->
<footer>
  <div class="footer-top">
    <div class="footer-row">
      <h3 class="footer-title">
        HANDCRAFTED ETHNIC LUXURY CLOTHING INSPIRED BY BENGALI NOSTALGIA AND MYTHOLOGY
      </h3>
    </div>

    <div class="footer-row links-row">
      <div class="footer-col">
        <h4>About Us</h4>
        <ul>
          <li><a href="#">Brand Profile</a></li>
          <li><a href="#">Outlet Location</a></li>
          <li><a href="#">Contact Us</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Policies</h4>
        <ul>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms & Conditions</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Policies</h4>
        <ul>
          <li><a href="#">Shipping Policy</a></li>
          <li><a href="#">Exchange Policy</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-row social-row">
      <h4>FOLLOW US FOR LATEST UPDATES</h4>
      <div class="social-icons">
        <a href="#" class="social-icon">ⓕ</a>
        <a href="#" class="social-icon">🌐</a>
        <a href="#" class="social-icon">▶️</a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 - All Right Reserved | Designed & Developed By Team RUET_CSE | 
      <a href="#">Privacy Policy & Cookies</a> | <a href="#">Terms & Conditions</a>
    </p>
  </div>
</footer>


</div>
</body>
</html>
