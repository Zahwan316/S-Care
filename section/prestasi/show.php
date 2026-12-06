<?php
    require __DIR__ . "/../../controller/prestasi.php";

    $id_catat_prestasi = $_GET['id_catat_prestasi'];
    $data = show($conn, $id_catat_prestasi);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Prestasi</h1>
    <p class="erp-card-subtitle">Informasi data prestasi yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Prestasi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Prestasi</h2>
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
            <td>ID Catat Prestasi</td>
            <td><?= htmlspecialchars((string) ($data['id_catat_prestasi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Siswa</td>
            <td><?= htmlspecialchars((string) ($data['nama_siswa'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Jenis Prestasi</td>
            <td><?= htmlspecialchars((string) ($data['nama_prestasi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Tahun Ajaran</td>
            <td><?= htmlspecialchars((string) ($data['tahun'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Keterangan</td>
            <td><?= htmlspecialchars((string) ($data['keterangan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>URL Sertifikat</td>
            <td><?= htmlspecialchars((string) ($data['url_sertifikat'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Tanggal Prestasi</td>
            <td><?= htmlspecialchars((string) ($data['tanggal_prestasi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
