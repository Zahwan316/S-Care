<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    $sql = "SELECT tindak_lanjut_bk.id_tindak_lanjut, siswa.nis, siswa.nama_siswa,
            guru.nama_guru AS guru_bk, aturan_sanksi.tindakan_sanksi,
            tindak_lanjut_bk.tanggal_panggilan, tindak_lanjut_bk.hasil_konseling,
            tindak_lanjut_bk.status_selesai
            FROM tindak_lanjut_bk
            INNER JOIN siswa ON tindak_lanjut_bk.nis = siswa.nis
            INNER JOIN guru ON tindak_lanjut_bk.nip_guru_bk = guru.nip
            INNER JOIN aturan_sanksi ON tindak_lanjut_bk.id_sanksi = aturan_sanksi.id_sanksi
            ;";
    $result = mysqli_query($conn, $sql);
    $header_table = ['ID', 'NIS', 'Nama Siswa', 'Guru BK', 'Sanksi', 'Tanggal Panggilan', 'Hasil Konseling', 'Status', 'Aksi'];
?>


    <section class="erp-card erp-table-card" aria-label="Tindak Lanjut">
      <div class="erp-card-header">
        <div>
          <h2 class="erp-card-title font-bold">Tindak Lanjut</h2>
          <p class="erp-card-subtitle">Data tindak lanjut pada sekolah ini</p>
        </div>
        <div>
            <a href="?type=add"><button class='erp-button'>Tambah Tindak Lanjut</button></a>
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
              <td><?= $row['id_tindak_lanjut'] ?></td>
              <td><?= $row['nis'] ?></td>
              <td><?= $row['nama_siswa'] ?></td>
              <td><?= $row['guru_bk'] ?></td>
              <td><?= $row['tindakan_sanksi'] ?></td>
              <td><?= $row['tanggal_panggilan'] ?></td>
              <td><?= $row['hasil_konseling'] ?></td>
              <td><?= $row['status_selesai'] ?></td>
              <td>
                <div class="erp-action-cell">
                  <a class="erp-action-button" href="?type=show&id_tindak_lanjut=<?= $row['id_tindak_lanjut'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
                  <a class="erp-action-button" href="?type=edit&id_tindak_lanjut=<?= $row['id_tindak_lanjut'] ?>" title="Edit" aria-label="Edit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
                  <a class="erp-action-button erp-action-button--danger" href="?type=delete&id_tindak_lanjut=<?= $row['id_tindak_lanjut'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="?type=delete&id_tindak_lanjut=<?= $row['id_tindak_lanjut'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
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
