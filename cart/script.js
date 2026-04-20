const foods = [
  { id: 1, name: 'Veg Momo',      price: 5.99, rest: 'Khaja Ghar',      emoji: '🥟' },
  { id: 2, name: 'Buff Chowmein', price: 7.49, rest: 'Khaja Ghar',      emoji: '🍜' },
  { id: 3, name: 'Pizza',         price: 9.99, rest: 'Himalayan Spice', emoji: '🍕' },
  { id: 4, name: 'Pasta',         price: 8.50, rest: 'Himalayan Spice', emoji: '🍝' },
  { id: 5, name: 'Momo',          price: 6.99, rest: 'Khaja Ghar',      emoji: '🥟' },
  { id: 6, name: 'Chowmein',      price: 7.49, rest: 'Khaja Ghar',      emoji: '🍜' },
  { id: 7, name: 'Dal Bhat',      price: 8.50, rest: 'Khaja Ghar',      emoji: '🍛' },
  { id: 8, name: 'Burger',        price: 9.99, rest: 'Himalayan Spice', emoji: '🍔' },
  { id: 9, name: 'Cheese Pizza',  price: 8.50, rest: 'Himalayan Spice', emoji: '🍕' },
];

let cart = {};

function renderMenu() {
  const grid = document.getElementById('food-grid');

  grid.innerHTML = foods.map(f => `
    <div class="food-card">
      <span class="food-emoji">${f.emoji}</span>
      <div class="food-name">${f.name}</div>
      <div class="food-rest">${f.rest}</div>
      <div class="food-price">$${f.price.toFixed(2)}</div>
      <button class="add-btn" onclick="addToCart(${f.id})">+ Add to cart</button>
    </div>
  `).join('');
}

function addToCart(id) {
  cart[id] = (cart[id] || 0) + 1;
  renderCart();
}

function changeQty(id, delta) {
  cart[id] = (cart[id] || 0) + delta;
  if (cart[id] <= 0) delete cart[id];
  renderCart();
}

function removeItem(id) {
  delete cart[id];
  renderCart();
}

function renderCart() {
  const items = Object.entries(cart);
  const container = document.getElementById('cart-items');
  const badge = document.getElementById('cart-badge');
  const divider = document.getElementById('cart-divider');
  const totalsEl = document.getElementById('cart-totals');
  const btn = document.getElementById('checkout-btn');

  const total = items.reduce((s, [id, qty]) => {
    const f = foods.find(x => x.id == id);
    return s + f.price * qty;
  }, 0);

  const count = items.reduce((s, [, qty]) => s + qty, 0);

  if (items.length === 0) {
    container.innerHTML = '<p class="cart-empty">Your cart is empty</p>';
    badge.style.display = 'none';
    divider.style.display = 'none';
    totalsEl.style.display = 'none';
    btn.disabled = true;
    return;
  }

  badge.textContent = count;
  badge.style.display = 'inline-flex';
  divider.style.display = '';
  totalsEl.style.display = '';
  btn.disabled = false;

  container.innerHTML = items.map(([id, qty]) => {
    const f = foods.find(x => x.id == id);

    return `
      <div class="cart-item">
        <span class="cart-item-name">${f.name}</span>
        <div class="qty-ctrl">
          <button class="qty-btn" onclick="changeQty(${id}, -1)">−</button>
          <span class="qty-num">${qty}</span>
          <button class="qty-btn" onclick="changeQty(${id}, 1)">+</button>
        </div>
        <span class="item-price">$${(f.price * qty).toFixed(2)}</span>
        <button class="remove-btn" onclick="removeItem(${id})">✕</button>
      </div>
    `;
  }).join('');

  document.getElementById('subtotal').textContent = '$' + total.toFixed(2);
  document.getElementById('grand-total').textContent = '$' + (total + 1.99).toFixed(2);
}

function checkout() {
  cart = {};
  renderCart();

  const msg = document.getElementById('success-msg');
  const btn = document.getElementById('checkout-btn');

  msg.style.display = '';
  btn.style.display = 'none';

  setTimeout(() => {
    msg.style.display = 'none';
    btn.style.display = '';
  }, 3000);
}

renderMenu();