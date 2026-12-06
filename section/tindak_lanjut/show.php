<?php
    require __DIR__ . "/../../controller/tindak_lanjut.php";

    $id_tindak_lanjut = $_GET['id_tindak_lanjut'];
    $data = show($conn, $id_tindak_lanjut);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Tindak Lanjut</h1>
    <p class="erp-card-subtitle">Informasi data tindak lanjut yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Tindak Lanjut">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tindak Lanjut</h2>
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
            <td>ID Tindak Lanjut</td>
            <td><?= htmlspecialchars((string) ($data['id_tindak_lanjut'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Guru BK</td>
            <td><?= htmlspecialchars((string) ($data['guru_bk'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Siswa</td>
            <td><?= htmlspecialchars((string) ($data['nama_siswa'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Sanksi</td>
            <td><?= htmlspecialchars((string) ($data['tindakan_sanksi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Tanggal Panggilan</td>
            <td><?= htmlspecialchars((string) ($data['tanggal_panggilan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Hasil Konseling</td>
            <td><?= htmlspecialchars((string) ($data['hasil_konseling'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Status Selesai</td>
            <td><?= htmlspecialchars((string) ($data['status_selesai'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
