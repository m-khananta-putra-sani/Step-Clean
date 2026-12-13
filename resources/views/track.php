<section class="container py-5" style="max-width:820px">
  <div class="mb-4">
    <h1 class="serif mb-1">Lacak Pesanan</h1>
    <p class="muted mb-0">Masukkan kode pesanan atau nomor WhatsApp Anda untuk melihat status terbaru.</p>
  </div>

  <div class="card-sc mb-4">
    <form class="row g-2 align-items-end" method="get" action="<?= e(url('index.php')) ?>">
      <input type="hidden" name="p" value="track">
      <div class="col-sm-9">
        <label for="track-q" class="form-label fw-medium">Kode Pesanan atau WhatsApp</label>
        <input id="track-q" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Contoh: SC-DEMO-0001 atau 081234567890" required>
      </div>
      <div class="col-sm-3">
        <button type="submit" class="btn btn-sc w-100">Cari Pesanan</button>
      </div>
    </form>
  </div>

  <?php if (!$tried): ?>
    <div class="card-sc text-center py-4">
      <p class="muted mb-2">Belum ada pencarian dilakukan.</p>
      <a href="<?= e(url('track&q=SC-DEMO-0001')) ?>" class="btn btn-sm btn-ghost">Coba Kode Demo (SC-DEMO-0001)</a>
    </div>
  <?php elseif (!$rows): ?>
    <div class="alert alert-warning" role="alert">
      <strong>Pesanan tidak ditemukan.</strong> Periksa kembali kode pesanan atau nomor WhatsApp yang Anda masukkan.
    </div>
  <?php endif ?>

  <?php foreach ($rows as $o):
    $statuses = cfg('statuses');
    $cur = array_search($o['status'], $statuses, true);
    if ($cur === false) {
      $cur = 0;
    }
  ?>
    <article class="card-sc mb-4">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-3 border-bottom">
        <div>
          <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
            <span class="fw-bold fs-5 text-navy"><?= e($o['order_code']) ?></span>
            <span class="chip"><?= e($o['status']) ?></span>
          </div>
          <div class="muted small">
            <?= e($o['sname']) ?> &times; <?= (int) $o['shoe_count'] ?> pasang &middot;
            <?= rp($o['total_price']) ?> &middot;
            <?= e($o['pickup_method']) ?> / <?= e($o['delivery_method']) ?>
          </div>
        </div>
        <div class="text-sm-end small">
          <div class="muted">Estimasi selesai</div>
          <strong class="text-navy"><?= $o['estimated_completion'] ? date('d M Y', strtotime($o['estimated_completion'])) : '-' ?></strong>
        </div>
      </div>

      <ol class="tl">
        <?php foreach ($statuses as $i => $s): ?>
          <li class="<?= $i < $cur ? 'done' : ($i === $cur ? 'now' : 'next') ?>">
            <i aria-hidden="true"></i>
            <span>
              <?= e($s) ?>
              <?php if ($i === $cur && $o['updated_at']): ?>
                <small>Diperbarui <?= date('d M Y H:i', strtotime($o['updated_at'])) ?></small>
              <?php endif ?>
            </span>
          </li>
        <?php endforeach ?>
      </ol>
    </article>
  <?php endforeach ?>
</section>
