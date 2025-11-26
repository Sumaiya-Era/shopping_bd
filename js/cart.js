$(function () {
  const container = $("#cart-items");
  const totalEl = $("#cart-total");

  
  function getCart() {
    return JSON.parse(localStorage.getItem("cart")) || [];
  }
  function saveCart(cart) {
    localStorage.setItem("cart", JSON.stringify(cart));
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
      });
      container.append(div);
    });

    totalEl.text("Total: ৳" + total.toFixed(2));
  }

  renderCart();
});
