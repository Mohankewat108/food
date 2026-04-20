<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Food Delivery Cart</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: sans-serif; padding: 1rem; background: #fff; color: #111; }
.app { display: grid; grid-template-columns: 1fr 340px; gap: 20px; min-height: 500px; }
@media (max-width: 700px) { .app { grid-template-columns: 1fr; } }
h2 { font-size: 16px; font-weight: 500; margin-bottom: 12px; }
.section-label { font-size: 12px; color: #888; margin-bottom: 8px; }
.food-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px; }
.food-card { background: #fff; border: 0.5px solid #ddd; border-radius: 12px; padding: 12px; cursor: pointer; transition: border-color 0.15s; }
.food-card:hover { border-color: #aaa; }
.food-emoji { font-size: 28px; margin-bottom: 6px; display: block; }
.food-name { font-size: 13px; font-weight: 500; margin-bottom: 2px; }
.food-rest { font-size: 11px; color: #888; margin-bottom: 6px; }
.food-price { font-size: 13px; color: #555; margin-bottom: 8px; }
.add-btn { width: 100%; font-size: 12px; padding: 5px 0; border: 0.5px solid #ccc; background: transparent; border-radius: 8px; cursor: pointer; }
.add-btn:hover { background: #f5f5f5; }
.cart-panel { background: #fff; border: 0.5px solid #ddd; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; gap: 12px; height: fit-content; position: sticky; top: 0; }
.cart-items { display: flex; flex-direction: column; gap: 8px; min-height: 60px; }
.cart-empty { font-size: 13px; color: #aaa; text-align: center; padding: 16px 0; }
.cart-item { display: flex; align-items: center; gap: 8px; font-size: 13px; }
.cart-item-name { flex: 1; }
.qty-ctrl { display: flex; align-items: center; gap: 4px; }
.qty-btn { width: 22px; height: 22px; border: 0.5px solid #ccc; background: transparent; border-radius: 4px; cursor: pointer; font-size: 14px; line-height: 1; display: flex; align-items: center; justify-content: center; }
.qty-btn:hover { background: #f5f5f5; }
.qty-num { font-size: 13px; min-width: 16px; text-align: center; }
.item-price { font-size: 12px; color: #888; min-width: 44px; text-align: right; }
.remove-btn { background: none; border: none; cursor: pointer; font-size: 14px; color: #aaa; padding: 0 2px; line-height: 1; }
.remove-btn:hover { color: #c0392b; }
.divider { border: none; border-top: 0.5px solid #ddd; }
.totals { font-size: 13px; display: flex; flex-direction: column; gap: 4px; }
.total-row { display: flex; justify-content: space-between; color: #555; }
.total-row.grand { font-weight: 500; font-size: 15px; color: #111; margin-top: 4px; }
.checkout-btn { width: 100%; padding: 10px; font-size: 14px; font-weight: 500; background: #111; color: #fff; border: none; border-radius: 8px; cursor: pointer; }
.checkout-btn:hover { opacity: 0.85; }
.checkout-btn:disabled { opacity: 0.35; cursor: not-allowed; }
.badge { display: inline-flex; align-items: center; justify-content: center; background: #E24B4A; color: #fff; font-size: 10px; font-weight: 500; border-radius: 99px; min-width: 16px; height: 16px; padding: 0 4px; margin-left: 4px; }
.success-msg { font-size: 13px; color: #1a7a4a; text-align: center; padding: 8px; background: #eafaf1; border-radius: 8px; }
</style>
</head>
<body>

<div class="app">
  <div>
    <p class="section-label">Menu</p>
    <div class="food-grid" id="food-grid"></div>
  </div>
  <div class="cart-panel">
    <h2>Cart <span class="badge" id="cart-badge" style="display:none"></span></h2>
    <div class="cart-items" id="cart-items">
      <p class="cart-empty">Your cart is empty</p>
    </div>
    <hr class="divider" id="cart-divider" style="display:none">
    <div class="totals" id="cart-totals" style="display:none">
      <div class="total-row"><span>Subtotal</span><span id="subtotal">$0.00</span></div>
      <div class="total-row"><span>Delivery fee</span><span>$1.99</span></div>
      <div class="total-row grand"><span>Total</span><span id="grand-total">$0.00</span></div>
    </div>
    <button class="checkout-btn" id="checkout-btn" disabled onclick="checkout()">Checkout</button>
    <div id="success-msg" style="display:none" class="success-msg">Order placed successfully!</div>
  </div>
</div>

<script>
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
    return `<div class="cart-item">
      <span class="cart-item-name">${f.name}</span>
      <div class="qty-ctrl">
        <button class="qty-btn" onclick="changeQty(${id}, -1)">−</button>
        <span class="qty-num">${qty}</span>
        <button class="qty-btn" onclick="changeQty(${id}, 1)">+</button>
      </div>
      <span class="item-price">$${(f.price * qty).toFixed(2)}</span>
      <button class="remove-btn" onclick="removeItem(${id})" title="Remove">✕</button>
    </div>`;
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
</script>

</body>
</html>