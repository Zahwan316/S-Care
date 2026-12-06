<?php
    require __DIR__ . "/../../controller/jenis_pelanggaran.php";

    $id_pelanggaran = $_GET['id_pelanggaran'];
    $data = show($conn, $id_pelanggaran);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Jenis Pelanggaran</h1>
    <p class="erp-card-subtitle">Informasi data jenis pelanggaran yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Jenis Pelanggaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Jenis Pelanggaran</h2>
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
            <td>ID Pelanggaran</td>
            <td><?= htmlspecialchars((string) ($data['id_pelanggaran'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Kategori</td>
            <td><?= htmlspecialchars((string) ($data['nama_kategori'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Bobot Poin</td>
            <td><?= htmlspecialchars((string) ($data['bobot_poin'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Nama Pelanggaran</td>
            <td><?= htmlspecialchars((string) ($data['nama_pelanggaran'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
