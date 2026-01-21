<?php
/**
 * Admin Products
 * Single Page (Logic + View)
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';
require_once ROOT_PATH . '/app/middleware/auth.php';
require_once ROOT_PATH . '/app/middleware/admin.php';

requireAuth($pdo);
requireAdmin();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ===============================
   CONFIG
================================ */
$uploadDir = ROOT_PATH . '/public/uploads/products/';
$uploadUrl = 'public/uploads/products/';

/* ===============================
   ACTION
================================ */
$action = $_POST['action'] ?? $_GET['action'] ?? null;
$editProduct   = null;
$productImages = [];

/* ===== ADD PRODUCT ===== */
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("
            INSERT INTO products
            (product_name, product_description, product_price, product_quantity, product_status)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $_POST['name'],
            $_POST['description'],
            $_POST['price'],
            $_POST['quantity'],
            $_POST['status']
        ]);

        $productId = $pdo->lastInsertId();
        $isMain = 1;

        foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
            if (!is_uploaded_file($tmp)) continue;

            $ext  = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
            $file = 'product_' . uniqid() . '.' . $ext;

            move_uploaded_file($tmp, $uploadDir . $file);

            $pdo->prepare("
                INSERT INTO product_images (product_id, image_path, is_main)
                VALUES (?, ?, ?)
            ")->execute([
                $productId,
                $uploadUrl . $file,
                $isMain
            ]);

            $isMain = 0;
        }

        $pdo->commit();
        header("Location: products.php");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die($e->getMessage());
    }
}

/* ===== UPDATE PRODUCT ===== */
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $pdo->prepare("
        UPDATE products SET
          product_name=?,
          product_description=?,
          product_price=?,
          product_quantity=?,
          product_status=?
        WHERE product_id=?
    ")->execute([
        $_POST['name'],
        $_POST['description'],
        $_POST['price'],
        $_POST['quantity'],
        $_POST['status'],
        $_POST['product_id']
    ]);

    header("Location: products.php");
    exit;
}

/* ===== ADD IMAGES (EDIT MODE) ===== */
if ($action === 'add_images' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $productId = (int)$_POST['product_id'];

    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM product_images
        WHERE product_id=? AND is_main=1
    ");
    $stmt->execute([$productId]);

    $isMain = $stmt->fetchColumn() == 0 ? 1 : 0;

    foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
        if (!is_uploaded_file($tmp)) continue;

        $ext  = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
        $file = 'product_' . uniqid() . '.' . $ext;

        move_uploaded_file($tmp, $uploadDir . $file);

        $pdo->prepare("
            INSERT INTO product_images (product_id, image_path, is_main)
            VALUES (?, ?, ?)
        ")->execute([
            $productId,
            $uploadUrl . $file,
            $isMain
        ]);

        $isMain = 0;
    }

    header("Location: products.php?action=edit&id=$productId");
    exit;
}

/* ===== DELETE PRODUCT ===== */
if ($action === 'delete' && isset($_GET['id'])) {

    $productId = (int)$_GET['id'];

    $pdo->beginTransaction();

    try {
        // 1️⃣ هل المنتج مرتبط بطلبات PENDING ؟ → ممنوع الحذف
        $pendingCheck = $pdo->prepare("
            SELECT COUNT(*) 
            FROM order_items oi
            JOIN orders o ON o.order_id = oi.order_id
            WHERE oi.product_id = ?
              AND o.order_status = 'pending'
        ");
        $pendingCheck->execute([$productId]);

        if ($pendingCheck->fetchColumn() > 0) {
            $pdo->rollBack();
            $_SESSION['alert'] = [
                'type' => 'danger',
                'msg'  => '❌ لا يمكن حذف المنتج لأنه مرتبط بطلب قيد التنفيذ (Pending)'
            ];
            header("Location: products.php");
            exit;
        }

        // 2️⃣ هل المنتج مرتبط بطلبات COMPLETED ؟ → ممنوع الحذف
        $completedCheck = $pdo->prepare("
            SELECT COUNT(*) 
            FROM order_items oi
            JOIN orders o ON o.order_id = oi.order_id
            WHERE oi.product_id = ?
              AND o.order_status = 'completed'
        ");
        $completedCheck->execute([$productId]);

        if ($completedCheck->fetchColumn() > 0) {
            $pdo->rollBack();
            $_SESSION['alert'] = [
                'type' => 'warning',
                'msg'  => '⚠️ لا يمكن حذف المنتج لأنه مستخدم في طلبات '
            ];
            header("Location: products.php");
            exit;
        }

        // 3️⃣ حذف order_items الخاصة بالطلبات CANCELLED فقط
        $deleteCancelledItems = $pdo->prepare("
            DELETE oi
            FROM order_items oi
            JOIN orders o ON o.order_id = oi.order_id
            WHERE oi.product_id = ?
              AND o.order_status = 'cancelled'
        ");
        $deleteCancelledItems->execute([$productId]);

        // 4️⃣ حذف صور المنتج
        $imgs = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id=?");
        $imgs->execute([$productId]);

        foreach ($imgs as $img) {
            $path = ROOT_PATH . '/' . $img['image_path'];
            if (file_exists($path)) unlink($path);
        }

        // 5️⃣ حذف المنتج
        $pdo->prepare("DELETE FROM products WHERE product_id=?")
            ->execute([$productId]);

        $pdo->commit();

        $_SESSION['alert'] = [
            'type' => 'success',
            'msg'  => '✅ تم حذف المنتج بنجاح)'
        ];

        header("Location: products.php");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}


/* ===== LOAD PRODUCT FOR EDIT ===== */
if ($action === 'edit' && isset($_GET['id'])) {

    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id=?");
    $stmt->execute([$_GET['id']]);
    $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($editProduct) {
        $imgs = $pdo->prepare("
            SELECT * FROM product_images
            WHERE product_id=?
            ORDER BY is_main DESC
        ");
        $imgs->execute([$editProduct['product_id']]);
        $productImages = $imgs->fetchAll(PDO::FETCH_ASSOC);
    }
}

/* ===== SET MAIN IMAGE ===== */
if ($action === 'set_main' && isset($_GET['image_id'], $_GET['product_id'])) {

    $pdo->beginTransaction();

    $pdo->prepare("UPDATE product_images SET is_main=0 WHERE product_id=?")
        ->execute([(int)$_GET['product_id']]);

    $pdo->prepare("UPDATE product_images SET is_main=1 WHERE image_id=?")
        ->execute([(int)$_GET['image_id']]);

    $pdo->commit();

    header("Location: products.php?action=edit&id=".(int)$_GET['product_id']);
    exit;
}

/* ===== DELETE IMAGE ===== */
if ($action === 'delete_image' && isset($_GET['image_id'], $_GET['product_id'])) {

    $stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE image_id=?");
    $stmt->execute([(int)$_GET['image_id']]);
    $img = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($img) {
        $path = ROOT_PATH . '/' . $img['image_path'];
        if (file_exists($path)) unlink($path);

        $pdo->prepare("DELETE FROM product_images WHERE image_id=?")
            ->execute([(int)$_GET['image_id']]);
    }

    header("Location: products.php?action=edit&id=".(int)$_GET['product_id']);
    exit;
}

/* ===============================
   FETCH PRODUCTS
================================ */
$products = $pdo->query("
    SELECT
      p.*,
      (SELECT image_path FROM product_images WHERE product_id=p.product_id AND is_main=1 LIMIT 1) AS main_image,
      (SELECT COUNT(*) FROM product_images WHERE product_id=p.product_id) AS images_count
    FROM products p
    ORDER BY p.product_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* ===============================
   PAGE BODY
================================ */
ob_start();
?>
<h2 class="fw-bold mb-4">📦 Products</h2>

<?php if (!empty($_SESSION['alert'])): ?>
<div class="alert alert-<?= $_SESSION['alert']['type'] ?> alert-dismissible fade show">
  <?= $_SESSION['alert']['msg'] ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['alert']); endif; ?>

<!-- ADD / EDIT FORM -->
<form method="POST" enctype="multipart/form-data" class="card p-4 mb-5">

  <input type="hidden" name="action" value="<?= $editProduct ? 'update' : 'add' ?>">
  <?php if ($editProduct): ?>
    <input type="hidden" name="product_id" value="<?= $editProduct['product_id'] ?>">
  <?php endif; ?>

  <div class="row g-3">
    <div class="col-md-6">
      <input
        name="name"
        class="form-control"
        placeholder="أدخل اسم المنتج"
        value="<?= htmlspecialchars($editProduct['product_name'] ?? '') ?>"
        required
      >
    </div>

    <div class="col-md-3">
      <input
        name="price"
        type="number"
        step="0.01"
        class="form-control"
        placeholder="أدخل سعر المنتج"
        value="<?= $editProduct['product_price'] ?? '' ?>"
        required
      >
    </div>

    <div class="col-md-3">
      <input
        name="quantity"
        type="number"
        class="form-control"
        placeholder="أدخل الكمية المتوفرة"
        value="<?= $editProduct['product_quantity'] ?? '' ?>"
        required
      >
    </div>

    <div class="col-12">
      <textarea
        name="description"
        class="form-control"
        placeholder="أدخل وصف المنتج"
      ><?= htmlspecialchars($editProduct['product_description'] ?? '') ?></textarea>
    </div>

    <div class="col-md-4">
      <select name="status" class="form-select">
        <option value="active" <?= ($editProduct['product_status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="hidden" <?= ($editProduct['product_status'] ?? '') === 'hidden' ? 'selected' : '' ?>>Hidden</option>
      </select>
    </div>

    <?php if (!$editProduct): ?>
    <div class="col-md-8">
      <input type="file" name="images[]" multiple required class="form-control">
    </div>
    <?php endif; ?>
  </div>

  <!-- ✅ زر الإرسال داخل الفورم -->
  <button type="submit" class="btn btn-success mt-3">
    <?= $editProduct ? 'Update Product' : 'Add Product' ?>
  </button>

</form>

<?php if ($editProduct): ?>
<!-- ADD IMAGES FORM -->
<form method="POST" enctype="multipart/form-data" class="card p-4 mb-5">
  <h5 class="fw-bold mb-3">🖼 Product Images</h5>

  <input type="hidden" name="action" value="add_images">
  <input type="hidden" name="product_id" value="<?= $editProduct['product_id'] ?>">

  <div class="row g-2 mb-3">
    <div class="col-md-9">
      <input type="file" name="images[]" multiple required class="form-control">
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-primary w-100">➕ Add Images</button>
    </div>
  </div>

  <div class="row g-3">
    <?php foreach ($productImages as $img): ?>
      <div class="col-md-3 text-center">
        <img src="<?= BASE_URL ?>/<?= $img['image_path'] ?>" class="img-fluid rounded mb-2" style="height:140px;object-fit:cover">

        <?php if ($img['is_main']): ?>
          <div class="badge bg-success mb-2">Main</div>
        <?php else: ?>
          <a href="?action=set_main&image_id=<?= $img['image_id'] ?>&product_id=<?= $editProduct['product_id'] ?>"
             class="btn btn-sm btn-outline-success w-100 mb-1">Make Main</a>
        <?php endif; ?>

        <a href="?action=delete_image&image_id=<?= $img['image_id'] ?>&product_id=<?= $editProduct['product_id'] ?>"
           class="btn btn-sm btn-outline-danger w-100"
           onclick="return confirm('Delete image?')">Delete</a>
      </div>
    <?php endforeach; ?>
  </div>
</form>
<?php endif; ?>

<table class="table align-middle">
<thead>
<tr>
  <th>Image</th>
  <th>Name</th>
  <th>Price</th>
  <th>Qty</th>
  <th>Status</th>
  <th>Imgs</th>
  <th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($products as $p): ?>
<tr>
  <td>
    <?php if ($p['main_image']): ?>
      <img src="<?= BASE_URL ?>/<?= $p['main_image'] ?>" style="width:60px;border-radius:8px">
    <?php endif; ?>
  </td>
  <td><?= htmlspecialchars($p['product_name']) ?></td>
  <td>$<?= number_format($p['product_price'], 2) ?></td>
  <td><?= $p['product_quantity'] ?></td>
  <td><?= $p['product_status'] ?></td>
  <td><?= $p['images_count'] ?></td>
  <td>
    <a href="?action=edit&id=<?= $p['product_id'] ?>" class="text-primary fw-bold">Edit</a> |
    <a href="?action=delete&id=<?= $p['product_id'] ?>"
       class="text-danger fw-bold"
       onclick="return confirm('Delete product?')">Delete</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php
$pageBody  = ob_get_clean();
$pageTitle = 'Products';
require __DIR__ . '/layouts/layout.php';
