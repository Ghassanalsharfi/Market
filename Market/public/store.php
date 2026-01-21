<?php
/**
 * Store Page – Overview (Market)
 */
require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';
require_once ROOT_PATH . '/app/middleware/auth.php';

requireAuth($pdo);

$isLoggedIn = isset($_SESSION['user_id']);
?>

<?php include ROOT_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">

  <!-- ================= Hero Section ================= -->
  <div class="p-5 rounded-4 shadow-sm mb-5"
       style="background: linear-gradient(135deg, #e6f9f0, #f4fbff);">
    <h1 class="fw-bold mb-3">Welcome to Market 🛒</h1>
    <p class="text-muted fs-5 mb-4">
      Your trusted place to discover quality products at the best prices.
      Browse, shop, and enjoy a smooth shopping experience.
    </p>

    <a href="<?= BASE_URL ?>/public/products.php"
       class="btn btn-success btn-lg px-5">
      Browse Products
    </a>
  </div>

  <!-- ================= About Store ================= -->
  <div class="row align-items-center mb-5">
    <div class="col-md-6 mb-3 mb-md-0">
      <h3 class="fw-bold mb-3">About Our Store</h3>
      <p class="text-muted">
        Market is an online store designed to provide customers with
        high-quality products, transparent pricing, and a simple shopping
        experience. We focus on reliability, clarity, and ease of use.
      </p>
      <p class="text-muted mb-0">
        Whether you are shopping for daily needs or special items, Market
        makes it easy and secure.
      </p>
    </div>

    <div class="col-md-6 text-center">
      <div class="p-4 border rounded-4 bg-light">
        <h5 class="fw-semibold mb-2">Why Choose Market?</h5>
        <ul class="list-unstyled text-muted mb-0">
          <li>✔ Simple & clean interface</li>
          <li>✔ Secure shopping process</li>
          <li>✔ Carefully selected products</li>
          <li>✔ Fast and easy checkout</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- ================= Services ================= -->
  <div class="mb-5">
    <h3 class="fw-bold text-center mb-4">Our Services</h3>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4">
          <div class="card-body text-center">
            <div class="fs-1 mb-3">🚚</div>
            <h5 class="fw-semibold">Fast Delivery</h5>
            <p class="text-muted small">
              We ensure quick processing and reliable delivery for all orders.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4">
          <div class="card-body text-center">
            <div class="fs-1 mb-3">🔒</div>
            <h5 class="fw-semibold">Secure Payments</h5>
            <p class="text-muted small">
              Your data and transactions are protected with secure systems.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4">
          <div class="card-body text-center">
            <div class="fs-1 mb-3">⭐</div>
            <h5 class="fw-semibold">Quality Products</h5>
            <p class="text-muted small">
              We focus on offering products that meet quality standards.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ================= Call To Action ================= -->
  <div class="text-center p-5 rounded-4 shadow-sm"
       style="background: #f8f9fa;">
    <h3 class="fw-bold mb-3">Ready to Start Shopping?</h3>
    <p class="text-muted mb-4">
      Explore our products and find what suits your needs.
    </p>

    <a href="<?= BASE_URL ?>/public/products.php"
       class="btn btn-success btn-lg px-5">
      Go to Products
    </a>
  </div>

</div>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
