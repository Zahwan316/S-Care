<?php
    require __DIR__ . '/../../controller/pelanggaran.php';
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

    $resJenisPelanggaran = getJenisPelanggaran($conn);
    if($role === 'guru'){
        $resGuru = mysqli_query($conn, "SELECT nip, nama_guru FROM guru WHERE nip = '$nip'");
    } else {
        $resGuru = getGuru($conn);
    }
    $resTahunAjaran = getTahunAjaran($conn);

    if(isset($_POST['submit_button'])){
        if($role == 'guru' && $jabatan === 'wali_kelas'){
            $nisPost = (int) ($_POST['nis'] ?? 0);
            $cek = mysqli_query($conn, "SELECT nis FROM siswa WHERE nis = '$nisPost' AND id_kelas = '$id_kelas_wali' LIMIT 1");
            if(!mysqli_fetch_assoc($cek)){
                header('location:/view/pelanggaran.php?error=akses');
                exit;
            }
        }
        if($role === 'guru'){
            $_POST['nip_pelapor'] = $nip;
        }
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
        <?php if($ROLE == 'Guru'): $guruLogin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nip, nama_guru FROM guru WHERE nip = '$nip' LIMIT 1")); ?>
          <input type="hidden" name="nip_pelapor" value="<?= htmlspecialchars((string)($guruLogin['nip'] ?? $nip), ENT_QUOTES, 'UTF-8') ?>">
          <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none" type="text" value="<?= htmlspecialchars((string)(($guruLogin['nama_guru'] ?? 'Guru') . ' - ' . ($guruLogin['nip'] ?? $nip)), ENT_QUOTES, 'UTF-8') ?>" readonly>
        <?php else: ?>
        <select data-search-select data-placeholder="Pilih Pelapor" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="nip_pelapor" name="nip_pelapor" required>
            <option value="" selected disabled>Pilih Pelapor</option>
            <?php while($opt = mysqli_fetch_assoc($resGuru)): ?>
                <option value="<?= $opt['nip'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_guru'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['nip'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $opt['nama_guru'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['nip'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
        <?php endif; ?>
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
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_kejadian">Tanggal Kejadian</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_kejadian" name="tanggal_kejadian" required value="">
      </div>
      <div class="md:col-span-2">
        <label class="mb-1.5 block text-[12px] font-semibold" for="kronologi">Kronologi</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="kronologi" name="kronologi" required placeholder="Masukkan kronologi" rows="3"></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="url_bukti_foto">Link Bukti Foto (opsional)</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="url" id="url_bukti_foto" name="url_bukti_foto" placeholder="https://..." value="">
        <p class="mt-1 text-[11px] text-muted">Isi link jika tidak upload foto.</p>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="file_bukti_foto">Upload Foto (opsional)</label>
        <input class="block w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none file:mr-3 file:rounded-md file:border-0 file:bg-active file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-ink focus:border-primary" type="file" id="file_bukti_foto" name="file_bukti_foto" accept=".jpg,.jpeg,.png,.gif,.webp,image/*" data-file-preview="preview-bukti-foto">
        <p class="mt-1 text-[11px] text-muted">Bisa upload foto, atau cukup isi link di atas. Format: JPG, PNG, WEBP, GIF.</p>
        <div id="preview-bukti-foto"></div>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
