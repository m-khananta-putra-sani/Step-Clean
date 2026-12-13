<section class="container py-5" style="max-width:860px">
  <div class="mb-4">
    <h1 class="serif mb-1">Booking Perawatan Sepatu</h1>
    <p class="muted mb-0">Lengkapi 4 langkah berikut untuk mendapatkan kode pesanan dan estimasi selesai.</p>
  </div>

  <?php if ($err): ?>
    <div class="alert alert-danger" role="alert">
      <?php foreach ($err as $x): ?>
        <div><?= e($x) ?></div>
      <?php endforeach ?>
    </div>
  <?php endif ?>

  <div id="wiz-alert" class="alert alert-danger d-none" role="alert"></div>

  <div class="wiz-steps mb-3" id="wiz-steps" aria-label="Tahapan booking">
    <button type="button" class="wiz-step active" data-step="0"><span>1</span> Layanan</button>
    <button type="button" class="wiz-step" data-step="1"><span>2</span> Data &amp; Sepatu</button>
    <button type="button" class="wiz-step" data-step="2"><span>3</span> Pickup &amp; Antar</button>
    <button type="button" class="wiz-step" data-step="3"><span>4</span> Konfirmasi</button>
  </div>
  <div class="progress mb-4" style="height:6px">
    <div class="progress-bar" id="bar" style="width:25%" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
  </div>

  <form method="post" action="<?= e(url('booking')) ?>" enctype="multipart/form-data" id="wiz" data-pickup-fee="<?= (int) cfg('pickup_fee') ?>" data-delivery-fee="<?= (int) cfg('delivery_fee') ?>" novalidate>
    <?= csrf() ?>
    <input type="hidden" name="form_token" value="<?= e($_SESSION['form_token']) ?>">

    <div class="wz active" data-t="1. Pilih layanan">
      <div class="card-sc">
        <h2 class="h5 fw-bold mb-3">Pilih Paket Layanan</h2>
        <div class="row g-3">
          <?php foreach ($services as $s): ?>
            <div class="col-md-6">
              <label class="opt h-100 align-items-start">
                <input type="radio" name="service_id" value="<?= (int) $s['id'] ?>" data-price="<?= (float) $s['price'] ?>" data-days="<?= (int) $s['estimated_days'] ?>" <?= $sel == $s['id'] ? 'checked' : '' ?> required>
                <div class="flex-grow-1">
                  <div class="fw-bold text-navy"><?= e($s['name']) ?></div>
                  <div class="small muted mt-1"><?= e($s['description']) ?></div>
                  <div class="small fw-semibold text-blue mt-2"><?= rp($s['price']) ?> · <?= (int) $s['estimated_days'] ?> hari</div>
                </div>
              </label>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    </div>

    <div class="wz" data-t="2. Data pelanggan & sepatu">
      <div class="card-sc">
        <h2 class="h5 fw-bold mb-3">Data Pelanggan &amp; Detail Sepatu</h2>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="bk-name" class="form-label fw-medium">Nama Lengkap</label>
            <input id="bk-name" class="form-control" name="name" placeholder="Nama lengkap Anda" value="<?= e($d['name'] ?? '') ?>" required minlength="3">
          </div>
          <div class="col-md-6">
            <label for="bk-wa" class="form-label fw-medium">Nomor WhatsApp</label>
            <input id="bk-wa" class="form-control" name="whatsapp" placeholder="08xxxxxxxxxx" value="<?= e($d['whatsapp'] ?? '') ?>" required>
          </div>
          <div class="col-sm-8">
            <label for="bk-shoe" class="form-label fw-medium">Jenis / Merek Sepatu</label>
            <input id="bk-shoe" class="form-control" name="shoe_type" placeholder="Contoh: Nike Air Force 1 Putih" value="<?= e($d['shoe_type'] ?? '') ?>" required minlength="2">
          </div>
          <div class="col-sm-4">
            <label for="bk-qty" class="form-label fw-medium">Jumlah Pasang</label>
            <input id="bk-qty" type="number" class="form-control" name="qty" min="1" max="20" value="<?= e($d['qty'] ?? 1) ?>" required>
          </div>
          <div class="col-12">
            <label for="bk-photo" class="form-label fw-medium">Foto Sepatu <span class="muted fw-normal">(opsional, JPG/PNG/WEBP maks 3 MB)</span></label>
            <input id="bk-photo" type="file" class="form-control" name="photo" accept="image/jpeg,image/png,image/webp">
            <div id="bk-photo-preview" class="mt-2 d-none">
              <img src="" alt="Pratinjau foto sepatu" class="thumb" id="bk-photo-img" width="160" height="120">
            </div>
          </div>
          <div class="col-12">
            <label for="bk-notes" class="form-label fw-medium">Catatan Khusus <span class="muted fw-normal">(opsional)</span></label>
            <textarea id="bk-notes" class="form-control" name="notes" rows="2" placeholder="Contoh: Noda tinta di bagian midsole kanan"><?= e($d['notes'] ?? '') ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="wz" data-t="3. Pickup & pengembalian">
      <div class="card-sc">
        <h2 class="h5 fw-bold mb-3">Metode Penjemputan &amp; Pengembalian</h2>

        <div class="mb-3">
          <div class="form-label fw-medium">Metode Masuk Sepatu</div>
          <div class="row g-2">
            <div class="col-md-6">
              <label class="opt">
                <input type="radio" name="pickup_method" value="Antar Sendiri" <?= ($d['pickup_method'] ?? 'Antar Sendiri') === 'Antar Sendiri' ? 'checked' : '' ?>>
                <b>Antar sendiri ke toko</b>
                <span>Rp 0</span>
              </label>
            </div>
            <div class="col-md-6">
              <label class="opt">
                <input type="radio" name="pickup_method" value="Dijemput" <?= ($d['pickup_method'] ?? '') === 'Dijemput' ? 'checked' : '' ?>>
                <b>Dijemput kurir</b>
                <span>+<?= rp(cfg('pickup_fee')) ?></span>
              </label>
            </div>
          </div>
        </div>

        <div id="pickup-schedule" class="row g-3 mb-3">
          <div class="col-sm-6">
            <label for="bk-pdate" class="form-label fw-medium">Tanggal Penjemputan</label>
            <input id="bk-pdate" type="date" class="form-control" name="pickup_date" min="<?= date('Y-m-d') ?>" value="<?= e($d['pickup_date'] ?? '') ?>">
          </div>
          <div class="col-sm-6">
            <label for="bk-ptime" class="form-label fw-medium">Jam Penjemputan <span class="muted fw-normal">(opsional)</span></label>
            <input id="bk-ptime" type="time" class="form-control" name="pickup_time" value="<?= e($d['pickup_time'] ?? '') ?>">
          </div>
        </div>

        <div class="mb-3">
          <div class="form-label fw-medium">Metode Pengembalian</div>
          <div class="row g-2">
            <div class="col-md-6">
              <label class="opt">
                <input type="radio" name="delivery_method" value="Ambil Sendiri" <?= ($d['delivery_method'] ?? 'Ambil Sendiri') === 'Ambil Sendiri' ? 'checked' : '' ?>>
                <b>Ambil sendiri di toko</b>
                <span>Rp 0</span>
              </label>
            </div>
            <div class="col-md-6">
              <label class="opt">
                <input type="radio" name="delivery_method" value="Diantar" <?= ($d['delivery_method'] ?? '') === 'Diantar' ? 'checked' : '' ?>>
                <b>Diantar ke alamat</b>
                <span>+<?= rp(cfg('delivery_fee')) ?></span>
              </label>
            </div>
          </div>
        </div>

        <div id="address-wrap">
          <label for="bk-addr" class="form-label fw-medium">Alamat Penjemputan / Pengantaran <span id="addr-req-tag" class="small muted fw-normal">(wajib jika dijemput atau diantar)</span></label>
          <textarea id="bk-addr" class="form-control" name="address" rows="2" placeholder="Nama jalan, nomor rumah, patokan, dan kecamatan"><?= e($d['address'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <div class="wz" data-t="4. Review & konfirmasi">
      <div class="card-sc">
        <h2 class="h5 fw-bold mb-3">Ringkasan Pesanan</h2>
        <div id="review"></div>
        <p class="small muted mb-0 mt-3 pt-3 border-top">Total akhir dihitung ulang oleh server berdasarkan tarif layanan resmi di database. Pembayaran dilakukan di toko atau saat serah terima.</p>
      </div>
    </div>

    <div class="wiz-footer mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div class="wiz-live-total">
        <span class="small muted d-block">Perkiraan Total</span>
        <strong class="fs-5 text-navy" id="live-total">Rp 0</strong>
      </div>
      <div class="d-flex gap-2 ms-auto">
        <button type="button" class="btn btn-ghost" id="prev">Kembali</button>
        <button type="button" class="btn btn-sc" id="next">Lanjut</button>
        <button type="submit" class="btn btn-sc d-none" id="send">Konfirmasi Booking</button>
      </div>
    </div>
  </form>
</section>
