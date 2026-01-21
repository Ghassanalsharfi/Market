<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';

$isDashboard = str_starts_with(
  trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'),
  'views/'
);

$userName = $_SESSION['user_name'] ?? null;
$userRole = $_SESSION['user_role'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Market</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    :root {
      --mx-green: #22c55e;
      --mx-blue: #3b82f6;
      --mx-dark: #0f172a;
      --mx-dark-2: #111827;
      --mx-bg: #f8fafc;
      --mx-border: #e5e7eb;
      --mx-text: #0f172a;
      --mx-muted: #64748b;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--mx-bg);
      color: var(--mx-text);
    }

    .brand-logo {
      font-weight: 900;
      font-size: 22px;
      letter-spacing: -0.5px;
      text-decoration: none;
      color: var(--mx-green);
    }

    .brand-logo .x {
      color: var(--mx-blue);
    }

    .main-navbar {
      background: #ffffff;
      border-bottom: 1px solid var(--mx-border);
      padding: 14px 36px;
    }

    .nav-link {
      color: var(--mx-text);
      font-weight: 600;
      font-size: 14px;
      transition: .25s;
    }

    .nav-link:hover {
      color: var(--mx-green);
    }

    .nav-icon {
      font-size: 16px;
      color: var(--mx-text);
    }

    .nav-icon:hover {
      color: var(--mx-blue);
    }

    .btn-soft {
      border-radius: 999px;
      padding: 7px 18px;
      font-size: 13px;
      font-weight: 700;
    }

    .dashboard-topbar {
      background: #ffffff;
      border-bottom: 1px solid var(--mx-border);
    }

    .flash-box {
      max-width: 1100px;
    }
  </style>
</head>

<body>

  <?php if ($isDashboard): ?>

    <!-- ===== DASHBOARD TOPBAR (MOBILE) ===== -->
    <nav class="navbar dashboard-topbar d-md-none px-3">
      <button class="btn btn-outline-secondary" onclick="toggleSidebar()">
        <i class="fa-solid fa-bars"></i>
      </button>

      <span class="fw-bold">
        Market
      </span>

      <a href="<?= BASE_URL ?>/public/logout.php"
        class="btn btn-sm btn-outline-danger">
        <i class="fa-solid fa-right-from-bracket"></i>
      </a>
    </nav>

    <div class="dashboard-wrapper">

    <?php else: ?>

      <!-- ===== PUBLIC NAVBAR ===== -->
      <nav class="navbar navbar-expand-lg main-navbar">

        <a class="brand-logo" href="<?= BASE_URL ?>/public/index.php">
          Market
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
          <ul class="navbar-nav ms-auto align-items-center gap-3">

            <!-- Store -->
            <li class="nav-item">
              <a class="nav-link" href="<?= BASE_URL ?>/public/store.php">
                Store
              </a>
            </li>
   <!-- products -->
            <li class="nav-item">
              <a class="nav-link" href="<?= BASE_URL ?>/public/products.php">
                products
              </a>
            </li>
            <?php if ($userName): ?>

              <li class="nav-item text-muted small fw-semibold">
                <i class="fa-regular fa-user me-1"></i>
                <?= htmlspecialchars($userName) ?>
              </li>

              <li class="nav-item">
                <a class="nav-link nav-icon" href="<?= BASE_URL ?>/public/cart.php">
                  <i class="fa-solid fa-cart-shopping"></i>
                </a>
              </li>

              <?php if ($userRole === 'admin'): ?>
                <li class="nav-item">
                  <a class="btn btn-outline-dark btn-soft"
                    href="<?= BASE_URL ?>/views/admin/dashboard.php">
                    Admin Panel
                  </a>
                </li>
              <?php endif; ?>

              <li class="nav-item">
                <a class="btn btn-outline-danger btn-soft"
                  href="<?= BASE_URL ?>/public/logout.php">
                  Logout
                </a>
              </li>
              <li class="nav-item">
              <a href="<?= BASE_URL ?>/public/profile.php" class="nav-link">
  <i class="fa-solid fa-user"></i> Profile
</a>

              </li>

            <?php else: ?>

              <li class="nav-item">
                <a class="btn btn-outline-primary btn-soft"
                  href="<?= BASE_URL ?>/public/login.php">
                  Login
                </a>
              </li>

            <?php endif; ?>

          </ul>
        </div>
      </nav>

    <?php endif; ?>

    <!-- ===== FLASH ===== -->
    <?php if (isset($_SESSION['flash'])): ?>
      <div class="container mt-3 flash-box">
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show rounded-4">
          <?= $_SESSION['flash']['message'] ?>
          <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      </div>
    <?php
      unset($_SESSION['flash']);
    endif;
    ?>