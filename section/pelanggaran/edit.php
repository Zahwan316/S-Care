<?php
    require __DIR__ . "/../../controller/pelanggaran.php";

    $id_catat_pelanggaran = $_GET['id_catat_pelanggaran'];
    $data = show($conn, $id_catat_pelanggaran);
    $resSiswa = getSiswa($conn);
    $resJenisPelanggaran = getJenisPelanggaran($conn);
    $resGuru = getGuru($conn);
    $resTahunAjaran = getTahunAjaran($conn);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $id_catat_pelanggaran);
    }

    $bukti = (string) ($data['url_bukti_foto'] ?? '');
    $ext = strtolower(pathinfo($bukti, PATHINFO_EXTENSION));
    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Pelanggaran</h1>
    <p class="erp-card-subtitle">Ubah data Pelanggaran pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Pelanggaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Pelanggaran</h2>
      <p class="erp-card-subtitle">Ubah data Pelanggaran pada sekolah ini</p>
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
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_pelanggaran">Jenis Pelanggaran</label>
        <select data-search-select data-placeholder="Pilih Jenis Pelanggaran" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_pelanggaran" name="id_pelanggaran" required>
            <option value="" disabled>Pilih Jenis Pelanggaran</option>
            <?php while($opt = mysqli_fetch_assoc($resJenisPelanggaran)): ?>
                <option value="<?= $opt['id_pelanggaran'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_pelanggaran'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_pelanggaran'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['id_pelanggaran'] ?? '') === (string) $opt['id_pelanggaran'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $opt['nama_pelanggaran'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_pelanggaran'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nip_pelapor">Pelapor</label>
        <select data-search-select data-placeholder="Pilih Pelapor" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="nip_pelapor" name="nip_pelapor" required>
            <option value="" disabled>Pilih Pelapor</option>
            <?php while($opt = mysqli_fetch_assoc($resGuru)): ?>
                <option value="<?= $opt['nip'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_guru'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['nip'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['nip_pelapor'] ?? '') === (string) $opt['nip'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $opt['nama_guru'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['nip'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_tahun_ajaran">Tahun Ajaran</label>
        <select data-search-select data-placeholder="Pilih Tahun Ajaran" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_tahun_ajaran" name="id_tahun_ajaran" required>
            <option value="" disabled>Pilih Tahun Ajaran</option>
            <?php while($opt = mysqli_fetch_assoc($resTahunAjaran)): ?>
                <option value="<?= $opt['id_tahun'] ?>" data-label="<?= htmlspecialchars((string) ($opt['tahun'] . ' - Semester ' . $opt['semester']), ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_tahun'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['id_tahun_ajaran'] ?? '') === (string) $opt['id_tahun'] ? 'selected' : '' ?>><?= htmlspecialchars((string) ($opt['tahun'] . ' - Semester ' . $opt['semester']), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_tahun'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_kejadian">Tanggal Kejadian</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_kejadian" name="tanggal_kejadian" required value="<?= htmlspecialchars((string) ($data['tanggal_kejadian'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="md:col-span-2">
        <label class="mb-1.5 block text-[12px] font-semibold" for="kronologi">Kronologi</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="kronologi" name="kronologi" required placeholder="Masukkan kronologi" rows="3"><?= htmlspecialchars((string) ($data['kronologi'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="url_bukti_foto">Link Bukti Foto (opsional)</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="url_bukti_foto" name="url_bukti_foto" placeholder="https://..." value="<?= htmlspecialchars((string) ($data['url_bukti_foto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        <p class="mt-1 text-[11px] text-muted">Isi link jika tidak upload foto, atau untuk mengganti link.</p>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="file_bukti_foto">Upload Foto (opsional)</label>
        <input class="block w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none file:mr-3 file:rounded-md file:border-0 file:bg-active file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-ink focus:border-primary" type="file" id="file_bukti_foto" name="file_bukti_foto" accept=".jpg,.jpeg,.png,.gif,.webp,image/*" data-file-preview="preview-bukti-foto">
        <p class="mt-1 text-[11px] text-muted">Upload foto baru untuk mengganti, atau biarkan kosong.</p>
        <div id="preview-bukti-foto"></div>
      </div>
      <?php if($bukti !== ''): ?>
      <div class="md:col-span-2">
        <p class="mb-2 text-[12px] font-semibold text-muted">Foto / link saat ini:</p>
        <?php if($isImage): ?>
          <a href="<?= htmlspecialchars($bukti, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">
            <img src="<?= htmlspecialchars($bukti, ENT_QUOTES, 'UTF-8') ?>" alt="Bukti pelanggaran" class="max-h-56 w-auto rounded-lg border border-line object-contain bg-white">
          </a>
        <?php else: ?>
          <a class="erp-button" href="<?= htmlspecialchars($bukti, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Lihat File / Link</a>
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
