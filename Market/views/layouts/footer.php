<!-- ================= Footer ================= -->
<footer class="main-footer mt-5">
  <div class="container py-5">
    <div class="row g-4">

      <!-- Brand -->
      <div class="col-lg-4 col-md-6">
        <h4 class="footer-brand">Market</h4>
        <p class="footer-desc">
          منصة <strong>Market</strong> تتيح لك شراء المنتجات من متاجر متعددة
          بكل سهولة وأمان، مع تجربة تسوق حديثة وسريعة.
        </p>
      </div>

      <!-- Links -->
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-title">روابط سريعة</h6>
        <ul class="footer-links">
          <li><a href="<?= BASE_URL ?>/public/index.php">الرئيسية</a></li>
          <li><a href="<?= BASE_URL ?>/public/products.php">المنتجات</a></li>
          <li><a href="<?= BASE_URL ?>/public/cart.php">السلة</a></li>
          <li><a href="<?= BASE_URL ?>/public/login.php">تسجيل الدخول</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-3 col-md-6">
        <h6 class="footer-title">تواصل معنا</h6>
        <ul class="footer-contact">
          <li><i class="fa-solid fa-location-dot"></i> اليمن</li>
          <li><i class="fa-solid fa-phone"></i> +967 700 000 000</li>
          <li><i class="fa-solid fa-envelope"></i> support@market.com</li>
        </ul>
      </div>

      <!-- Social -->
      <div class="col-lg-3 col-md-6">
        <h6 class="footer-title">تابعنا</h6>
        <div class="footer-social">
          <a href="https://facebook.com" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://wa.me/967700000000" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
          <a href="https://twitter.com" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
        </div>
      </div>

    </div>
  </div>

  <div class="footer-bottom text-center py-3">
    <small>© <?= date('Y') ?> Market. All rights reserved.</small>
  </div>
</footer>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.getElementById('sidebarOverlay');

  if (toggleBtn && sidebar && overlay) {
    toggleBtn.onclick = () => {
      sidebar.classList.toggle('show');
      overlay.classList.toggle('show');
    };
    overlay.onclick = () => {
      sidebar.classList.remove('show');
      overlay.classList.remove('show');
    };
  }
});
</script>

<style>
:root {
  --mx-green:#22c55e;
  --mx-blue:#3b82f6;
  --mx-dark:#0f172a;
  --mx-border:#e5e7eb;
  --mx-muted:#6b7280;
}

.main-footer {
  background:linear-gradient(180deg,#f9fafb,#fff);
  border-top:1px solid var(--mx-border);
}

.footer-brand {
  font-weight:900;
  font-size:24px;
  color:var(--mx-green);
}

.footer-brand span { color:var(--mx-blue); }

.footer-desc {
  font-size:14px;
  color:var(--mx-muted);
}

.footer-title {
  font-weight:700;
  margin-bottom:14px;
}

.footer-links,
.footer-contact {
  list-style:none;
  padding:0;
}

.footer-links a {
  color:var(--mx-muted);
  text-decoration:none;
}

.footer-links a:hover { color:var(--mx-blue); }

.footer-social a {
  width:38px;
  height:38px;
  border-radius:50%;
  border:1px solid var(--mx-border);
  display:inline-flex;
  align-items:center;
  justify-content:center;
  transition:.3s;
}

.footer-social a:hover {
  background:linear-gradient(135deg,var(--mx-green),var(--mx-blue));
  color:#fff;
}

.footer-bottom {
  border-top:1px solid var(--mx-border);
  font-size:13px;
}
</style>

</body>
</html>
