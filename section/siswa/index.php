<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    $sql = "SELECT siswa.nis, siswa.nama_siswa, siswa.jenis_kelamin,
            siswa.alamat, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi,
            kelas.nama_kelas, orang_tua.nama_ortu, siswa.nik_ortu
            FROM siswa 
            INNER JOIN orang_tua ON siswa.nik_ortu = orang_tua.nik
            INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas;
            ";
    $result = mysqli_query($conn, $sql);
    $header_table = ['NIS', 'Nama Siswa', 'Jenis Kelamin', 'Alamat', 'NIK Ortu', 'Kelas','Total Poin Pelanggaran', 'Total Poin Prestasi', 'Aksi'];
?>


    <section class="erp-card erp-table-card" aria-label="Daftar akun">
      <div class="erp-card-header">
        <div>
          <h2 class="erp-card-title font-bold">Daftar Siswa</h2>
          <p class="erp-card-subtitle">Siswa yang terdaftar pada sekolah ini</p>
        </div>
        <div>
            <a href="?type=add"><button class='erp-button' data-success-toast="ditambahkan">Tambah Siswa</button></a>
        </div>
      </div>
    
      <div class="erp-table-wrap">
        <table class="erp-table">
          <thead>
            <tr>
                <?php $i=0; while($i < count($header_table)): ?>
                    <th scope="col"><?= $header_table[$i] ?></th>
                    <!--<th scope="col">NIS</th>
                    <th scope="col">Nama Siswa</th>
                    <th scope="col">Jenis Kelamin</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">NIK Ortu</th>
                    <th scope="col">Nama Kelas</th>
                    <th scope="col">Total Poin Pelanggaran</th>
                    <th scope="col">Total Poin Prestasi</th>
                    <th scope="col" >Aksi</th>-->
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
                  <a class="erp-action-button" href="?type=show&nis=<?= (int) $row['nis'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
                  <a class="erp-action-button" href="?type=edit&nis=<?= (int) $row['nis'] ?>" title="Edit" aria-label="Edit" data-success-toast="diedit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
                  <a class="erp-action-button erp-action-button--danger" href="#" title="Hapus" aria-label="Hapus" data-confirm-delete><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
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
