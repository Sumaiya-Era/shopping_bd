$(function () {
  function getCart() {
    return JSON.parse(localStorage.getItem("cart")) || [];
  }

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
      total: cart.reduce((sum, item) => sum + parseFloat(item.price), 0)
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
        window.location.href = "thankyou.html";
      },
      error: function (err) {
        console.error(err);
        alert("There was an error placing your order.");
      }
    });
  });
});
