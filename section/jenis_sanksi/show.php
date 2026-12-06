<?php
    require __DIR__ . "/../../controller/jenis_sanksi.php";

    $id_sanksi = $_GET['id_sanksi'];
    $data = show($conn, $id_sanksi);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Jenis Sanksi</h1>
    <p class="erp-card-subtitle">Informasi data jenis sanksi yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Jenis Sanksi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Jenis Sanksi</h2>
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
            <td>ID Sanksi</td>
            <td><?= htmlspecialchars((string) ($data['id_sanksi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Tindakan Sanksi</td>
            <td><?= htmlspecialchars((string) ($data['tindakan_sanksi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Batas Poin Min</td>
            <td><?= htmlspecialchars((string) ($data['batas_poin_min'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Batas Poin Max</td>
            <td><?= htmlspecialchars((string) ($data['batas_poin_max'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
