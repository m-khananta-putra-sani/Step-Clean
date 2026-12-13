<div class="mb-4">
  <h1 class="serif mb-0">Layanan, Harga &amp; Estimasi</h1>
  <p class="muted small mb-0">Kelola tarif resmi yang langsung digunakan pada halaman utama dan kalkulasi booking.</p>
</div>

<div class="card-sc mb-4">
  <h2 class="h5 fw-bold mb-3">Daftar Layanan Aktif &amp; Nonaktif</h2>
  <?php foreach ($rows as $r): ?>
    <form method="post" action="<?= e(url('admin-services')) ?>" class="row g-2 pb-3 mb-3 border-bottom align-items-end">
      <?= csrf() ?>
      <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
      <div class="col-sm-6 col-lg-2">
        <label class="form-label small fw-medium">Nama Layanan</label>
        <input class="form-control" name="name" value="<?= e($r['name']) ?>" required>
      </div>
      <div class="col-sm-6 col-lg-3">
        <label class="form-label small fw-medium">Deskripsi</label>
        <input class="form-control" name="description" value="<?= e($r['description']) ?>">
      </div>
      <div class="col-6 col-lg-2">
        <label class="form-label small fw-medium">Harga (Rp)</label>
        <input type="number" step="1000" class="form-control" name="price" value="<?= e($r['price']) ?>" required>
      </div>
      <div class="col-6 col-lg-1">
        <label class="form-label small fw-medium">Hari</label>
        <input type="number" class="form-control" name="days" value="<?= e($r['estimated_days']) ?>" min="1" required>
      </div>
      <div class="col-sm-4 col-lg-2">
        <label class="form-label small fw-medium">Status</label>
        <select class="form-select" name="status">
          <option value="aktif" <?= $r['status'] === 'aktif' ? 'selected' : '' ?>>aktif</option>
          <option value="nonaktif" <?= $r['status'] === 'nonaktif' ? 'selected' : '' ?>>nonaktif</option>
        </select>
      </div>
      <div class="col-sm-8 col-lg-2 d-flex gap-2">
        <button type="submit" class="btn btn-sc flex-grow-1" name="action" value="edit">Simpan</button>
        <button type="submit" class="btn btn-outline-danger" name="action" value="delete" formnovalidate data-confirm="Hapus layanan <?= e($r['name']) ?>?">Hapus</button>
      </div>
    </form>
  <?php endforeach ?>
</div>

<div class="card-sc">
  <h2 class="h5 fw-bold mb-3">Tambah Layanan Baru</h2>
  <form method="post" action="<?= e(url('admin-services')) ?>" class="row g-2 align-items-end">
    <?= csrf() ?>
    <input type="hidden" name="id" value="0">
    <div class="col-sm-6 col-lg-2">
      <label class="form-label small fw-medium">Nama Layanan</label>
      <input class="form-control" name="name" placeholder="Contoh: Suede Care" required>
    </div>
    <div class="col-sm-6 col-lg-4">
      <label class="form-label small fw-medium">Deskripsi</label>
      <input class="form-control" name="description" placeholder="Penjelasan singkat layanan">
    </div>
    <div class="col-6 col-lg-2">
      <label class="form-label small fw-medium">Harga (Rp)</label>
      <input type="number" step="1000" class="form-control" name="price" placeholder="75000" required>
    </div>
    <div class="col-6 col-lg-1">
      <label class="form-label small fw-medium">Hari</label>
      <input type="number" class="form-control" name="days" value="3" min="1" required>
    </div>
    <div class="col-sm-4 col-lg-1">
      <label class="form-label small fw-medium">Status</label>
      <select class="form-select" name="status">
        <option value="aktif">aktif</option>
        <option value="nonaktif">nonaktif</option>
      </select>
    </div>
    <div class="col-sm-8 col-lg-2">
      <button type="submit" class="btn btn-sc w-100" name="action" value="add">Tambah Layanan</button>
    </div>
  </form>
</div>
