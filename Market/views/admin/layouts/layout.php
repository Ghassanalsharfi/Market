<?php

/**
 * Admin Unified Layout
 * صفحة واحدة فقط (Dashboard + Sidebar + Content)
 * يُمرَّر لها:
 *   $pageTitle (اختياري)
 *   $content   (مسار ملف المحتوى)
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title><?= $pageTitle ?? 'Admin Dashboard' ?> | Market</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- FontAwesome -->
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    :root {
      --mx-green: #22c55e;
      --mx-blue: #3b82f6;
      --mx-dark: #0f172a;
      --mx-dark-2: #111827;
      --mx-border: #1f2937;
      --mx-text: #e5e7eb;
      --mx-muted: #9ca3af;
    }

    body {
      background: #f8fafc;
      margin: 0;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    /* ===== Layout ===== */
    .dashboard-wrapper {
      display: flex;
      min-height: 100vh;
    }

    /* ===== Sidebar ===== */
    .sidebar {
      width: 260px;
      background: var(--mx-dark);
      color: #fff;
      padding: 20px 15px;
    }

    .sidebar h5 {
      color: #fff;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .sidebar a {
      color: var(--mx-text);
      text-decoration: none;
      display: flex;
      align-items: center;
      padding: 10px 14px;
      border-radius: 10px;
      margin-bottom: 6px;
      transition: background .25s, color .25s;
    }

    .sidebar a i {
      margin-right: 12px;
      width: 20px;
      color: var(--mx-muted);
    }

    .sidebar a:hover {
      background: var(--mx-dark-2);
      color: #fff;
    }

    .sidebar a:hover i {
      color: var(--mx-green);
    }

    .sidebar a.active {
      background: linear-gradient(135deg, var(--mx-blue), var(--mx-green));
      color: #fff;
      font-weight: 600;
    }

    .sidebar a.active i {
      color: #fff;
    }

    /* ===== Content ===== */
    .dashboard-content {
      flex: 1;
      padding: 32px;
    }

    /* ===== Footer ===== */
    .dashboard-footer {
      margin-top: 48px;
      padding-top: 16px;
      border-top: 1px solid #e5e7eb;
      font-size: 13px;
      color: #6b7280;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    /* ===== Mobile ===== */
    @media (max-width: 768px) {
      .dashboard-wrapper {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
      }

      .dashboard-content {
        padding: 20px;
      }

      .dashboard-footer {
        text-align: center;
        justify-content: center;
      }
    }
  </style>
</head>

<body>

  <div class="dashboard-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">
      <h5>Admin Panel</h5>

      <a href="dashboard.php" class="active">
        <i class="fa-solid fa-chart-line"></i> Dashboard
      </a>

      <a href="users.php">
        <i class="fa-solid fa-users"></i> Users
      </a>

      <a href="products.php">
        <i class="fa-solid fa-box"></i> Products
      </a>

      <a href="orders.php">
        <i class="fa-solid fa-cart-shopping"></i> Orders
      </a>
      <a href="<?= BASE_URL ?>/public/profile.php" class="nav-link">
        <i class="fa-solid fa-user"></i> Profile
      </a>

      <a href="<?= BASE_URL ?>/public/logout.php">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>

    </aside>

    <!-- Content -->
    <main class="dashboard-content">

      <?php if (isset($pageBody)) echo $pageBody; ?>


      <div class="dashboard-footer">
        <div><strong>MarketiX</strong></div>
        <div>© <?= date('Y') ?> Market — Admin Panel</div>
      </div>

    </main>

  </div>

</body>

</html>