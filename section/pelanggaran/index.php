<?php
    require __DIR__ . '/../../controller/access.php';
    require __DIR__ . '/../../controller/session.php';
    require __DIR__ . '/../../controller/pelanggaran.php';
    $role = strtolower((string)($ROLE ?? $_SESSION['role'] ?? ''));
    $jabatan = strtolower((string)($JABATAN ?? $_SESSION['jabatan'] ?? ''));
    $nip = (string)($NIP ?? $_SESSION['nip'] ?? '');
    $nik = (string)($NIK ?? $_SESSION['nik'] ?? '');
    $nis = (string)($NIS ?? $_SESSION['nis'] ?? '');
    if($role === 'guru' && ($jabatan === '' || $jabatan === '-') && $nip !== '' && $nip !== '-'){
        $rg = mysqli_query($conn, "SELECT jabatan FROM guru WHERE nip = '$nip' LIMIT 1");
        $gg = $rg ? mysqli_fetch_assoc($rg) : null;
        if(!empty($gg['jabatan'])){ $jabatan = strtolower((string)$gg['jabatan']); }
    }

    $result = index($conn, $role, $jabatan, $nip, $nik, $nis);
    $isSiswaOrOrtu = ($role === 'siswa' || $role === 'orang tua' || $role === 'orang_tua');
    $header_table = ['NIS', 'Nama Siswa', 'Pelanggaran', 'Poin', 'Pelapor', 'Tahun', 'Tanggal', 'Kronologi', 'Aksi'];
?>


    <section class="erp-card erp-table-card" aria-label="Pelanggaran">
      <div class="erp-card-header">
        <div>
          <h2 class="erp-card-title font-bold">Pelanggaran</h2>
          <p class="erp-card-subtitle">
            <?php if($role == 'guru' && $jabatan === 'wali_kelas'): ?>
              Data pelanggaran siswa di kelas yang Anda wali-kelasi
            <?php elseif($role == 'guru' && $jabatan === 'mapel'): ?>
              Riwayat pelanggaran yang Anda laporkan
            <?php elseif($role == 'orang tua' || $role == 'orang_tua'): ?>
              Data pelanggaran siswa berdasarkan orang tua
            <?php elseif($role == 'siswa'): ?>
              Data pelanggaran Anda
            <?php else: ?>
              Data pelanggaran pada sekolah ini
            <?php endif; ?>
          </p>
        </div>
        <div>
            <?php if(!$isSiswaOrOrtu): ?>
            <a href="?type=add"><button class='erp-button'>Tambah Pelanggaran</button></a>
            <?php endif; ?>
        </div>
      </div>

      <div class="erp-table-wrap">
        <table class="erp-table">
          <thead>
            <tr>
                <?php $i=0; while($i < count($header_table)): ?>
                    <th scope="col"><?= $header_table[$i] ?></th>
                <?php $i++; endwhile ?>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['nis'] ?></td>
              <td><?= $row['nama_siswa'] ?></td>
              <td><?= $row['nama_pelanggaran'] ?></td>
              <td><?= $row['bobot_poin'] ?></td>
              <td><?= $row['pelapor'] ?></td>
              <td><?= $row['tahun'] ?></td>
              <td><?= $row['tanggal_kejadian'] ?></td>
              <td><?= $row['kronologi'] ?></td>
              <td>
                <div class="erp-action-cell">
                  <a class="erp-action-button" href="?type=show&id_catat_pelanggaran=<?= $row['id_catat_pelanggaran'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
                  <?php if(!$isSiswaOrOrtu): ?>
                  <a class="erp-action-button" href="?type=edit&id_catat_pelanggaran=<?= $row['id_catat_pelanggaran'] ?>" title="Edit" aria-label="Edit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
                  <a class="erp-action-button erp-action-button--danger" href="?type=delete&id_catat_pelanggaran=<?= $row['id_catat_pelanggaran'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="?type=delete&id_catat_pelanggaran=<?= $row['id_catat_pelanggaran'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endwhile ?>

            <div class="erp-table-footer">
              <p class="erp-pagination-info">Menampilkan 1–4 dari 20 data</p>
              <nav class="erp-pagination" aria-label="Paginasi tabel">
                <a class="erp-pagination-button" href="#" aria-disabled="true" aria-label="Sebelumnya">
                  <svg class="erp-icon h-3.5 w-3.5 rotate-180" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-right"></use></svg>
                  <span>Sebelumnya</span>
                </a>
                <a class="erp-pagination-button is-active" href="#" aria-current="page">1</a>
                <a class="erp-pagination-button" href="#">2</a>
                <a class="erp-pagination-button" href="#">3</a>
                <a class="erp-pagination-button" href="#">4</a>
                <a class="erp-pagination-button" href="#">5</a>
                <a class="erp-pagination-button" href="#" aria-label="Berikutnya">
                  <span>Berikutnya</span>
                  <svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-right"></use></svg>
                </a>
              </nav>
            </div>
          </tbody>
        </table>
      </div>
    </section>
