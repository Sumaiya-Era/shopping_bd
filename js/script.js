
// =====================
// Common Functions
// =====================
function apiRequest(url, method = "GET", data = null) {
  return $.ajax({
    url: "api/" + url,
    method: method,
    contentType: "application/json",
    data: data ? JSON.stringify(data) : null
  });
}

function getCart() {
  return JSON.parse(localStorage.getItem("cart") || "[]");
}

function saveCart(cart) {
  localStorage.setItem("cart", JSON.stringify(cart));
}

// =====================
// DOM Ready
// =====================
$(function () {
  // =====================
  // Category Filter
  // =====================
  $(".category-card").click(function () {
    const category = $(this).data("category");
    if (category === "all") {
      window.location.href = "index.php";
    } else {
      window.location.href = "index.php?category=" + category;
    }
  });

  // =====================
  // Cart Management
  // =====================
  function renderCart() {
    const container = $("#cart-items");
    const totalEl = $("#cart-total");
    let cart = getCart();
    container.empty();
    let total = 0;

    cart.forEach((p, i) => {
      total += parseFloat(p.price);
    const item = $(`
  <div class="cart-item">
    <img src="${p.image}" width="40"  />
    <span>${p.name} - ৳${p.price}</span>
    <button data-index="${i}" class="remove-btn">Remove</button>
  </div>
`);

      item.find("button").click(() => {
        cart.splice(i, 1);
        saveCart(cart);
        renderCart();
      });
      container.append(item);
    });

    totalEl.text("Total: ৳" + total);
    $("#cart-count").text(cart.length);
  }

  renderCart();

  $(".add-to-cart").click(function () {
    const card = $(this).closest(".product-card");
    const product = {
      name: card.find("h3").text(),
      price: parseFloat(card.find("p").text().replace("৳", "").trim()),
      image: card.find("img").attr("src")
    };
    let cart = getCart();
    cart.push(product);
    saveCart(cart);
    renderCart();
    alert(product.name + " added to cart!");
  });

  // =====================
  // Checkout
  // =====================
  $("#checkout-form").on("submit", function (e) {
    e.preventDefault();
    let cart = getCart();

    if (cart.length === 0) {
      alert("Your cart is empty!");
      return;
    }

    const order = {
      name: $("#name").val(),
      address: $("#address").val(),
      phone: $("#phone").val(),
      items: cart
    };

    apiRequest("order_create.php", "POST", order).done(res => {
      localStorage.removeItem("cart");
      alert("Order placed successfully!");
      location.reload();
    }).fail(() => {
      alert("There was an error placing your order.");
    });
  });

  // =====================
  // Image Zoom (Modal)
  // =====================
  var modal = $("#imgModal");
  var modalImg = $("#fullImg");
  var caption = $("#caption");

  $(".zoom-img").click(function () {
    modal.show();
    modalImg.attr("src", $(this).attr("src"));
    caption.text($(this).attr("alt"));
  });

  $(".close").click(function () {
    modal.hide();
  });

  $(window).click(function (e) {
    if ($(e.target).is("#imgModal")) {
      modal.hide();
    }
  });

});