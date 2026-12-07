<?php
    require __DIR__ . "/../../controller/orang_tua.php";

    $nik = $_GET['nik'];
    $data = show($conn, $nik);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Orang Tua</h1>
    <p class="erp-card-subtitle">Informasi data orang tua yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Orang Tua">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Orang Tua</h2>
      <p class="erp-card-subtitle">Data tersimpan di sistem</p>
    </div>
  </div>

  <div class="erp-table-wrap">
    <table class="erp-table">
      <thead>
        <tr><th scope="col">Keterangan</th><th scope="col">Nilai</th></tr>
      </thead>
      <tbody>
          <tr><td>NIK</td><td><?= htmlspecialchars((string) ($data['nik'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Nama Orang Tua</td><td><?= htmlspecialchars((string) ($data['nama_ortu'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>No HP</td><td><?= htmlspecialchars((string) ($data['no_hp'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Alamat</td><td><?= htmlspecialchars((string) ($data['alamat'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Username</td><td><?= htmlspecialchars((string) ($data['username'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Email</td><td><?= htmlspecialchars((string) ($data['email'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Dibuat</td><td><?= htmlspecialchars((string) ($data['created_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
          <tr><td>Diperbarui</td><td><?= htmlspecialchars((string) ($data['updated_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td></tr>
      </tbody>
    </table>
  </div>
</section>
