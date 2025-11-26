<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Checkout - SHOPPING_BD</title>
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
      <h2>Checkout</h2>
      <form id="checkout-form">
        <input type="text" id="name" placeholder="Your Name" required /><br />
        <input
          type="text"
          id="address"
          placeholder="Your Address"
          required
        /><br />
        <input
          type="text"
          id="phone"
          placeholder="Phone Number"
          required
        /><br />
        <button type="submit">Place Order</button>
      </form>
    </main>

    <script>
      $(function () {
        const cartCountEl = $("#cart-count");

        function getCart() {
          return JSON.parse(localStorage.getItem("cart")) || [];
        }
        function updateCartCount() {
          cartCountEl.text(getCart().length);
        }
        updateCartCount();

        $("#checkout-form").submit(function (e) {
          e.preventDefault();

          const cart = getCart();
          if (cart.length === 0) {
            alert("Your cart is empty!");
            return;
          }

          const order = {
            name: $("#name").val(),
            address: $("#address").val(),
            phone: $("#phone").val(),
            items: cart,
            total: cart.reduce((sum, item) => sum + parseFloat(item.price), 0),
          };

          // Send order to server
          $.ajax({
            url: "order_create.php",
            type: "POST",
            data: JSON.stringify(order),
            contentType: "application/json",
            success: function (res) {
              alert("Order placed successfully!");
              localStorage.removeItem("cart");
              updateCartCount();
              window.location.href = "thankyou.html";
            },
            error: function (err) {
              console.error(err);
              alert("There was an error placing your order.");
            },
          });
        });
      });
    </script>
  </body>
</html>
