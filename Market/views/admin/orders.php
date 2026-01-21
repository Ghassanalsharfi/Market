<?php
/**
 * Admin Orders
 * Single Page (Logic + View)
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';
require_once ROOT_PATH . '/app/middleware/auth.php';
require_once ROOT_PATH . '/app/middleware/admin.php';

requireAuth($pdo);
requireAdmin();

/* ===============================
   ACTIONS
================================ */
$action = $_POST['action'] ?? null;

/* ===== UPDATE ORDER STATUS ===== */
if ($action === 'update_status' && isset($_POST['order_id'], $_POST['status'])) {

    $orderId = (int)$_POST['order_id'];
    $status  = trim($_POST['status']);

    $pdo->beginTransaction();

    try {

        // عند القبول فقط نخصم الكمية
        if ($status === 'completed') {

            $items = $pdo->prepare("
                SELECT product_id, quantity
                FROM order_items
                WHERE order_id = ?
            ");
            $items->execute([$orderId]);

          if ($status === 'completed') {

    $pdo->prepare("
        UPDATE products p
        JOIN order_items oi ON oi.product_id = p.product_id
        SET
          p.product_quantity = p.product_quantity - oi.quantity,
          p.product_reserved = p.product_reserved - oi.quantity
        WHERE oi.order_id = ?
    ")->execute([$orderId]);
}

        }

        // تحديث حالة الطلب
        $pdo->prepare("
            UPDATE orders
            SET order_status = ?
            WHERE order_id = ?
        ")->execute([$status, $orderId]);

        $pdo->commit();
        header("Location: orders.php");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die($e->getMessage());
    }
}

/* ===============================
   FETCH ORDERS
================================ */
$orders = $pdo->query("
    SELECT
        o.*,
        u.user_name,
        u.user_email
    FROM orders o
    JOIN users u ON u.user_id = o.user_id
    ORDER BY o.order_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* ===============================
   PAGE BODY
================================ */
ob_start();

?>

<h2 class="fw-bold mb-4">📄 Orders</h2>

<?php foreach ($orders as $order): ?>

<div class="card mb-4">
  <div class="card-body">

    <!-- Order Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <strong>#<?= $order['order_id'] ?></strong><br>
        <?= htmlspecialchars($order['user_name']) ?><br>
        <small class="text-muted"><?= htmlspecialchars($order['user_email']) ?></small>
      </div>

      <div class="text-end">
        <strong>$<?= number_format($order['order_total'], 2) ?></strong><br>

        <?php if ($order['order_status'] === 'pending'): ?>
          <span class="badge bg-warning">Pending</span>
        <?php elseif ($order['order_status'] === 'completed'): ?>
          <span class="badge bg-success">completed</span>
        <?php elseif ($order['order_status'] === 'cancelled'): ?>
          <span class="badge bg-danger">Cancelled</span>
        <?php endif; ?>
      </div>
    </div>

    <!-- Order Items -->
    <table class="table table-sm mb-3">
      <thead>
        <tr>
          <th>Product</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $items = $pdo->prepare("
            SELECT
              p.product_name,
              oi.quantity,
              oi.product_price
            FROM order_items oi
            JOIN products p ON p.product_id = oi.product_id
            WHERE oi.order_id = ?
        ");
        $items->execute([$order['order_id']]);
        ?>

        <?php foreach ($items as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['product_name']) ?></td>
          <td><?= $item['quantity'] ?></td>
          <td>$<?= number_format($item['product_price'], 2) ?></td>
          <td>$<?= number_format($item['quantity'] * $item['product_price'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Actions -->
    <?php if ($order['order_status'] === 'pending'): ?>
      <form method="POST" class="d-flex gap-2">
        <input type="hidden" name="action" value="update_status">
        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">

        <button name="status" value="completed" class="btn btn-success btn-sm">
          complet
        </button>

        <button name="status" value="cancelled" class="btn btn-danger btn-sm">
          Cancel
        </button>
      </form>
    <?php else: ?>
      <em class="text-muted">No actions</em>
    <?php endif; ?>

  </div>
</div>

<?php endforeach; ?>

<?php
$pageBody  = ob_get_clean();
$pageTitle = 'Orders';

/* ===============================
   LOAD ADMIN LAYOUT
================================ */
require __DIR__ . '/layouts/layout.php';
