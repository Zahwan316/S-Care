<?php
    require __DIR__ . "/../../controller/guru.php";

    $nip = $_GET['nip'];
    $data = show($conn, $nip);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Guru</h1>
    <p class="erp-card-subtitle">Informasi data guru yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Guru">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Guru</h2>
      <p class="erp-card-subtitle">Data tersimpan di sistem</p>
    </div>
  </div>

  <div class="erp-table-wrap">
    <table class="erp-table">
      <thead>
        <tr><th scope="col">Keterangan</th><th scope="col">Nilai</th></tr>
      </thead>
      <tbody>
          <tr><td>NIP</td><td><?= htmlspecialchars((string) ($data['nip'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Nama Guru</td><td><?= htmlspecialchars((string) ($data['nama_guru'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Jabatan</td><td><?= htmlspecialchars((string) ($data['jabatan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Username</td><td><?= htmlspecialchars((string) ($data['username'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Email</td><td><?= htmlspecialchars((string) ($data['email'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Dibuat</td><td><?= htmlspecialchars((string) ($data['created_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Diperbarui</td><td><?= htmlspecialchars((string) ($data['updated_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
      </tbody>
    </table>
  </div>
</section>
