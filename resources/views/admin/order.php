<div class="mb-3">
  <a href="<?= e(url('admin-orders')) ?>" class="small text-decoration-none fw-semibold">&larr; Kembali ke Daftar Pesanan</a>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="serif mb-0"><?= e($o['order_code']) ?></h1>
    <p class="muted small mb-0">Dibuat pada <?= e($o['order_date']) ?></p>
  </div>
  <span class="chip"><?= e($o['status']) ?></span>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card-sc h-100">
      <h2 class="h5 fw-bold mb-3">Informasi Pelanggan &amp; Sepatu</h2>
      <div class="fee-row"><span>Pelanggan</span><strong><?= e($o['cname']) ?></strong></div>
      <div class="fee-row"><span>WhatsApp</span><strong><?= e($o['whatsapp']) ?></strong></div>
      <div class="fee-row"><span>Alamat</span><span><?= e($o['address'] ?: '-') ?></span></div>
      <div class="fee-row"><span>Layanan</span><strong><?= e($o['sname']) ?> &times; <?= (int) $o['shoe_count'] ?></strong></div>
      <div class="fee-row"><span>Logistik</span><span><?= e($o['pickup_method']) ?> / <?= e($o['delivery_method']) ?></span></div>
      <div class="fee-row"><span>Total Biaya</span><strong class="text-blue"><?= rp($o['total_price']) ?></strong></div>

      <?php if ($items): ?>
        <div class="mt-3 pt-3 border-top">
          <div class="small fw-semibold mb-2">Detail Item Sepatu</div>
          <?php foreach ($items as $it): ?>
            <div class="small mb-2">
              <b><?= e($it['type']) ?></b> (<?= (int) $it['quantity'] ?> pasang)
              <?php if ($it['notes']): ?>
                <div class="muted">Catatan: <?= e($it['notes']) ?></div>
              <?php endif ?>
            </div>
            <?php if ($it['photo']): ?>
              <a href="<?= e(asset('uploads/' . $it['photo'])) ?>" target="_blank" rel="noopener">
                <img class="thumb" src="<?= e(asset('uploads/' . $it['photo'])) ?>" alt="Foto sepatu <?= e($it['type']) ?>" width="160" height="120">
              </a>
            <?php endif ?>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    </div>
  </div>

  <div class="col-lg-6 d-flex flex-column gap-3">
    <div class="card-sc">
      <h2 class="h5 fw-bold mb-3">Status &amp; Estimasi Selesai</h2>
      <form method="post" action="<?= e(url('admin-order&id=' . (int) $o['id'])) ?>">
        <?= csrf() ?>
        <input type="hidden" name="action" value="status">
        <div class="mb-3">
          <label for="ord-status" class="form-label small fw-medium">Status Pengerjaan</label>
          <select id="ord-status" class="form-select" name="status">
            <?php foreach ($statuses as $s): ?>
              <option <?= $o['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="mb-3">
          <label for="ord-est" class="form-label small fw-medium">Tanggal Estimasi Selesai</label>
          <input id="ord-est" type="date" class="form-control" name="est" value="<?= e(substr((string) $o['estimated_completion'], 0, 10)) ?>">
        </div>
        <button type="submit" class="btn btn-sc">Simpan Perubahan</button>
      </form>
    </div>

    <div class="card-sc">
      <h2 class="h5 fw-bold mb-3">Status Pembayaran</h2>
      <form method="post" action="<?= e(url('admin-order&id=' . (int) $o['id'])) ?>" class="d-flex gap-2 align-items-end">
        <?= csrf() ?>
        <input type="hidden" name="action" value="pay">
        <div class="flex-grow-1">
          <label for="ord-pay" class="form-label small fw-medium">Pembayaran (<?= e($pay['method'] ?? 'Bayar di Toko') ?>)</label>
          <select id="ord-pay" class="form-select" name="pay">
            <?php foreach (['Belum Bayar', 'Lunas'] as $s): ?>
              <option <?= ($pay['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <button type="submit" class="btn btn-sc">Simpan</button>
      </form>
    </div>
  </div>

  <div class="col-12">
    <div class="card-sc">
      <h2 class="h5 fw-bold mb-3">Jadwal Pickup &amp; Delivery</h2>
      <?php foreach ($pd as $r): ?>
        <form method="post" action="<?= e(url('admin-order&id=' . (int) $o['id'])) ?>" class="row g-2 mb-3 pb-3 border-bottom align-items-end">
          <?= csrf() ?>
          <input type="hidden" name="action" value="pd">
          <input type="hidden" name="pd_id" value="<?= (int) $r['id'] ?>">
          <div class="col-md-2">
            <div class="small muted">Tipe</div>
            <strong class="text-capitalize"><?= e($r['type']) ?></strong>
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-medium">Alamat</label>
            <input class="form-control" name="pd_addr" value="<?= e($r['address']) ?>" placeholder="Alamat">
          </div>
          <div class="col-sm-6 col-md-2">
            <label class="form-label small fw-medium">Tanggal</label>
            <input type="date" class="form-control" name="pd_date" value="<?= e($r['pickup_date']) ?>">
          </div>
          <div class="col-sm-6 col-md-2">
            <label class="form-label small fw-medium">Jam</label>
            <input type="time" class="form-control" name="pd_time" value="<?= e(substr((string) $r['pickup_time'], 0, 5)) ?>">
          </div>
          <div class="col-sm-6 col-md-2">
            <label class="form-label small fw-medium">Status</label>
            <select class="form-select" name="pd_status">
              <?php foreach (['Menunggu', 'Dijadwalkan', 'Selesai'] as $s): ?>
                <option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php endforeach ?>
            </select>
          </div>
          <div class="col-sm-6 col-md-1">
            <button type="submit" class="btn btn-sc w-100">Simpan</button>
          </div>
        </form>
      <?php endforeach ?>
    </div>
  </div>

  <div class="col-12">
    <form method="post" action="<?= e(url('admin-order&id=' . (int) $o['id'])) ?>" data-confirm="Hapus pesanan <?= e($o['order_code']) ?> secara permanen?">
      <?= csrf() ?>
      <input type="hidden" name="action" value="delete">
      <button type="submit" class="btn btn-outline-danger">Hapus Pesanan</button>
    </form>
  </div>
</div>
