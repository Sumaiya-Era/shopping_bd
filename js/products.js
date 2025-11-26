$(function(){
  const grid = $("#products-grid");

  function loadProducts(){
    apiRequest("products.php").done(products => {
      grid.empty();
      products.forEach(p => {
        const card = $(`
          <div class="product-card" data-category="${p.category}">
            <img src="${p.image}" alt="${p.name}" class="zoom-img">
            <h3>${p.name}</h3>
            <p>৳${p.price}</p>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        `);

        card.find("button").click(() => {
          let cart = getCart();
          cart.push(p);
          saveCart(cart);
          alert("Added to cart!");
        });

        grid.append(card);
      });
    });
  }

  loadProducts();
});
