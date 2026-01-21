<?php
/**
 * Market – Home Page
 * Single Store (Educational Version)
 * Logic + View in one file
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userRole  = $_SESSION['user_role'] ?? null;

/* ===============================
   Latest Products (Simple)
================================ */
$stmt = $pdo->prepare("
  SELECT 
    p.product_id,
    p.product_name,
    p.product_price,
    pi.image_path AS product_image
  FROM products p
  LEFT JOIN product_images pi
    ON pi.product_id = p.product_id
   AND pi.is_main = 1
  WHERE p.product_status = 'active'
  ORDER BY p.product_id DESC
  LIMIT 8
");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include ROOT_PATH . '/views/layouts/header.php'; ?>

<style>
/* ===============================
   Market Home UI
================================ */

.hero-section {
  background: linear-gradient(135deg,
      rgba(59,130,246,.05),
      rgba(34,197,94,.05));
}

.hero-section h1 {
  font-weight: 900;
}

.btn-primary-custom {
  background: linear-gradient(135deg, #3b82f6, #22c55e);
  border: none;
  color: #fff;
  font-weight: 700;
  padding: 10px 22px;
  border-radius: 12px;
}

.btn-primary-custom:hover {
  opacity: .9;
}

.card {
  border-radius: 18px;
  border: 1px solid #e5e7eb;
  overflow: hidden;
  transition: transform .25s ease, box-shadow .25s ease, border-color .25s;
  background: #ffffff;
}

.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 32px rgba(15, 23, 42, .1);
  border-color: #3b82f6;
}

.card-img-top {
  height: 180px;
  object-fit: cover;
  background: #f8fafc;
}

.card-body h6 {
  color: #0f172a;
}
</style>

<!-- ===============================
     HERO
================================ -->
<section class="py-5 hero-section text-center">
  <div class="container">
    <h1 class="fw-bold mb-3">Welcome to Market</h1>
    <p class="text-muted fs-5 mb-4">
      Simple educational online store to browse products and add them to cart
    </p>

    <?php if (!$isLoggedIn): ?>
      <a href="<?= BASE_URL ?>/public/register.php" class="btn btn-primary-custom me-2">
        Create Account
      </a>
      <a href="<?= BASE_URL ?>/public/login.php" class="btn btn-outline-dark">
        Login
      </a>
    <?php else: ?>

      <?php if ($userRole === 'admin'): ?>
        <a href="<?= BASE_URL ?>/views/admin/dashboard.php" class="btn btn-primary-custom">
          Admin Dashboard
        </a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/public/cart.php" class="btn btn-outline-dark">
          My Cart
        </a>
      <?php endif; ?>

    <?php endif; ?>
  </div>
</section>

<!-- ===============================
     PRODUCTS
================================ -->
<section class="container py-5">
  <h3 class="fw-bold mb-4 section-title">Latest Products</h3>

  <div class="row g-4">

    <?php if (empty($products)): ?>
      <div class="col-12">
        <div class="alert alert-warning rounded-4">
          No products available.
        </div>
      </div>
    <?php endif; ?>

    <?php foreach ($products as $p): ?>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm">

          <?php if ($p['product_image']): ?>
            <a href="<?= BASE_URL ?>/public/product.php?id=<?= (int)$p['product_id'] ?>">
              <img src="<?= BASE_URL ?>/<?= htmlspecialchars($p['product_image']) ?>"
                   class="card-img-top">
            </a>
          <?php endif; ?>

          <div class="card-body text-center">
            <h6 class="fw-bold mb-1">
              <?= htmlspecialchars($p['product_name']) ?>
            </h6>

            <p class="text-success fw-bold mb-0">
              $<?= number_format($p['product_price'], 2) ?>
            </p>
          </div>

        </div>
      </div>
    <?php endforeach; ?>

  </div>
</section>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
