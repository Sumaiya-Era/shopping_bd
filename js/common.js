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
