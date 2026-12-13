<section class="container py-5">
  <div class="section-head mb-4">
    <div>
      <h1 class="serif mb-1">Layanan &amp; Daftar Harga</h1>
      <p class="muted mb-0">Rincian lengkap paket perawatan sepatu, tarif resmi, biaya logistik, dan alur pengerjaan.</p>
    </div>
    <a href="<?= e(url('booking')) ?>" class="btn btn-sc">Booking Sekarang</a>
  </div>

  <div class="row g-4 mb-5">
    <?php foreach ($services as $i => $s): ?>
      <div class="col-md-6 col-lg-4 rv" style="--d:<?= $i * 50 ?>ms">
        <article class="card-sc service-card h-100 d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="chip"><?= (int) $s['estimated_days'] ?> hari kerja</span>
            <span class="fw-bold fs-5 text-blue"><?= rp($s['price']) ?></span>
          </div>
          <h2 class="h5 fw-bold mb-2"><?= e($s['name']) ?></h2>
          <p class="muted mb-4 flex-grow-1"><?= e($s['description']) ?></p>
          <a class="btn btn-sc w-100" href="<?= e(url('booking&s=' . (int) $s['id'])) ?>">Pilih Paket Ini</a>
        </article>
      </div>
    <?php endforeach ?>
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-lg-4 rv">
      <div class="card-sc h-100">
        <h2 class="h5 fw-bold mb-3">Biaya Logistik</h2>
        <div class="fee-row"><span>Antar Sendiri ke Toko</span><strong>Rp 0</strong></div>
        <div class="fee-row"><span>Jemput Kurir (Pickup)</span><strong><?= rp(cfg('pickup_fee')) ?></strong></div>
        <div class="fee-row"><span>Ambil Sendiri di Toko</span><strong>Rp 0</strong></div>
        <div class="fee-row"><span>Antar Kembali (Delivery)</span><strong><?= rp(cfg('delivery_fee')) ?></strong></div>
        <p class="small muted mt-3 mb-0">Pembayaran dilakukan di toko atau saat serah terima sepatu.</p>
      </div>
    </div>

    <div class="col-lg-8 rv" style="--d:70ms">
      <div class="card-sc h-100">
        <h2 class="h5 fw-bold mb-3">Alur Pengerjaan</h2>
        <div class="row g-3">
          <?php
          $steps = [
            ['1. Pilih Layanan', 'Tentukan paket yang sesuai dengan bahan dan kondisi sepatu.'],
            ['2. Isi Data & Foto', 'Lengkapi kontak WhatsApp, jenis sepatu, dan foto opsional.'],
            ['3. Jemput atau Antar', 'Pilih antar sendiri ke toko atau jadwalkan kurir penjemputan.'],
            ['4. Pantau Online', 'Cek 7 tahap status pengerjaan hingga siap diambil/diantar.'],
          ];
          foreach ($steps as [$t, $d]): ?>
            <div class="col-sm-6">
              <div class="process-card h-100">
                <div class="fw-bold text-navy mb-1"><?= $t ?></div>
                <p class="small muted mb-0"><?= $d ?></p>
              </div>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    </div>
  </div>
</section>
