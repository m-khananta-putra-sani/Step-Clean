<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin · STEP CLEAN</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/img/favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(asset('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body class="adm">

<?php
$loggedIn = !empty($_SESSION['uid']);
$cur = $_GET['p'] ?? 'admin';
$navItems = [
  ['admin', 'Dashboard'],
  ['admin-orders', 'Pesanan'],
  ['admin-services', 'Layanan & Harga'],
  ['admin-messages', 'Pesan Kontak'],
];
?>

<?php if ($loggedIn): ?>
  <header class="adm-topbar d-lg-none">
    <a class="brand d-inline-flex align-items-center gap-2 text-white" href="<?= e(url('admin')) ?>">
      <img src="<?= e(asset('assets/img/favicon.svg')) ?>" alt="" width="24" height="24">
      <span>STEP<span class="brand-accent">CLEAN</span></span>
    </a>
    <button type="button" class="adm-burger" data-bs-toggle="offcanvas" data-bs-target="#admNav" aria-controls="admNav" aria-label="Buka menu admin">
      <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <line x1="4" y1="7" x2="20" y2="7"/>
        <line x1="4" y1="12" x2="20" y2="12"/>
        <line x1="4" y1="17" x2="20" y2="17"/>
      </svg>
    </button>
  </header>

  <aside class="side d-none d-lg-flex" aria-label="Menu Admin">
    <a class="brand d-inline-flex align-items-center gap-2" href="<?= e(url('admin')) ?>">
      <img src="<?= e(asset('assets/img/favicon.svg')) ?>" alt="" width="26" height="26">
      <span>STEP<span class="brand-accent">CLEAN</span></span>
    </a>
    <div class="side-user">Masuk sebagai <b><?= e($_SESSION['uname'] ?? 'Admin') ?></b></div>
    <nav class="side-links">
      <?php foreach ($navItems as [$route, $label]): ?>
        <a href="<?= e(url($route)) ?>" class="<?= ($cur === $route || ($route === 'admin-orders' && $cur === 'admin-order')) ? 'is-active' : '' ?>"><?= e($label) ?></a>
      <?php endforeach ?>
    </nav>
    <div class="side-foot mt-auto">
      <a href="<?= e(url('home')) ?>" target="_blank" rel="noopener">Lihat Situs</a>
      <a href="<?= e(url('admin-logout')) ?>" class="side-logout">Logout</a>
    </div>
  </aside>

  <div class="offcanvas offcanvas-start adm-offcanvas" tabindex="-1" id="admNav" aria-labelledby="admNavLabel">
    <div class="offcanvas-header border-bottom border-white border-opacity-10">
      <span class="brand text-white" id="admNavLabel">STEP<span class="brand-accent">CLEAN</span></span>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <div class="side-user mb-3">Masuk sebagai <b><?= e($_SESSION['uname'] ?? 'Admin') ?></b></div>
      <nav class="side-links">
        <?php foreach ($navItems as [$route, $label]): ?>
          <a href="<?= e(url($route)) ?>" class="<?= ($cur === $route || ($route === 'admin-orders' && $cur === 'admin-order')) ? 'is-active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach ?>
      </nav>
      <div class="side-foot mt-auto pt-3 border-top border-white border-opacity-10">
        <a href="<?= e(url('home')) ?>" target="_blank" rel="noopener">Lihat Situs</a>
        <a href="<?= e(url('admin-logout')) ?>" class="side-logout">Logout</a>
      </div>
    </div>
  </div>
<?php endif ?>

<main class="<?= $loggedIn ? 'adm-main' : '' ?>">
  <?php if ($f = flash()): ?>
    <div class="toast-sc <?= e($f[1]) ?>" role="status" aria-live="polite">
      <span><?= e($f[0]) ?></span>
      <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
    </div>
  <?php endif ?>

  <?= $content ?>
</main>

<div class="modal fade" id="scConfirmModal" tabindex="-1" aria-labelledby="scConfirmTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-0 pb-0">
        <h2 class="modal-title h5 fw-bold" id="scConfirmTitle">Konfirmasi Tindakan</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" id="scConfirmMsg">Apakah Anda yakin ingin melanjutkan tindakan ini?</div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-danger btn-sm" id="scConfirmOk">Ya, Lanjutkan</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</body>
</html>
