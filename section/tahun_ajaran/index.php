<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    // Hapus data di file ini saja, lalu redirect agar toast ?success=dihapus muncul.
    if (isset($_GET['delete_id'])) {
        $deleted_id = $_GET['delete_id'];
        header("location:?type=delete&id_tahun=$deleted_id");
        exit;
    }

    $sql = "SELECT * FROM tahun_ajaran;";
    $result = mysqli_query($conn, $sql);
    $header_table = ['Tahun', 'Status Aktif', 'Semester',  'Aksi'];
?>


    <section class="erp-card erp-table-card" aria-label="Daftar akun">
      <div class="erp-card-header">
        <div>
          <h2 class="erp-card-title font-bold">Tahun Ajaran</h2>
          <p class="erp-card-subtitle">Tahun ajaran pada sekolah ini</p>
        </div>
        <div>
            <a href="?type=add">
                <button class='erp-button' data-success-toast="ditambahkan" href="">Tambah Tahun Ajaran</button>            
            </a>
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
              <td><?= $row['tahun'] ?></td>
              <td><?= $row['status_aktif'] ?></td>           
              <td><?= $row['semester'] ?></td>          
              <td>
                <div class="erp-action-cell">
                  <a class="erp-action-button" href="?type=show&id_tahun=<?= (int) $row['id_tahun'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
                  <a class="erp-action-button" href="?type=edit&id_tahun=<?=$row['id_tahun']?>" title="Edit" aria-label="Edit" data-success-toast="diedit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
                  <a class="erp-action-button erp-action-button--danger" href="/view/tahun_ajaran.php?type=index&delete_id=<?= (int) $row['id_tahun'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="/view/tahun_ajaran.php?type=index&delete_id=<?= (int) $row['id_tahun'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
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
