<div class="login">
  <form method="post" action="<?= e(url('admin-login')) ?>" class="card-sc">
    <div class="d-flex align-items-center gap-2 mb-1">
      <img src="<?= e(asset('assets/img/favicon.svg')) ?>" alt="" width="28" height="28">
      <span class="brand">STEP<span class="brand-accent">CLEAN</span></span>
    </div>
    <p class="small muted mb-4">Masuk ke panel administrasi</p>

    <?= csrf() ?>
    <div class="mb-3">
      <label for="adm-user" class="form-label fw-medium">Username</label>
      <input id="adm-user" class="form-control" name="username" placeholder="Username admin" required autofocus autocomplete="username">
    </div>
    <div class="mb-4">
      <label for="adm-pass" class="form-label fw-medium">Password</label>
      <input id="adm-pass" type="password" class="form-control" name="password" placeholder="Password" required autocomplete="current-password">
    </div>
    <button type="submit" class="btn btn-sc w-100 mb-3">Masuk ke Dashboard</button>
    <div class="text-center">
      <a href="<?= e(url('home')) ?>" class="small muted text-decoration-none">Kembali ke halaman utama</a>
    </div>
  </form>
</div>
