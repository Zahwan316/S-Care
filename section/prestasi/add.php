<?php
    require __DIR__ . '/../../controller/prestasi.php';
    require __DIR__ . '/../../controller/session.php';
    $role = strtolower((string)($ROLE ?? $_SESSION['role'] ?? ''));
    $jabatan = strtolower((string)($JABATAN ?? $_SESSION['jabatan'] ?? ''));
    $nip = (string)($NIP ?? $_SESSION['nip'] ?? '');
    if($role === 'guru' && ($jabatan === '' || $jabatan === '-') && $nip !== '' && $nip !== '-'){
        $rg = mysqli_query($conn, "SELECT jabatan FROM guru WHERE nip = '$nip' LIMIT 1");
        $gg = $rg ? mysqli_fetch_assoc($rg) : null;
        if(!empty($gg['jabatan'])){ $jabatan = strtolower((string)$gg['jabatan']); }
    }

    $id_kelas_wali = null;
    if($role == 'guru' && $jabatan === 'wali_kelas'){
        $resKelasWali = mysqli_query($conn, "SELECT id_kelas FROM kelas WHERE id_wali_kelas = '$nip' LIMIT 1");
        $kelasWali = mysqli_fetch_assoc($resKelasWali);
        $id_kelas_wali = $kelasWali['id_kelas'] ?? 0;
        $resSiswa = mysqli_query($conn, "SELECT nis, nama_siswa FROM siswa WHERE id_kelas = '$id_kelas_wali'");
    } else {
        $resSiswa = getSiswa($conn);
    }

    $resJenisPrestasi = getJenisPrestasi($conn);
    $resTahunAjaran = getTahunAjaran($conn);

    if(isset($_POST['submit_button'])){
        if($role == 'guru' && $jabatan === 'wali_kelas'){
            $nisPost = (int) ($_POST['nis'] ?? 0);
            $cek = mysqli_query($conn, "SELECT nis FROM siswa WHERE nis = '$nisPost' AND id_kelas = '$id_kelas_wali' LIMIT 1");
            if(!mysqli_fetch_assoc($cek)){
                header('location:/view/prestasi.php?error=akses');
                exit;
            }
        }
        if($role === 'guru'){
            $_POST['nip_pencatat'] = $nip;
        }
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Prestasi</h1>
    <p class="erp-card-subtitle">Formulir data Prestasi</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Prestasi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Prestasi</h2>
      <p class="erp-card-subtitle">Formulir data Prestasi</p>
    </div>
  </div>

  <form action="" method="post" enctype="multipart/form-data" class="mt-6">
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
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_prestasi">Jenis Prestasi</label>
        <select data-search-select data-placeholder="Pilih Jenis Prestasi" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_prestasi" name="id_prestasi" required>
            <option value="" selected disabled>Pilih Jenis Prestasi</option>
            <?php while($opt = mysqli_fetch_assoc($resJenisPrestasi)): ?>
                <option value="<?= $opt['id_prestasi'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_prestasi'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_prestasi'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $opt['nama_prestasi'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['tingkat'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_tahun_ajar">Tahun Ajaran</label>
        <select data-search-select data-placeholder="Pilih Tahun Ajaran" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_tahun_ajar" name="id_tahun_ajar" required>
            <option value="" selected disabled>Pilih Tahun Ajaran</option>
            <?php while($opt = mysqli_fetch_assoc($resTahunAjaran)): ?>
                <option value="<?= $opt['id_tahun'] ?>" data-label="<?= htmlspecialchars((string) ($opt['tahun'] . ' - Semester ' . $opt['semester']), ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_tahun'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) ($opt['tahun'] . ' - Semester ' . $opt['semester']), ENT_QUOTES, 'UTF-8') ?> </option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_prestasi">Tanggal Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_prestasi" name="tanggal_prestasi" required value="">
      </div>
      <div class="md:col-span-2">
        <label class="mb-1.5 block text-[12px] font-semibold" for="keterangan">Keterangan</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="keterangan" name="keterangan" required placeholder="Masukkan keterangan" rows="3"></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="url_sertifikat">Link Sertifikat (opsional)</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="url" id="url_sertifikat" name="url_sertifikat" placeholder="https://..." value="">
        <p class="mt-1 text-[11px] text-muted">Isi link jika tidak upload file.</p>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="file_sertifikat">Upload File / Foto (opsional)</label>
        <input class="block w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none file:mr-3 file:rounded-md file:border-0 file:bg-active file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-ink focus:border-primary" type="file" id="file_sertifikat" name="file_sertifikat" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,image/*,.pdf" data-file-preview="preview-sertifikat">
        <p class="mt-1 text-[11px] text-muted">Bisa upload file/foto, atau cukup isi link di atas. Format: JPG, PNG, WEBP, GIF, PDF.</p>
        <div id="preview-sertifikat"></div>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
