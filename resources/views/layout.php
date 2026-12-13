<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>STEP CLEAN · Your Sneakers, Our Care</title>
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/img/favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(asset('assets/css/app.css')) ?>" rel="stylesheet">
  <script>
    try {
      if (sessionStorage.getItem('sc_loaded') === '1' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('sc-skip-loader');
      }
    } catch (e) {}
  </script>
  <noscript><style>#sc-loader{display:none!important}</style></noscript>
</head>
<body>

<div id="sc-loader" class="sc-loader" role="status" aria-live="polite" aria-label="Memuat halaman STEP CLEAN">
  <div class="sc-bubbles" aria-hidden="true">
    <span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span>
  </div>
  <div class="sc-ripples" aria-hidden="true">
    <span></span><span></span>
  </div>
  <div class="sc-loader-inner">
    <div class="sc-loader-ring" aria-hidden="true">
      <svg class="sc-loader-arc" viewBox="0 0 100 100" width="108" height="108">
        <circle class="arc-track" cx="50" cy="50" r="44"/>
        <circle class="arc-fill" cx="50" cy="50" r="44"/>
        <circle class="arc-inner" cx="50" cy="50" r="36"/>
      </svg>
      <div class="sc-loader-mark">
        <svg viewBox="0 0 64 64" width="44" height="44" aria-hidden="true">
          <path d="M16 41c4 3 14 4 28 2 4-.6 6-3 5-6-1-3-5-4-9-5-5-1.5-9-5-12-9l-3 3c-2.5 2.5-6 3.5-9 3v12z" fill="#ffffff"/>
          <path d="M14 43h36c1.5 0 2.5 1 2.5 2.5S51.5 48 50 48H14c-1.5 0-2.5-1-2.5-2.5S12.5 43 14 43z" fill="#2f7bff"/>
        </svg>
      </div>
    </div>
    <div class="sc-loader-brand">STEP<span>CLEAN</span></div>
    <p class="sc-loader-title">Preparing Your Fresh Steps...</p>
    <p class="sc-loader-sub">Your Sneakers, Our Care.</p>
    <div class="sc-loader-bar-wrap" aria-hidden="true">
      <div class="sc-loader-bar" id="sc-loader-bar"></div>
    </div>
    <div class="sc-loader-pct" id="sc-loader-pct">0%</div>
  </div>
</div>

<?php $curPage = $_GET['p'] ?? 'home'; ?>
<header>
  <nav class="sc-nav" id="nav" aria-label="Navigasi utama">
    <div class="container d-flex align-items-center justify-content-between gap-3">
      <a class="brand d-inline-flex align-items-center gap-2" href="<?= e(url('home')) ?>">
        <img src="<?= e(asset('assets/img/favicon.svg')) ?>" alt="" width="28" height="28" class="brand-icon">
        <span>STEP<span class="brand-accent">CLEAN</span></span>
      </a>

      <div class="links d-none d-lg-flex align-items-center gap-4">
        <a href="<?= e(url('home')) ?>" class="<?= $curPage === 'home' ? 'is-active' : '' ?>">Beranda</a>
        <a href="<?= e(url('services')) ?>" class="<?= $curPage === 'services' ? 'is-active' : '' ?>">Layanan &amp; Harga</a>
        <a href="<?= e(url('track')) ?>" class="<?= $curPage === 'track' ? 'is-active' : '' ?>">Lacak Pesanan</a>
        <a href="<?= e(url('contact')) ?>" class="<?= $curPage === 'contact' ? 'is-active' : '' ?>">Kontak &amp; FAQ</a>
      </div>

      <div class="d-flex align-items-center gap-2">
        <a class="btn btn-sc d-none d-sm-inline-flex align-items-center justify-content-center" href="<?= e(url('booking')) ?>">Booking Sekarang</a>
        <button type="button" class="sc-burger d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Buka menu navigasi">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <line x1="4" y1="7" x2="20" y2="7"/>
            <line x1="4" y1="12" x2="20" y2="12"/>
            <line x1="4" y1="17" x2="20" y2="17"/>
          </svg>
        </button>
      </div>
    </div>
  </nav>

  <div class="offcanvas offcanvas-end sc-offcanvas" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel">
    <div class="offcanvas-header border-bottom">
      <span class="brand d-inline-flex align-items-center gap-2" id="mobileNavLabel">
        <img src="<?= e(asset('assets/img/favicon.svg')) ?>" alt="" width="24" height="24">
        <span>STEP<span class="brand-accent">CLEAN</span></span>
      </span>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
      <div class="sc-mobile-links d-flex flex-column gap-1">
        <a href="<?= e(url('home')) ?>" class="<?= $curPage === 'home' ? 'is-active' : '' ?>">Beranda</a>
        <a href="<?= e(url('services')) ?>" class="<?= $curPage === 'services' ? 'is-active' : '' ?>">Layanan &amp; Harga</a>
        <a href="<?= e(url('track')) ?>" class="<?= $curPage === 'track' ? 'is-active' : '' ?>">Lacak Pesanan</a>
        <a href="<?= e(url('contact')) ?>" class="<?= $curPage === 'contact' ? 'is-active' : '' ?>">Kontak &amp; FAQ</a>
      </div>
      <div class="pt-4 border-top">
        <a class="btn btn-sc w-100 py-2" href="<?= e(url('booking')) ?>">Booking Sekarang</a>
        <p class="small muted text-center mt-2 mb-0">Your Sneakers, Our Care.</p>
      </div>
    </div>
  </div>
</header>

<?php if ($f = flash()): ?>
  <div class="toast-sc <?= e($f[1]) ?>" role="status" aria-live="polite">
    <span><?= e($f[0]) ?></span>
    <button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>
  </div>
<?php endif ?>

<main><?= $content ?></main>

<footer class="sc-foot">
  <div class="container">
    <div class="row g-4 align-items-start pb-4 border-bottom border-white border-opacity-10">
      <div class="col-lg-5">
        <div class="brand text-white mb-2">STEP<span class="brand-accent">CLEAN</span></div>
        <p class="foot-desc mb-0">Perawatan sepatu profesional dengan estimasi pengerjaan transparan, pelacakan status langsung, serta opsi jemput dan antar.</p>
      </div>
      <div class="col-6 col-lg-3">
        <div class="foot-heading">Menu Utama</div>
        <ul class="foot-links">
          <li><a href="<?= e(url('home')) ?>">Beranda</a></li>
          <li><a href="<?= e(url('services')) ?>">Layanan &amp; Harga</a></li>
          <li><a href="<?= e(url('booking')) ?>">Booking Online</a></li>
          <li><a href="<?= e(url('track')) ?>">Lacak Pesanan</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-4">
        <div class="foot-heading">Bantuan &amp; Admin</div>
        <ul class="foot-links">
          <li><a href="<?= e(url('contact')) ?>">Kontak &amp; FAQ</a></li>
          <li><a href="<?= e(url('admin-login')) ?>">Portal Admin</a></li>
        </ul>
      </div>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 small foot-bottom">
      <div>&copy; <?= date('Y') ?> STEP CLEAN. Your Sneakers, Our Care.</div>
      <div>Pembayaran di toko atau saat serah terima</div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
</body>
</html>
