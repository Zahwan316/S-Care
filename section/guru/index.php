<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    $sql = "SELECT guru.nip, guru.nama_guru, guru.jabatan, user.username, user.email FROM guru LEFT JOIN user ON guru.id_user = user.id_user";
    $result = mysqli_query($conn, $sql);
    $header_table = ['NIP','Nama Guru','Jabatan','Username','Email','Aksi'];
?>

<section class="erp-card erp-table-card" aria-label="Guru">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Guru</h2>
      <p class="erp-card-subtitle">Data guru pada sekolah ini</p>
    </div>
    <div>
        <a href="?type=add"><button class='erp-button'>Tambah Guru</button></a>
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
          <td><?= $row['nip'] ?></td>
          <td><?= htmlspecialchars((string) $row['nama_guru']) ?></td>
          <td><?= htmlspecialchars((string) $row['jabatan']) ?></td>
          <td><?= htmlspecialchars((string) ($row['username'] ?? '-')) ?></td>
          <td><?= htmlspecialchars((string) ($row['email'] ?? '-')) ?></td>
          <td>
            <div class="erp-action-cell">
              <a class="erp-action-button" href="?type=show&nip=<?= $row['nip'] ?>" title="Lihat" aria-label="Lihat"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-eye"></use></svg></a>
              <a class="erp-action-button" href="?type=edit&nip=<?= $row['nip'] ?>" title="Edit" aria-label="Edit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-edit"></use></svg></a>
              <a class="erp-action-button erp-action-button--danger" href="?type=delete&nip=<?= $row['nip'] ?>" title="Hapus" aria-label="Hapus" data-confirm-delete data-delete-url="?type=delete&nip=<?= $row['nip'] ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-trash"></use></svg></a>
            </div>
          </td>
        </tr>
        <?php endwhile ?>
      </tbody>
    </table>
  </div>
</section>
