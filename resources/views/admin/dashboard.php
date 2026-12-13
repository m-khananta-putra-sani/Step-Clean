<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="serif mb-0">Dashboard</h1>
    <p class="muted small mb-0">Ringkasan pesanan, pendapatan booking, dan aktivitas terbaru.</p>
  </div>
  <a href="<?= e(url('admin-orders')) ?>" class="btn btn-sc btn-sm">Kelola Pesanan</a>
</div>

<div class="row g-3 mb-4">
  <?php
  $kpis = [
    ['Total Pesanan', (int) $total],
    ['Pendapatan (Booking)', rp($rev)],
    ['Pelanggan Terdaftar', (int) $cust],
    ['Pesan Kontak', (int) $msgs],
  ];
  foreach ($kpis as [$label, $val]): ?>
    <div class="col-6 col-xl-3">
      <div class="card-sc h-100">
        <div class="muted small mb-1"><?= $label ?></div>
        <div class="kpi"><?= $val ?></div>
      </div>
    </div>
  <?php endforeach ?>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card-sc h-100">
      <h2 class="h5 fw-bold mb-3">Distribusi Status Pesanan</h2>
      <?php $mx = max(1, ...array_values($by ?: [0])); ?>
      <?php foreach ($statuses as $s): $n = $by[$s] ?? 0; ?>
        <div class="bar-row">
          <span><?= e($s) ?></span>
          <div class="bar"><i style="--w:<?= $n / $mx * 100 ?>%"></i></div>
          <b><?= $n ?></b>
        </div>
      <?php endforeach ?>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card-sc h-100">
      <h2 class="h5 fw-bold mb-3">Notifikasi Terbaru</h2>
      <?php if (!$notes): ?>
        <p class="muted small mb-0">Belum ada notifikasi aktivitas.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-2">
          <?php foreach ($notes as $n): ?>
            <div class="small border-bottom pb-2">
              <div class="text-navy"><?= e($n['message']) ?></div>
              <div class="muted"><?= e($n['created_at']) ?></div>
            </div>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    </div>
  </div>

  <div class="col-12">
    <div class="card-sc">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Pesanan Terbaru</h2>
        <a href="<?= e(url('admin-orders')) ?>" class="small text-decoration-none fw-semibold">Lihat semua</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Pelanggan</th>
              <th>Status</th>
              <th class="text-end">Total</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$latest): ?>
              <tr><td colspan="5" class="text-center muted py-4">Belum ada pesanan masuk.</td></tr>
            <?php endif ?>
            <?php foreach ($latest as $o): ?>
              <tr>
                <td class="fw-semibold"><?= e($o['order_code']) ?></td>
                <td><?= e($o['cname']) ?></td>
                <td><span class="chip"><?= e($o['status']) ?></span></td>
                <td class="text-end fw-semibold"><?= rp($o['total_price']) ?></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-ghost" href="<?= e(url('admin-order&id=' . (int) $o['id'])) ?>">Detail</a>
                </td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
