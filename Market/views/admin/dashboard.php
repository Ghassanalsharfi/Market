<?php
/**
 * Admin Dashboard
 * Single Page (Logic + View)
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';
require_once ROOT_PATH . '/app/middleware/auth.php';
require_once ROOT_PATH . '/app/middleware/admin.php';

requireAuth($pdo);
requireAdmin();

/* ===============================
   STATISTICS
================================ */

// Users
$totalUsers = $pdo->query("
    SELECT COUNT(*) FROM users
")->fetchColumn();

// Products
$totalProducts = $pdo->query("
    SELECT COUNT(*) FROM products
")->fetchColumn();

// Orders
$totalOrders = $pdo->query("
    SELECT COUNT(*) FROM orders
")->fetchColumn();

// Pending Orders
$pendingOrders = $pdo->query("
    SELECT COUNT(*) FROM orders WHERE order_status = 'pending'
")->fetchColumn();

// Total Sales (completed Only)
$totalSales = $pdo->query("
    SELECT COALESCE(SUM(order_total),0)
    FROM orders
    WHERE order_status = 'completed'
")->fetchColumn();

/* ===============================
   RECENT ORDERS
================================ */
$recentOrders = $pdo->query("
    SELECT
        o.order_id,
        o.order_total,
        o.order_status,
        o.created_at,
        u.user_name
    FROM orders o
    JOIN users u ON u.user_id = o.user_id
    ORDER BY o.order_id DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

/* ===============================
   PAGE BODY
================================ */
ob_start();

?>

<h2 class="fw-bold mb-4">📊 Dashboard</h2>

<!-- STAT CARDS -->
<div class="row g-4 mb-5">

  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h6 class="text-muted">Users</h6>
      <h3 class="fw-bold"><?= $totalUsers ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h6 class="text-muted">Products</h6>
      <h3 class="fw-bold"><?= $totalProducts ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h6 class="text-muted">Orders</h6>
      <h3 class="fw-bold"><?= $totalOrders ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h6 class="text-muted">Pending Orders</h6>
      <h3 class="fw-bold text-warning"><?= $pendingOrders ?></h3>
    </div>
  </div>

</div>

<!-- SALES -->
<div class="card p-4 mb-5">
  <h5 class="fw-bold mb-2">💰 Total Sales</h5>
  <h3 class="fw-bold text-success">$<?= number_format($totalSales, 2) ?></h3>
</div>

<!-- RECENT ORDERS -->
<div class="card p-4">
  <h5 class="fw-bold mb-3">🧾 Recent Orders</h5>

  <table class="table align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>User</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>

    <?php foreach ($recentOrders as $order): ?>
      <tr>
        <td>#<?= $order['order_id'] ?></td>
        <td><?= htmlspecialchars($order['user_name']) ?></td>
        <td>$<?= number_format($order['order_total'], 2) ?></td>
        <td>
          <?php if ($order['order_status'] === 'pending'): ?>
            <span class="badge bg-warning">Pending</span>
          <?php elseif ($order['order_status'] === 'completed'): ?>
            <span class="badge bg-success">completed</span>
          <?php elseif ($order['order_status'] === 'cancelled'): ?>
            <span class="badge bg-danger">Cancelled</span>
          <?php endif; ?>
        </td>
        <td><?= date('Y-m-d', strtotime($order['created_at'])) ?></td>
      </tr>
    <?php endforeach; ?>

    </tbody>
  </table>
</div>

<?php
$pageBody  = ob_get_clean();
$pageTitle = 'Dashboard';

/* ===============================
   LOAD ADMIN LAYOUT
================================ */
require __DIR__ . '/layouts/layout.php';
