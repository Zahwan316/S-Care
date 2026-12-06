<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    $sql = "SELECT catat_prestasi.id_catat_prestasi, siswa.nis, siswa.nama_siswa, jenis_prestasi.nama_prestasi,
            jenis_prestasi.tingkat, jenis_prestasi.poin_penghargaan,
            tahun_ajaran.tahun, catat_prestasi.tanggal_prestasi, catat_prestasi.keterangan
            FROM catat_prestasi
            INNER JOIN siswa ON catat_prestasi.nis = siswa.nis
            INNER JOIN jenis_prestasi ON catat_prestasi.id_prestasi = jenis_prestasi.id_prestasi
            INNER JOIN tahun_ajaran ON catat_prestasi.id_tahun_ajar = tahun_ajaran.id_tahun
            ;";
    $result = mysqli_query($conn, $sql);
    $header_table = ['NIS', 'Nama Siswa', 'Nama Prestasi', 'Tingkat', 'Poin', 'Tahun', 'Tanggal', 'Keterangan', 'Aksi'];
?>


    <section class="erp-card erp-table-card" aria-label="Prestasi">
      <div class="erp-card-header">
        <div>
          <h2 class="erp-card-title font-bold">Prestasi</h2>
          <p class="erp-card-subtitle">Data prestasi pada sekolah ini</p>
        </div>
        <div>
            <a href="?type=add"><button class='erp-button'>Tambah Prestasi</button></a>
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
              <td><?= $row['nama_prestasi'] ?></td>
              <td class='capitalize'><?= $row['tingkat'] ?></td>
              <td><?= $row['poin_penghargaan'] ?></td>
              <td><?= $row['tahun'] ?></td>
              <td><?= $row['tanggal_prestasi'] ?></td>
              <td><?= $row['keterangan'] ?></td>
              <td>
                <div class="erp-action-cell">
                  <a class="erp-action-button" href="?type=show&id_catat_prestasi=<?= $row['id_catat_prestasi'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
                  <a class="erp-action-button" href="?type=edit&id_catat_prestasi=<?= $row['id_catat_prestasi'] ?>" title="Edit" aria-label="Edit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
                  <a class="erp-action-button erp-action-button--danger" href="?type=delete&id_catat_prestasi=<?= $row['id_catat_prestasi'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="?type=delete&id_catat_prestasi=<?= $row['id_catat_prestasi'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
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
