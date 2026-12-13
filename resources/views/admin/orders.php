<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="serif mb-0">Data Pesanan</h1>
    <p class="muted small mb-0">Menampilkan <?= count($rows) ?> dari <?= (int) ($tot ?? count($rows)) ?> pesanan.</p>
  </div>
</div>

<div class="card-sc mb-3">
  <form class="row g-2 align-items-end" method="get" action="<?= e(url('index.php')) ?>">
    <input type="hidden" name="p" value="admin-orders">
    <div class="col-md-5">
      <label for="ord-q" class="form-label small fw-medium">Cari Pesanan</label>
      <input id="ord-q" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Kode, nama pelanggan, atau WhatsApp">
    </div>
    <div class="col-md-4">
      <label for="ord-st" class="form-label small fw-medium">Status</label>
      <select id="ord-st" class="form-select" name="st">
        <option value="">Semua status</option>
        <?php foreach ($statuses as $s): ?>
          <option <?= $st === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach ?>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-sc flex-grow-1">Filter</button>
      <?php if ($q !== '' || $st !== ''): ?>
        <a href="<?= e(url('admin-orders')) ?>" class="btn btn-ghost">Reset</a>
      <?php endif ?>
    </div>
  </form>
</div>

<div class="card-sc p-0 overflow-hidden">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Pelanggan</th>
          <th>Status</th>
          <th class="text-end">Total</th>
          <th>Estimasi</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $o): ?>
          <tr>
            <td class="fw-semibold"><?= e($o['order_code']) ?></td>
            <td>
              <div><?= e($o['cname']) ?></div>
              <div class="small muted"><?= e($o['whatsapp']) ?></div>
            </td>
            <td><span class="chip"><?= e($o['status']) ?></span></td>
            <td class="text-end fw-semibold"><?= rp($o['total_price']) ?></td>
            <td><?= $o['estimated_completion'] ? date('d M Y', strtotime($o['estimated_completion'])) : '-' ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-sc" href="<?= e(url('admin-order&id=' . (int) $o['id'])) ?>">Detail</a>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (!$rows): ?>
          <tr><td colspan="6" class="text-center muted py-4">Tidak ada pesanan yang sesuai dengan filter.</td></tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($pages > 1): ?>
  <nav class="mt-3 d-flex flex-wrap gap-2" aria-label="Navigasi halaman pesanan">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <a class="btn btn-sm <?= $i == $pg ? 'btn-sc' : 'btn-ghost' ?>" href="<?= e(url('admin-orders&q=' . urlencode($q) . '&st=' . urlencode($st) . '&pg=' . $i)) ?>"><?= $i ?></a>
    <?php endfor ?>
  </nav>
<?php endif ?>
