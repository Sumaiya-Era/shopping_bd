<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Your Cart - SHOPPING_BD</title>
    <link rel="stylesheet" href="css/style.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  </head>
  <body>
    <header>
      <h1>SHOPPING_BD</h1>
      <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart (<span id="cart-count">0</span>)</a>
      </nav>
    </header>

    <main>
      <h2>Your Cart</h2>
      <div id="cart-items"></div>
      <h3 id="cart-total"></h3>
      <a href="checkout.php"
        ><button id="checkout-btn">Proceed to Checkout</button></a
      >
    </main>

    <script>
      $(function () {
        const container = $("#cart-items");
        const totalEl = $("#cart-total");
        const cartCountEl = $("#cart-count");

        function getCart() {
          return JSON.parse(localStorage.getItem("cart")) || [];
        }
        function saveCart(cart) {
          localStorage.setItem("cart", JSON.stringify(cart));
        }
        function updateCartCount() {
          cartCountEl.text(getCart().length);
        }

        function renderCart() {
          const cart = getCart();
          container.empty();
          let total = 0;

          if (cart.length === 0) {
            container.html("<p>Your cart is empty.</p>");
            totalEl.text("");
            return;
          }

          cart.forEach((item, i) => {
            total += parseFloat(item.price);
            const div = $(`
        <div class="cart-item">
          <img src="${item.image}" alt="${item.name}" width="50">
          <span>${item.name}</span>
          <span>৳ ${item.price.toFixed(2)}</span>
          <button data-index="${i}">Remove</button>
        </div>
      `);
            div.find("button").click(() => {
              cart.splice(i, 1);
              saveCart(cart);
              renderCart();
              updateCartCount();
            });
            container.append(div);
          });

          totalEl.text("Total: ৳" + total.toFixed(2));
          updateCartCount();
        }

        renderCart();
      });
    </script>
  </body>
</html>
