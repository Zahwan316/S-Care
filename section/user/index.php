<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    $sql = "SELECT id_user, username, email, role, created_at FROM user;";
    $result = mysqli_query($conn, $sql);
    $header_table = ['ID', 'Username', 'Email', 'Role', 'Dibuat', 'Aksi'];
?>


    <section class="erp-card erp-table-card" aria-label="User">
      <div class="erp-card-header">
        <div>
          <h2 class="erp-card-title font-bold">User</h2>
          <p class="erp-card-subtitle">Data user pada sekolah ini</p>
        </div>
        <div>
            <a href="?type=add"><button class='erp-button'>Tambah User</button></a>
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
              <td><?= $row['id_user'] ?></td>
              <td><?= $row['username'] ?></td>
              <td><?= $row['email'] ?></td>
              <td><?= $row['role'] ?></td>
              <td><?= $row['created_at'] ?></td>
              <td>
                <div class="erp-action-cell">
                  <a class="erp-action-button" href="?type=show&id_user=<?= $row['id_user'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
                  <a class="erp-action-button" href="?type=edit&id_user=<?= $row['id_user'] ?>" title="Edit" aria-label="Edit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
                  <a class="erp-action-button erp-action-button--danger" href="?type=delete&id_user=<?= $row['id_user'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="?type=delete&id_user=<?= $row['id_user'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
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
