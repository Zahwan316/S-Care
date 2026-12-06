<?php
    require __DIR__ . "/../../controller/user.php";

    $id_user = $_GET['id_user'];
    $data = show($conn, $id_user);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail User</h1>
    <p class="erp-card-subtitle">Informasi data user yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail User">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">User</h2>
      <p class="erp-card-subtitle">Data tersimpan di sistem</p>
    </div>
  </div>

  <div class="erp-table-wrap">
    <table class="erp-table">
      <thead>
        <tr><th scope="col">Keterangan</th><th scope="col">Nilai</th></tr>
      </thead>
      <tbody>
          <tr>
            <td>ID User</td>
            <td><?= htmlspecialchars((string) ($data['id_user'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Username</td>
            <td><?= htmlspecialchars((string) ($data['username'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Email</td>
            <td><?= htmlspecialchars((string) ($data['email'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Role</td>
            <td><?= htmlspecialchars((string) ($data['role'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Dibuat</td>
            <td><?= htmlspecialchars((string) ($data['created_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Diperbarui</td>
            <td><?= htmlspecialchars((string) ($data['updated_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
      </tbody>
    </table>
  </div>
</section>
