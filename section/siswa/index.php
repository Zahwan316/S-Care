<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';
    require __DIR__ . '/../../controller/session.php';

     $header_table = ['NIS', 'Nama Siswa', 'Jenis Kelamin', 'Alamat', 'NIK Ortu', 'Kelas', 'Total Poin Pelanggaran', 'Total Poin Prestasi', 'Aksi'];

    $role = strtolower((string)($ROLE ?? $_SESSION['role'] ?? ''));
    $jabatan = strtolower((string)($JABATAN ?? $_SESSION['jabatan'] ?? ''));
    $nip = (string)($NIP ?? $_SESSION['nip'] ?? '');

    // fallback untuk session lama yang belum menyimpan jabatan/nip dengan benar
    if($role === 'guru' && ($jabatan === '' || $jabatan === '-') && $nip !== '' && $nip !== '-'){
        $rg = mysqli_query($conn, "SELECT jabatan FROM guru WHERE nip = '$nip' LIMIT 1");
        $gg = $rg ? mysqli_fetch_assoc($rg) : null;
        if(!empty($gg['jabatan'])){
            $jabatan = strtolower((string)$gg['jabatan']);
        }
    }

    if(($role === 'guru' && $jabatan === 'wali_kelas') || ($role == 'guru' && $jabatan == 'bk')){
        $sql_kelas = "SELECT kelas.id_kelas FROM kelas WHERE kelas.id_wali_kelas = '$nip' LIMIT 1";
        $res_kelas = mysqli_query($conn, $sql_kelas);
        $kelas = $res_kelas ? mysqli_fetch_assoc($res_kelas) : null;
        $id_kelas_wali = $kelas['id_kelas'] ?? 0;

        $sql = "SELECT siswa.nis, siswa.nama_siswa, siswa.jenis_kelamin,
                siswa.alamat, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi,
                kelas.nama_kelas, orang_tua.nama_ortu, siswa.nik_ortu
                FROM siswa 
                INNER JOIN orang_tua ON siswa.nik_ortu = orang_tua.nik
                INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas               
                WHERE siswa.id_kelas = '$id_kelas_wali'
                ORDER BY siswa.created_at ASC
                ;";
        $result = mysqli_query($conn, $sql);
    }
    else if($role === 'admin'){
        $sql = "SELECT siswa.nis, siswa.nama_siswa, siswa.jenis_kelamin,
                siswa.alamat, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi,
                kelas.nama_kelas, orang_tua.nama_ortu, siswa.nik_ortu
                FROM siswa 
                INNER JOIN orang_tua ON siswa.nik_ortu = orang_tua.nik
                INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas                            
                ORDER BY siswa.created_at ASC
                ;";
        $result = mysqli_query($conn, $sql);
    }
    else if($role === 'guru' && $jabatan === 'mapel'){
        $sql = "SELECT siswa.nis, siswa.nama_siswa, siswa.jenis_kelamin,
                siswa.alamat, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi,
                kelas.nama_kelas, orang_tua.nama_ortu, siswa.nik_ortu
                FROM siswa 
                INNER JOIN orang_tua ON siswa.nik_ortu = orang_tua.nik
                INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas
                WHERE 1=0";
        $result = mysqli_query($conn, $sql);
    }
    else {
        $sql = "SELECT siswa.nis, siswa.nama_siswa, siswa.jenis_kelamin,
                siswa.alamat, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi,
                kelas.nama_kelas, orang_tua.nama_ortu, siswa.nik_ortu
                FROM siswa 
                INNER JOIN orang_tua ON siswa.nik_ortu = orang_tua.nik
                INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas
                WHERE 1=0";
        $result = mysqli_query($conn, $sql);
    }

    if(!$result){
        $result = mysqli_query($conn, "SELECT siswa.nis, siswa.nama_siswa, siswa.jenis_kelamin, siswa.alamat, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi, kelas.nama_kelas, orang_tua.nama_ortu, siswa.nik_ortu FROM siswa INNER JOIN orang_tua ON siswa.nik_ortu = orang_tua.nik INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE 1=0");
    }
    
    
   
?>


    <section class="erp-card erp-table-card" aria-label="Siswa">
      <div class="erp-card-header">
        <div>
          <h2 class="erp-card-title font-bold">Siswa</h2>
          <p class="erp-card-subtitle">
            <?php if($role === 'guru' && $jabatan === 'wali_kelas'): ?>
              Data siswa di kelas yang Anda wali-kelasi
            <?php elseif($role === 'guru' && $jabatan === 'mapel'): ?>
              Guru mapel tidak memiliki akses daftar siswa. Gunakan menu Prestasi/Pelanggaran untuk riwayat yang Anda input.
            <?php else: ?>
              Data siswa pada sekolah ini
            <?php endif; ?>
          </p>
        </div>
        <div>
            <?php if(!($role === 'guru' && $jabatan === 'mapel')): ?>
            <a href="?type=add"><button class='erp-button'>Tambah Siswa</button></a>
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
              <td class='capitalize'><?= $row['jenis_kelamin'] ?></td>
              <td><?= $row['alamat'] ?></td>
              <td><?= $row['nik_ortu'] ?></td>
              <td><?= $row['nama_kelas'] ?></td>
              <td><?= $row['total_poin_pelanggaran'] ?></td>
              <td><?= $row['total_poin_prestasi'] ?></td>
              <td>
                <div class="erp-action-cell">
                  <a class="erp-action-button" href="?type=show&nis=<?= $row['nis'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
                  <a class="erp-action-button" href="?type=edit&nis=<?= $row['nis'] ?>" title="Edit" aria-label="Edit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
                  <a class="erp-action-button erp-action-button--danger" href="?type=delete&nis=<?= $row['nis'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="?type=delete&nis=<?= $row['nis'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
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
