<?php
/**
 * Checkout Page (Single File)
 * - Logic + Validation + DB + View
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';
require_once ROOT_PATH . '/app/middleware/auth.php';

requireAuth($pdo);

/* ===============================
   CART CHECK
================================ */
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

/* ===============================
   USER DATA
================================ */
$stmt = $pdo->prepare("
    SELECT user_name, user_email
    FROM users
    WHERE user_id = ?
    LIMIT 1
");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die('User not found');
}

/* ===============================
   CALCULATE TOTAL
================================ */
$total = 0;
foreach ($cart as $item) {
    $total += $item['product_price'] * $item['quantity'];
}

/* ===============================
   HANDLE ORDER
================================ */
$errors = [];
$orderPlaced = false;

$old = [
    'full_name'   => $user['user_name'],
    'email'       => $user['user_email'],
    'address'     => '',
    'phone'       => '',
    'order_notes' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $notes    = trim($_POST['order_notes'] ?? '');

    $old = [
        'full_name'   => htmlspecialchars($fullName),
        'email'       => htmlspecialchars($email),
        'address'     => htmlspecialchars($address),
        'phone'       => htmlspecialchars($phone),
        'order_notes' => htmlspecialchars($notes)
    ];

    /* ===============================
       VALIDATION
    ================================ */

    // الاسم
    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    } elseif (str_word_count($fullName) < 2) {
        $errors[] = 'Please enter your full name (first & last name).';
    }

    // الإيميل
    if ($email !== $user['user_email']) {
        $errors[] = 'Email must match your account email.';
    }

    // العنوان
    if ($address === '') {
        $errors[] = 'Delivery address is required.';
    } elseif (strlen($address) < 6) {
        $errors[] = 'Address must be at least 6 characters.';
    }

    // رقم الهاتف
    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    } elseif (!preg_match('/^(77|78|73|71)[0-9]{7}$/', $phone)) {
        $errors[] = 'Phone number must start with 77, 78, 73, or 71 and be 9 digits.';
    }

    /* ===============================
       PROCESS ORDER
    ================================ */
    if (empty($errors)) {

        try {
            $pdo->beginTransaction();

            $checkStock = $pdo->prepare("
                SELECT product_quantity, product_reserved
                FROM products
                WHERE product_id = ?
                FOR UPDATE
            ");

            $reserveStock = $pdo->prepare("
                UPDATE products
                SET product_reserved = product_reserved + ?
                WHERE product_id = ?
            ");

            foreach ($cart as $item) {

                $checkStock->execute([$item['product_id']]);
                $product = $checkStock->fetch(PDO::FETCH_ASSOC);

                if (!$product) {
                    throw new Exception("Product not found.");
                }

                $available =
                    (int)$product['product_quantity']
                    - (int)$product['product_reserved'];

                if ($item['quantity'] > $available) {
                    throw new Exception(
                        "Not enough stock for {$item['product_name']}"
                    );
                }

                $reserveStock->execute([
                    $item['quantity'],
                    $item['product_id']
                ]);
            }

            // إنشاء الطلب
            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    user_id, order_total, order_status,
                    order_name, order_email,
                    order_address, order_phone, order_notes
                )
                VALUES (?, ?, 'pending', ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $_SESSION['user_id'],
                $total,
                $fullName,
                $email,
                $address,
                $phone,
                $notes ?: null
            ]);

            $orderId = $pdo->lastInsertId();

            // عناصر الطلب
            $itemStmt = $pdo->prepare("
                INSERT INTO order_items
                (order_id, product_id, quantity, product_price)
                VALUES (?, ?, ?, ?)
            ");

            foreach ($cart as $item) {
                $itemStmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['quantity'],
                    $item['product_price']
                ]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);
            $orderPlaced = true;

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = $e->getMessage();
        }
    }
}
?>

<?php include ROOT_PATH . '/views/layouts/header.php'; ?>

<div class="checkout-page">
<div class="container py-5">

<h2 class="checkout-title mb-4">✅ Checkout</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger rounded-4">
    <ul class="mb-0">
      <?php foreach ($errors as $err): ?>
        <li><?= htmlspecialchars($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<?php if ($orderPlaced): ?>

<div class="checkout-card text-center" style="max-width:520px;margin:auto;">
  <h4 class="fw-bold mb-2">🎉 Order Placed Successfully</h4>
  <p class="text-muted mb-4">
    Your order is pending confirmation.
  </p>
  <a href="<?= BASE_URL ?>/public/products.php"
     class="btn btn-success px-5 rounded-pill fw-bold">
    Continue Shopping
  </a>
</div>

<?php else: ?>

<div class="row g-4">

<!-- SHIPPING -->
<div class="col-lg-6">
<form method="POST" class="checkout-card">

<h5 class="mb-3">📦 Shipping Information</h5>

<input name="full_name"
       class="form-control mb-3"
       value="<?= $old['full_name'] ?>" required>

<input name="email"
       type="email"
       class="form-control mb-3"
       value="<?= $old['email'] ?>" readonly>

<input name="address"
       class="form-control mb-3"
       value="<?= $old['address'] ?>"
       placeholder="Delivery Address" required>

<input name="phone"
       class="form-control mb-3"
       value="<?= $old['phone'] ?>"
       placeholder="Phone Number (77xxxxxxx)"
       required>

<textarea name="order_notes"
          class="form-control mb-4"
          rows="3"
          placeholder="Order notes (optional)"><?= $old['order_notes'] ?></textarea>

<button class="btn btn-success w-100 place-btn">
  Place Order
</button>

</form>
</div>

<!-- SUMMARY -->
<div class="col-lg-6">
<div class="checkout-card">

<h5 class="mb-3">🧾 Order Summary</h5>

<?php foreach ($cart as $item): ?>
  <div class="d-flex justify-content-between mb-2">
    <span><?= htmlspecialchars($item['product_name']) ?> × <?= $item['quantity'] ?></span>
    <strong>$<?= number_format($item['product_price'] * $item['quantity'],2) ?></strong>
  </div>
<?php endforeach; ?>

<hr>

<div class="d-flex justify-content-between fs-5 fw-bold">
  <span>Total</span>
  <span class="text-success">$<?= number_format($total,2) ?></span>
</div>

</div>
</div>

</div>
<?php endif; ?>

</div>
</div>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>
