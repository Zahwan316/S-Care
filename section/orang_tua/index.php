<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    $sql = "SELECT orang_tua.nik, orang_tua.nama_ortu, orang_tua.no_hp, orang_tua.alamat, user.username, user.email FROM orang_tua LEFT JOIN user ON orang_tua.id_user = user.id_user";
    $result = mysqli_query($conn, $sql);
    $header_table = ['NIK','Nama Orang Tua','No HP','Alamat','Username','Email','Aksi'];
?>

<section class="erp-card erp-table-card" aria-label="Orang Tua">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Orang Tua</h2>
      <p class="erp-card-subtitle">Data orang tua pada sekolah ini</p>
    </div>
    <div>
        <a href="?type=add"><button class='erp-button'>Tambah Orang Tua</button></a>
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
          <td><?= $row['nik'] ?></td>
          <td><?= htmlspecialchars((string) $row['nama_ortu']) ?></td>
          <td><?= htmlspecialchars((string) $row['no_hp']) ?></td>
          <td><?= htmlspecialchars((string) $row['alamat']) ?></td>
          <td><?= htmlspecialchars((string) ($row['username'] ?? '-')) ?></td>
          <td><?= htmlspecialchars((string) ($row['email'] ?? '-')) ?></td>
          <td>
            <div class="erp-action-cell">
              <a class="erp-action-button" href="?type=show&nik=<?= $row['nik'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
              <a class="erp-action-button" href="?type=edit&nik=<?= $row['nik'] ?>" title="Edit" aria-label="Edit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
              <a class="erp-action-button erp-action-button--danger" href="?type=delete&nik=<?= $row['nik'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="?type=delete&nik=<?= $row['nik'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
            </div>
          </td>
        </tr>
        <?php endwhile ?>
      </tbody>
    </table>
  </div>
</section>
