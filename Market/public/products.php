<?php
/**
 * Products Page – Market
 * Single Store | Logic + View (Educational)
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';
require_once ROOT_PATH . '/app/middleware/auth.php';

requireAuth($pdo);

$isLoggedIn = isset($_SESSION['user_id']);

/* ===============================
   DATA – All Products
================================ */
$stmt = $pdo->query("
  SELECT 
    p.*,
    pi.image_path
  FROM products p
  LEFT JOIN product_images pi 
    ON pi.product_id = p.product_id 
    AND pi.is_main = 1
  WHERE p.product_status = 'active'
  ORDER BY p.product_id DESC
");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php include ROOT_PATH . '/views/layouts/header.php'; ?>

<style>
:root{
  --mx-primary:#3b82f6;
  --mx-green:#22c55e;
  --mx-muted:#64748b;
  --mx-border:#e5e7eb;
  --mx-bg:#f8fafc;
}

/* Page Hero */
.products-hero{
  background:linear-gradient(135deg,
    rgba(59,130,246,.08),
    rgba(34,197,94,.08));
  border-radius:24px;
  padding:40px 32px;
  margin-bottom:40px;
}

.products-hero h2{
  font-weight:900;
}

/* Product Card */
.product-card{
  border:1px solid var(--mx-border);
  border-radius:20px;
  background:#fff;
  overflow:hidden;
  transition:.25s;
  height:100%;
}

.product-card:hover{
  transform:translateY(-6px);
  box-shadow:0 18px 36px rgba(15,23,42,.12);
  border-color:var(--mx-primary);
}

/* Image */
.product-img{
  height:180px;
  background:var(--mx-bg);
  display:flex;
  align-items:center;
  justify-content:center;
}

.product-img img{
  width:100%;
  height:100%;
  object-fit:contain;
}

/* Body */
.product-body{padding:16px}
.product-name{font-weight:800;margin-bottom:6px}
.product-price{font-weight:900;color:var(--mx-green)}
.product-stock{font-size:13px;color:var(--mx-muted);margin-bottom:12px}

.btn-details{
  display:block;
  text-align:center;
  padding:9px;
  border-radius:12px;
  border:1px solid var(--mx-border);
  font-weight:700;
  margin-bottom:10px;
  text-decoration:none;
  color:#111827;
}

.btn-cart{
  width:100%;
  border-radius:12px;
  font-weight:800;
}
</style>

<!-- HERO -->
<div class="container pt-4">
  <div class="products-hero text-center">
    <h2>Products</h2>
    <p class="text-muted mb-0">
      Browse all available products in Market
    </p>
  </div>
</div>

<!-- PRODUCTS -->
<div class="container pb-5">

<div class="row g-4">

<?php if (empty($products)): ?>

  <div class="col-12">
    <div class="alert alert-warning rounded-4">
      No products available.
    </div>
  </div>

<?php else: ?>

<?php foreach ($products as $product): ?>
<?php
$available =
  (int)$product['product_quantity']
- (int)($product['product_reserved'] ?? 0);
?>

<div class="col-lg-3 col-md-4 col-sm-6">
  <div class="product-card">

    <!-- IMAGE -->
   <a href="<?= BASE_URL ?>/public/product.php?id=<?= (int)$product['product_id'] ?>">
  <div class="product-img">
    <?php if (!empty($product['image_path'])): ?>
      <img 
        src="<?= BASE_URL ?>/<?= htmlspecialchars($product['image_path']) ?>" 
        alt="<?= htmlspecialchars($product['product_name']) ?>">
    <?php else: ?>
      <span class="text-muted">No Image</span>
    <?php endif; ?>
  </div>
</a>


    <!-- BODY -->
    <div class="product-body">

      <div class="product-name">
        <?= htmlspecialchars($product['product_name']) ?>
      </div>

      <div class="product-price">
        $<?= number_format((float)$product['product_price'],2) ?>
      </div>

      <div class="product-stock">
        Available: <?= max(0,$available) ?>
      </div>

      <a href="<?= BASE_URL ?>/public/product.php?id=<?= (int)$product['product_id'] ?>"
         class="btn-details">
        🔍 View Details
      </a>

      <?php if ($available <= 0): ?>
        <button class="btn btn-secondary btn-cart" disabled>
          Out of Stock
        </button>
      <?php else: ?>
        <button class="btn btn-success btn-cart"
                onclick="addToCart(<?= (int)$product['product_id'] ?>)">
          🛒 Add to Cart
        </button>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php endforeach; ?>
<?php endif; ?>

</div>
</div>

<script>
function addToCart(productId){
  fetch('<?= BASE_URL ?>/public/api/cart/add.php',{
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify({product_id:productId})
  })
  .then(r=>r.json())
  .then(d=>alert(d.message ?? 'Added'));
}
</script>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
