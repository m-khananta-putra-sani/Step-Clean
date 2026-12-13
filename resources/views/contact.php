<section class="container py-5">
  <div class="mb-4">
    <h1 class="serif mb-1">Kontak &amp; FAQ</h1>
    <p class="muted mb-0">Jawaban atas pertanyaan umum dan formulir pesan langsung ke tim STEP CLEAN.</p>
  </div>

  <div class="row g-4 align-items-start">
    <div class="col-lg-7 rv">
      <h2 class="h5 fw-bold mb-3">Pertanyaan Umum</h2>
      <div class="accordion sc-accordion" id="fq">
        <?php
        $faqs = [
          ['Berapa lama waktu pengerjaan sepatu?', 'Estimasi pengerjaan berkisar antara 2 hingga 7 hari kerja tergantung paket layanan yang dipilih. Tanggal estimasi tampil saat konfirmasi dan di halaman Lacak.'],
          ['Bagaimana cara melacak status pesanan?', 'Buka halaman Lacak Pesanan lalu masukkan kode pesanan (contoh: SC-DEMO-0001) atau nomor WhatsApp yang Anda gunakan saat booking.'],
          ['Bagaimana metode pembayarannya?', 'Pembayaran dilakukan langsung di toko atau saat serah terima sepatu (tunai/non-tunai di lokasi).'],
          ['Apakah bisa memilih jemput sekaligus antar kembali?', 'Bisa. Pada langkah ke-3 di formulir booking, Anda dapat memilih metode penjemputan dan pengembalian secara terpisah.'],
          ['Apakah wajib mengunggah foto sepatu saat booking?', 'Tidak wajib. Foto bersifat opsional dengan format JPG, PNG, atau WEBP maksimal 3 MB.'],
        ];
        foreach ($faqs as $i => [$q, $a]): ?>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button type="button" class="accordion-button <?= $i ? 'collapsed' : '' ?>" data-bs-toggle="collapse" data-bs-target="#f<?= $i ?>" aria-expanded="<?= $i ? 'false' : 'true' ?>"><?= $q ?></button>
            </h3>
            <div id="f<?= $i ?>" class="accordion-collapse collapse <?= $i ? '' : 'show' ?>" data-bs-parent="#fq">
              <div class="accordion-body"><?= $a ?></div>
            </div>
          </div>
        <?php endforeach ?>
      </div>
    </div>

    <div class="col-lg-5 rv" style="--d:70ms">
      <div class="card-sc">
        <h2 class="h5 fw-bold mb-3">Kirim Pesan</h2>
        <form method="post" action="<?= e(url('contact')) ?>">
          <?= csrf() ?>
          <div class="mb-3">
            <label for="contact-name" class="form-label fw-medium">Nama</label>
            <input id="contact-name" class="form-control" name="name" placeholder="Nama lengkap Anda" required minlength="2">
          </div>
          <div class="mb-3">
            <label for="contact-info" class="form-label fw-medium">WhatsApp atau Email</label>
            <input id="contact-info" class="form-control" name="contact" placeholder="08xxxxxxxxxx atau email@domain.com" required minlength="5">
          </div>
          <div class="mb-3">
            <label for="contact-msg" class="form-label fw-medium">Pesan</label>
            <textarea id="contact-msg" class="form-control" name="message" rows="4" placeholder="Tuliskan pertanyaan atau kebutuhan perawatan sepatu Anda" required minlength="5"></textarea>
          </div>
          <button type="submit" class="btn btn-sc w-100">Kirim Pesan</button>
        </form>
      </div>
    </div>
  </div>
</section>
