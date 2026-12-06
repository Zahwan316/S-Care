<?php
    require __DIR__ . "/../../controller/jurusan.php";

    $id_jurusan = $_GET['id_jurusan'];
    $data = show($conn, $id_jurusan);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Jurusan</h1>
    <p class="erp-card-subtitle">Informasi data jurusan yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Jurusan">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Jurusan</h2>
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
            <td>ID Jurusan</td>
            <td><?= htmlspecialchars((string) ($data['id_jurusan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Nama Jurusan</td>
            <td><?= htmlspecialchars((string) ($data['nama_jurusan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
