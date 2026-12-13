<div class="mb-4">
  <h1 class="serif mb-0">Pesan Kontak</h1>
  <p class="muted small mb-0">Pesan yang dikirim pengunjung melalui formulir kontak halaman utama.</p>
</div>

<div class="card-sc">
  <?php if (!$rows): ?>
    <p class="muted mb-0">Belum ada pesan masuk.</p>
  <?php else: ?>
    <?php foreach ($rows as $m): ?>
      <div class="border-bottom py-3 d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
          <div class="fw-semibold text-navy"><?= e($m['name']) ?> <span class="muted fw-normal">&middot; <?= e($m['contact']) ?></span></div>
          <div class="small muted mb-2"><?= e($m['created_at']) ?></div>
          <div><?= nl2br(e($m['message'])) ?></div>
        </div>
        <form method="post" action="<?= e(url('admin-messages')) ?>" data-confirm="Hapus pesan dari <?= e($m['name']) ?>?">
          <?= csrf() ?>
          <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
          <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
        </form>
      </div>
    <?php endforeach ?>
  <?php endif ?>
</div>
