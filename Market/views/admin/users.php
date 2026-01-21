<?php

/**
 * Admin Users Management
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
$action = $_POST['action'] ?? $_GET['action'] ?? null;

/* ===== CHANGE STATUS ===== */
if ($action === 'toggle_status' && isset($_POST['user_id'])) {

  $userId = (int)$_POST['user_id'];

  // 🔒 منع حظر الأدمن (Backend Guard)
  $check = $pdo->prepare("
        SELECT user_role FROM users WHERE user_id = ?
    ");
  $check->execute([$userId]);

  if ($check->fetchColumn() === 'admin') {
    $_SESSION['alert'] = [
      'type' => 'danger',
      'msg'  => '❌ لا يمكن حظر حساب أدمن'
    ];
    header("Location: users.php");
    exit;
  }

  $pdo->prepare("
        UPDATE users
        SET user_status = IF(user_status='active','blocked','active')
        WHERE user_id = ?
    ")->execute([$userId]);

  header("Location: users.php");
  exit;
}

/* ===== CHANGE ROLE ===== */
if ($action === 'change_role' && isset($_POST['user_id'], $_POST['role'])) {

  $userId = (int)$_POST['user_id'];
  $role   = $_POST['role'];

  $pdo->prepare("
        UPDATE users
        SET user_role = ?
        WHERE user_id = ?
    ")->execute([$role, $userId]);

  header("Location: users.php");
  exit;
}

/* ===============================
   FETCH USERS
================================ */
$users = $pdo->query("
    SELECT
        user_id,
        user_name,
        user_email,
        user_role,
        user_status,
        created_at
    FROM users
    ORDER BY user_id DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* ===============================
   PAGE BODY
================================ */
ob_start();
?>

<h2 class="fw-bold mb-4">👤 Users</h2>

<?php if (!empty($_SESSION['alert'])): ?>
  <div class="alert alert-<?= $_SESSION['alert']['type'] ?> alert-dismissible fade show">
    <?= $_SESSION['alert']['msg'] ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php unset($_SESSION['alert']);
endif; ?>

<div class="card p-4">
  <table class="table align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>

      <?php foreach ($users as $u): ?>
        <tr>
          <td>#<?= $u['user_id'] ?></td>
          <td><?= htmlspecialchars($u['user_name']) ?></td>
          <td><?= htmlspecialchars($u['user_email']) ?></td>

          <td>
            <span class="badge bg-secondary">
              <?= ucfirst($u['user_role']) ?>
            </span>
          </td>

          <td>
            <?php if ($u['user_status'] === 'active'): ?>
              <span class="badge bg-success">Active</span>
            <?php else: ?>
              <span class="badge bg-danger">Blocked</span>
            <?php endif; ?>
          </td>

          <td><?= date('Y-m-d', strtotime($u['created_at'])) ?></td>

          <td>

            <!-- CHANGE ROLE -->
            <form method="POST" class="d-inline">
              <input type="hidden" name="action" value="change_role">
              <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
              <select name="role"
                class="form-select form-select-sm d-inline w-auto"
                onchange="this.form.submit()"
                <?= $u['user_role'] === 'admin' ? 'disabled' : '' ?>>
                <option value="user" <?= $u['user_role'] === 'user' ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $u['user_role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
              </select>
            </form>

            <!-- TOGGLE STATUS -->
            <?php if ($u['user_role'] === 'admin'): ?>

              <button class="btn btn-sm btn-secondary" disabled
                title="لا يمكن حظر حساب أدمن">
                Block
              </button>

            <?php else: ?>

              <form method="POST" class="d-inline">
                <input type="hidden" name="action" value="toggle_status">
                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                <button class="btn btn-sm <?= $u['user_status'] === 'active' ? 'btn-danger' : 'btn-success' ?>"
                  onclick="return confirm('Are you sure?')">
                  <?= $u['user_status'] === 'active' ? 'Block' : 'Activate' ?>
                </button>
              </form>

            <?php endif; ?>

          </td>
        </tr>
      <?php endforeach; ?>

    </tbody>
  </table>
</div>

<?php
$pageBody  = ob_get_clean();
$pageTitle = 'Users';

/* ===============================
   LOAD ADMIN LAYOUT
================================ */
require __DIR__ . '/layouts/layout.php';
