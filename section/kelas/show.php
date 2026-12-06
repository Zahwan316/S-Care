<?php 
    require __DIR__ . "/../../controller/kelas.php";
    
    $id_kelas = $_GET['id_kelas'];
    $data = show($conn, $id_kelas);
    
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Kelas</h1>
    <p class="erp-card-subtitle">Informasi data kelas yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="/view/kelas.php">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Kelas">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Kelas</h2>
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
            <td>ID Kelas</td>
            <td><?= htmlspecialchars((string) ($data['id_kelas'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Jurusan</td>
            <td><?= htmlspecialchars((string) ($data['nama_jurusan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Nama Kelas</td>
            <td><?= htmlspecialchars((string) ($data['nama_kelas'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Tingkat</td>
            <td><?= htmlspecialchars((string) ($data['tingkat'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Wali Kelas</td>
            <td><?= htmlspecialchars((string) ($data['nama_guru'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
