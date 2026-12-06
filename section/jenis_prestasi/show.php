<?php
    require __DIR__ . "/../../controller/jenis_prestasi.php";

    $id_prestasi = $_GET['id_prestasi'];
    $data = show($conn, $id_prestasi);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Jenis Prestasi</h1>
    <p class="erp-card-subtitle">Informasi data jenis prestasi yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Jenis Prestasi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Jenis Prestasi</h2>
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
            <td>ID Prestasi</td>
            <td><?= htmlspecialchars((string) ($data['id_prestasi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Nama Prestasi</td>
            <td><?= htmlspecialchars((string) ($data['nama_prestasi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Tingkat</td>
            <td><?= htmlspecialchars((string) ($data['tingkat'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Poin Penghargaan</td>
            <td><?= htmlspecialchars((string) ($data['poin_penghargaan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
