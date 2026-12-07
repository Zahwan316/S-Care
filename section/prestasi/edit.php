<?php
    require __DIR__ . "/../../controller/prestasi.php";

    $id_catat_prestasi = $_GET['id_catat_prestasi'];
    $data = show($conn, $id_catat_prestasi);
    $resSiswa = getSiswa($conn);
    $resJenisPrestasi = getJenisPrestasi($conn);
    $resTahunAjaran = getTahunAjaran($conn);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $id_catat_prestasi);
    }

    $sertifikat = (string) ($data['url_sertifikat'] ?? '');
    $ext = strtolower(pathinfo($sertifikat, PATHINFO_EXTENSION));
    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Prestasi</h1>
    <p class="erp-card-subtitle">Ubah data Prestasi pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Prestasi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Prestasi</h2>
      <p class="erp-card-subtitle">Ubah data Prestasi pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" enctype="multipart/form-data" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nis">Siswa</label>
        <select data-search-select data-placeholder="Pilih Siswa" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="nis" name="nis" required>
            <option value="" disabled>Pilih Siswa</option>
            <?php while($opt = mysqli_fetch_assoc($resSiswa)): ?>
                <option value="<?= $opt['nis'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_siswa'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['nis'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['nis'] ?? '') === (string) $opt['nis'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $opt['nama_siswa'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['nis'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_prestasi">Jenis Prestasi</label>
        <select data-search-select data-placeholder="Pilih Jenis Prestasi" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_prestasi" name="id_prestasi" required>
            <option value="" disabled>Pilih Jenis Prestasi</option>
            <?php while($opt = mysqli_fetch_assoc($resJenisPrestasi)): ?>
                <option value="<?= $opt['id_prestasi'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_prestasi'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_prestasi'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['id_prestasi'] ?? '') === (string) $opt['id_prestasi'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $opt['nama_prestasi'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_prestasi'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_tahun_ajar">Tahun Ajaran</label>
        <select data-search-select data-placeholder="Pilih Tahun Ajaran" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_tahun_ajar" name="id_tahun_ajar" required>
            <option value="" disabled>Pilih Tahun Ajaran</option>
            <?php while($opt = mysqli_fetch_assoc($resTahunAjaran)): ?>
                <option value="<?= $opt['id_tahun'] ?>" data-label="<?= htmlspecialchars((string) ($opt['tahun'] . ' - Semester ' . $opt['semester']), ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_tahun'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['id_tahun_ajar'] ?? '') === (string) $opt['id_tahun'] ? 'selected' : '' ?>><?= htmlspecialchars((string) ($opt['tahun'] . ' - Semester ' . $opt['semester']), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_tahun'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_prestasi">Tanggal Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_prestasi" name="tanggal_prestasi" required value="<?= htmlspecialchars((string) ($data['tanggal_prestasi'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="md:col-span-2">
        <label class="mb-1.5 block text-[12px] font-semibold" for="keterangan">Keterangan</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="keterangan" name="keterangan" required placeholder="Masukkan keterangan" rows="3"><?= htmlspecialchars((string) ($data['keterangan'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="url_sertifikat">Link Sertifikat (opsional)</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="url_sertifikat" name="url_sertifikat" placeholder="https://..." value="<?= htmlspecialchars((string) ($data['url_sertifikat'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        <p class="mt-1 text-[11px] text-muted">Isi link jika tidak upload file, atau untuk mengganti link.</p>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="file_sertifikat">Upload File / Foto (opsional)</label>
        <input class="block w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none file:mr-3 file:rounded-md file:border-0 file:bg-active file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-ink focus:border-primary" type="file" id="file_sertifikat" name="file_sertifikat" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,image/*,.pdf" data-file-preview="preview-sertifikat">
        <p class="mt-1 text-[11px] text-muted">Upload file/foto baru untuk mengganti, atau biarkan kosong.</p>
        <div id="preview-sertifikat"></div>
      </div>
      <?php if($sertifikat !== ''): ?>
      <div class="md:col-span-2">
        <p class="mb-2 text-[12px] font-semibold text-muted">File / link saat ini:</p>
        <?php if($isImage): ?>
          <a href="<?= htmlspecialchars($sertifikat, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">
            <img src="<?= htmlspecialchars($sertifikat, ENT_QUOTES, 'UTF-8') ?>" alt="Sertifikat prestasi" class="max-h-56 w-auto rounded-lg border border-line object-contain bg-white">
          </a>
        <?php else: ?>
          <a class="erp-button" href="<?= htmlspecialchars($sertifikat, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Lihat File / Link</a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
