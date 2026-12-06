<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    $sql = "SELECT kelas.id_kelas, kelas.nama_kelas, kelas.tingkat, guru.nama_guru, jurusan.nama_jurusan FROM kelas
            INNER JOIN guru ON kelas.id_wali_kelas = guru.nip
            INNER JOIN jurusan ON kelas.id_jurusan = jurusan.id_jurusan
            ;
            ";
    $result = mysqli_query($conn, $sql);
    $header_table = ['Nama Kelas', 'Jurusan', 'Tingkat', 'Nama Wali Kelas', 'Aksi'];
?>


    <section class="erp-card erp-table-card" aria-label="Daftar akun">
      <div class="erp-card-header">
        <div>
          <h2 class="erp-card-title font-bold">Kelas</h2>
          <p class="erp-card-subtitle">Kelas pada sekolah ini</p>
        </div>
        <div>
            <a href="?type=add"><button class='erp-button' data-success-toast="ditambahkan">Tambah Kelas</button></a>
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
            <tr class=''>
              <td><?= $row['nama_kelas'] ?></td>
              <td><?= $row['nama_jurusan'] ?></td>           
              <td><?= $row['tingkat'] ?></td>
              <td><?= $row['nama_guru'] ?></td>            
              <td>
                <div class="erp-action-cell">
                  <a class="erp-action-button" href="?type=show&id_kelas=<?= (int) $row['id_kelas'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
                  <a class="erp-action-button" href="?type=edit&id_kelas=<?= (int) $row['id_kelas'] ?>" title="Edit" aria-label="Edit" data-success-toast="diedit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
                  <a class="erp-action-button erp-action-button--danger" href="?type=delete&id_kelas=<?= $row['id_kelas'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="?type=delete&id_kelas=<?= $row['id_kelas'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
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
