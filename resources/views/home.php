<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h1 class="serif rv">Your Sneakers,<br><span class="hero-accent">Our Care.</span></h1>
        <p class="lead rv">Pesan layanan cuci sepatu online, pantau progres 7 tahap pengerjaan secara langsung, dengan opsi jemput dan antar ke alamat Anda.</p>
        <div class="d-flex gap-3 flex-wrap rv">
          <a href="<?= e(url('booking')) ?>" class="btn btn-sc btn-lg">Booking Sekarang</a>
          <a href="<?= e(url('track')) ?>" class="btn btn-ghost btn-lg">Lacak Pesanan</a>
        </div>
        <div class="hero-metrics rv">
          <div class="metric-item">
            <strong data-count="<?= (int) $orders ?>">0</strong>
            <span>Pesanan tercatat</span>
          </div>
          <div class="metric-divider" aria-hidden="true"></div>
          <div class="metric-item">
            <strong data-count="<?= count($services) ?>">0</strong>
            <span>Paket layanan aktif</span>
          </div>
          <div class="metric-divider" aria-hidden="true"></div>
          <div class="metric-item">
            <strong>2-7 Hari</strong>
            <span>Estimasi transparan</span>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="hero-showcase rv">
          <img src="<?= e(asset('assets/img/hero-sneaker.svg')) ?>" alt="Ilustrasi sepatu bersih terawat oleh STEP CLEAN" width="640" height="500" fetchpriority="high" class="hero-visual">
          <div class="hero-status-bar">
            <div>
              <div class="small muted">Jemput &amp; Antar Tersedia</div>
              <div class="fw-semibold text-navy">Biaya logistik <?= rp(cfg('pickup_fee')) ?> / layanan</div>
            </div>
            <a href="<?= e(url('services')) ?>" class="btn btn-sm btn-ghost">Lihat Tarif</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-6">
  <div class="container">
    <div class="section-head rv">
      <div>
        <h2 class="serif mb-1">Paket Layanan &amp; Tarif</h2>
        <p class="muted mb-0">Tarif per pasang dihitung otomatis saat booking sesuai layanan dan opsi antar-jemput.</p>
      </div>
      <a href="<?= e(url('services')) ?>" class="btn btn-ghost">Detail Layanan &amp; Cara Kerja</a>
    </div>

    <div class="card-sc p-0 overflow-hidden rv">
      <div class="table-responsive">
        <table class="table price-table mb-0 align-middle">
          <thead>
            <tr>
              <th>Layanan</th>
              <th>Keterangan</th>
              <th>Estimasi</th>
              <th class="text-end">Tarif</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($services as $s): ?>
              <tr>
                <td class="fw-bold text-navy"><?= e($s['name']) ?></td>
                <td class="muted small"><?= e($s['description']) ?></td>
                <td><span class="chip"><?= (int) $s['estimated_days'] ?> hari</span></td>
                <td class="text-end fw-bold text-blue"><?= rp($s['price']) ?></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-sc" href="<?= e(url('booking&s=' . (int) $s['id'])) ?>">Pilih</a>
                </td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3 small muted rv">
      <span>Antar/ambil sendiri: <b>Rp 0</b> &middot; Jemput kurir: <b><?= rp(cfg('pickup_fee')) ?></b> &middot; Antar kembali: <b><?= rp(cfg('delivery_fee')) ?></b></span>
      <span>Pembayaran dilakukan di toko atau saat serah terima sepatu.</span>
    </div>
  </div>
</section>

<section class="py-6 bg-ice">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-5 rv">
        <h2 class="serif mb-2">Cek Progres Sepatu Anda</h2>
        <p class="muted mb-0">Masukkan kode pesanan (misalnya <code>SC-DEMO-0001</code>) atau nomor WhatsApp untuk melihat status terkini.</p>
      </div>
      <div class="col-lg-7 rv" style="--d:60ms">
        <div class="card-sc">
          <form class="row g-2 align-items-center" method="get" action="<?= e(url('index.php')) ?>">
            <input type="hidden" name="p" value="track">
            <div class="col-sm-8">
              <label for="quick-track" class="visually-hidden">Kode pesanan atau nomor WhatsApp</label>
              <input id="quick-track" class="form-control" name="q" placeholder="Kode pesanan atau nomor WhatsApp" required>
            </div>
            <div class="col-sm-4">
              <button type="submit" class="btn btn-sc w-100">Lacak Sekarang</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
