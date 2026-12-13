<section class="container py-5 text-center" style="max-width:640px">
  <div class="card-sc">
    <div class="check" aria-hidden="true">&#10003;</div>
    <h1 class="serif mb-1">Booking Berhasil</h1>
    <p class="muted mb-3">Simpan kode pesanan berikut untuk melacak progres sepatu Anda.</p>

    <div class="code" id="order-code"><?= e($o['order_code']) ?></div>

    <div class="d-flex justify-content-center gap-2 mb-4 flex-wrap">
      <button type="button" class="btn btn-sm btn-ghost" data-copy="<?= e($o['order_code']) ?>">Salin Kode Pesanan</button>
    </div>

    <div class="confirm-summary text-start mb-4">
      <div class="fee-row"><span>Pelanggan</span><strong><?= e($o['cname']) ?></strong></div>
      <div class="fee-row"><span>Layanan</span><strong><?= e($o['sname']) ?> &times; <?= (int) $o['shoe_count'] ?></strong></div>
      <div class="fee-row"><span>Total Biaya</span><strong><?= rp($o['total_price']) ?></strong></div>
      <div class="fee-row"><span>Estimasi Selesai</span><strong><?= date('d M Y', strtotime($o['estimated_completion'])) ?></strong></div>
    </div>

    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <a class="btn btn-sc" href="<?= e(url('track&q=' . urlencode($o['order_code']))) ?>">Lacak Pesanan</a>
      <a class="btn btn-ghost" href="<?= e(url('home')) ?>">Kembali ke Beranda</a>
    </div>
  </div>
</section>
