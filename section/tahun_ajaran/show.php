<?php
    require __DIR__ . "/../../controller/tahun_ajaran.php";

    $id_tahun = $_GET['id_tahun'] ?? 0;
    $data = show($conn, $id_tahun);
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Tahun Ajaran</h1>
    <p class="erp-card-subtitle">Informasi data tahun ajaran yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
    <a class="erp-button erp-button--primary" href="?type=edit&id_tahun=<?= $data['id_tahun'] ?? '' ?>">Edit</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail tahun ajaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tahun Ajaran <?= htmlspecialchars((string) ($data['tahun'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></h2>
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
          <td>ID Tahun Ajaran</td>
          <td><?= htmlspecialchars((string) ($data['id_tahun'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
          <td>Tahun</td>
          <td><?= htmlspecialchars((string) ($data['tahun'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
          <td>Semester</td>
          <td><?= (string) ($data['semester'] ?? '') === '1' ? 'Semester 1' : ((string) ($data['semester'] ?? '') === '2' ? 'Semester 2' : '-') ?></td>
        </tr>
        <tr>
          <td>Status Aktif</td>
          <td><?= (string) ($data['status_aktif'] ?? '') === '1' ? 'Aktif' : ((string) ($data['status_aktif'] ?? '') === '0' ? 'Tidak Aktif' : '-') ?></td>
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
