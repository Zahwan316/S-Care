<?php
    require __DIR__ . '/../../controller/pelanggaran.php';
    $resSiswa = getSiswa($conn);
    $resJenisPelanggaran = getJenisPelanggaran($conn);
    $resGuru = getGuru($conn);
    $resTahunAjaran = getTahunAjaran($conn);

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Pelanggaran</h1>
    <p class="erp-card-subtitle">Formulir data Pelanggaran</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Pelanggaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Pelanggaran</h2>
      <p class="erp-card-subtitle">Formulir data Pelanggaran</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
     
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nis">Siswa</label>
        <select data-search-select data-placeholder="Pilih Siswa" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="nis" name="nis" required>
            <option value="" selected disabled>Pilih Siswa</option>
            <?php while($opt = mysqli_fetch_assoc($resSiswa)): ?>
                <option value="<?= $opt['nis'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_siswa'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['nis'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $opt['nama_siswa'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['nis'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_pelanggaran">Jenis Pelanggaran</label>
        <select data-search-select data-placeholder="Pilih Jenis Pelanggaran" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_pelanggaran" name="id_pelanggaran" required>
            <option value="" selected disabled>Pilih Jenis Pelanggaran</option>
            <?php while($opt = mysqli_fetch_assoc($resJenisPelanggaran)): ?>
                <option value="<?= $opt['id_pelanggaran'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_pelanggaran'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_pelanggaran'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $opt['nama_pelanggaran'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_pelanggaran'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nip_pelapor">Pelapor</label>
        <select data-search-select data-placeholder="Pilih Pelapor" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="nip_pelapor" name="nip_pelapor" required>
            <option value="" selected disabled>Pilih Pelapor</option>
            <?php while($opt = mysqli_fetch_assoc($resGuru)): ?>
                <option value="<?= $opt['nip'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_guru'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['nip'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $opt['nama_guru'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['nip'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_tahun_ajaran">Tahun Ajaran</label>
        <select data-search-select data-placeholder="Pilih Tahun Ajaran" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_tahun_ajaran" name="id_tahun_ajaran" required>
            <option value="" selected disabled>Pilih Tahun Ajaran</option>
            <?php while($opt = mysqli_fetch_assoc($resTahunAjaran)): ?>
                <option value="<?= $opt['id_tahun'] ?>" data-label="<?= htmlspecialchars((string) ($opt['tahun'] . ' - Semester ' . $opt['semester']), ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_tahun'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) ($opt['tahun'] . ' - Semester ' . $opt['semester']), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_tahun'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="kronologi">Kronologi</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="kronologi" name="kronologi" required placeholder="Masukkan kronologi" rows="3"></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="url_bukti_foto">URL Bukti Foto</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="url_bukti_foto" name="url_bukti_foto" required placeholder="https://..." value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_kejadian">Tanggal Kejadian</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_kejadian" name="tanggal_kejadian" required placeholder="" value="">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
