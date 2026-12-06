<?php
    require __DIR__ . "/../../controller/siswa.php";

    $nis = $_GET['nis'];
    $data = show($conn, $nis);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Siswa</h1>
    <p class="erp-card-subtitle">Informasi data siswa yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Siswa">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Siswa</h2>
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
            <td>NIS</td>
            <td><?= htmlspecialchars((string) ($data['nis'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Nama Siswa</td>
            <td><?= htmlspecialchars((string) ($data['nama_siswa'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Jenis Kelamin</td>
            <td><?= htmlspecialchars((string) ($data['jenis_kelamin'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Alamat</td>
            <td><?= htmlspecialchars((string) ($data['alamat'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Orang Tua</td>
            <td><?= htmlspecialchars((string) ($data['nama_ortu'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Kelas</td>
            <td><?= htmlspecialchars((string) ($data['nama_kelas'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Total Poin Pelanggaran</td>
            <td><?= htmlspecialchars((string) ($data['total_poin_pelanggaran'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Total Poin Prestasi</td>
            <td><?= htmlspecialchars((string) ($data['total_poin_prestasi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
