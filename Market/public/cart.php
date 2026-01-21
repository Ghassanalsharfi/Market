<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';

/* ===============================
   CART LOGIC (Merged Controller)
================================ */
$cart = $_SESSION['cart'] ?? [];
$total = 0;
$totalItems = 0;

foreach ($cart as $item) {
    $subtotal = $item['product_price'] * $item['quantity'];
    $total += $subtotal;
    $totalItems += $item['quantity'];
}
?>

<?php include ROOT_PATH . '/views/layouts/header.php'; ?>

<style>
/* ===== Cart Styles ===== */
.cart-page { background:#f8fafc; }
.cart-title { font-weight:900; }
.cart-item {
  background:#fff;
  border-radius:20px;
  padding:22px;
  border:1px solid #e5e7eb;
}
.price { color:#22c55e; font-weight:800; }
.qty-box { display:flex; gap:10px; margin-top:6px; }
.qty-btn {
  width:36px;height:36px;border-radius:50%;
  border:2px solid #3b82f6;background:none;
  font-weight:900;color:#3b82f6;
}
.qty-update {
  background:#22c55e;color:#fff;
  border:none;border-radius:10px;
  padding:6px 16px;font-weight:700;
}
.remove-btn {
  border:none;background:none;
  color:#ef4444;font-size:14px;
}
.summary-box {
  background:#fff;border-radius:22px;
  padding:26px;border:1px solid #e5e7eb;
}
.summary-total {
  font-size:20px;font-weight:900;color:#22c55e;
}
</style>

<div class="cart-page">
<div class="container py-5">

<h2 class="cart-title mb-4">🛒 Shopping Cart</h2>

<?php if (empty($cart)): ?>
  <div class="text-center bg-white p-5 rounded-4 border">
    <h4>Your cart is empty</h4>
    <a href="<?= BASE_URL ?>/public/products.php"
       class="btn btn-success mt-3 rounded-pill">
      Browse Products
    </a>
  </div>
<?php else: ?>

<div class="row g-4">

<!-- ITEMS -->
<div class="col-lg-8">
<?php foreach ($cart as $item):
  $subtotal = $item['product_price'] * $item['quantity'];
?>
<div class="cart-item mb-3">
  <div class="d-flex justify-content-between flex-wrap gap-4">

    <div>
      <div class="fw-bold"><?= htmlspecialchars($item['product_name']) ?></div>
      <div class="price">$<?= number_format($item['product_price'],2) ?></div>

      <div class="qty-box">
        <button class="qty-btn"
          onclick="updateQty(<?= $item['product_id'] ?>,'decrease')">−</button>

        <input type="number" min="1"
          id="qty-<?= $item['product_id'] ?>"
          value="<?= $item['quantity'] ?>"
          class="form-control form-control-sm" style="width:80px">

        <button class="qty-btn"
          onclick="updateQty(<?= $item['product_id'] ?>,'increase')">+</button>

        <button class="qty-update"
          onclick="applyQty(
            <?= $item['product_id'] ?>,
            document.getElementById('qty-<?= $item['product_id'] ?>').value
          )">
          Update
        </button>
      </div>
    </div>

    <div class="text-end">
      <div class="fw-bold mb-2">
        $<?= number_format($subtotal,2) ?>
      </div>
      <button class="remove-btn"
        onclick="removeItem(<?= $item['product_id'] ?>)">
        🗑 Remove
      </button>
    </div>

  </div>
</div>
<?php endforeach; ?>
</div>

<!-- SUMMARY -->
<div class="col-lg-4">
  <div class="summary-box">
    <h5 class="mb-3">Order Summary</h5>
    <p>Items: <?= $totalItems ?></p>
    <p class="summary-total">
      Total: $<?= number_format($total,2) ?>
    </p>
    <a href="<?= BASE_URL ?>/public/checkout.php"
       class="btn btn-success w-100 rounded-pill fw-bold">
      Checkout
    </a>
  </div>
</div>

</div>
<?php endif; ?>

</div>
</div>

<script>
function updateQty(id, action) {
  fetch('<?= BASE_URL ?>/public/api/cart/update.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify({product_id:id,action})
  }).then(()=>location.reload());
}

function applyQty(id, qty) {
  fetch('<?= BASE_URL ?>/public/api/cart/update.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify({product_id:id,quantity:qty})
  }).then(()=>location.reload());
}

function removeItem(id) {
  fetch('<?= BASE_URL ?>/public/api/cart/remove.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify({product_id:id})
  }).then(()=>location.reload());
}
</script>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
