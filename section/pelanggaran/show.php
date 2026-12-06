<?php
    require __DIR__ . "/../../controller/pelanggaran.php";

    $id_catat_pelanggaran = $_GET['id_catat_pelanggaran'];
    $data = show($conn, $id_catat_pelanggaran);
    $bukti = (string) ($data['url_bukti_foto'] ?? '');
    $ext = strtolower(pathinfo($bukti, PATHINFO_EXTENSION));
    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);

?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Pelanggaran</h1>
    <p class="erp-card-subtitle">Informasi data pelanggaran yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Detail Pelanggaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Pelanggaran</h2>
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
            <td>ID Catat Pelanggaran</td>
            <td><?= htmlspecialchars((string) ($data['id_catat_pelanggaran'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Siswa</td>
            <td><?= htmlspecialchars((string) ($data['nama_siswa'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Jenis Pelanggaran</td>
            <td><?= htmlspecialchars((string) ($data['nama_pelanggaran'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Pelapor</td>
            <td><?= htmlspecialchars((string) ($data['pelapor'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Tahun Ajaran</td>
            <td><?= htmlspecialchars((string) ($data['tahun'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Kronologi</td>
            <td><?= htmlspecialchars((string) ($data['kronologi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
          <tr>
            <td>Foto Bukti</td>
            <td>
              <?php if($bukti !== ''): ?>
                <?php if($isImage): ?>
                  <a href="<?= htmlspecialchars($bukti, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">
                    <img src="<?= htmlspecialchars($bukti, ENT_QUOTES, 'UTF-8') ?>" alt="Bukti pelanggaran" class="max-h-72 w-auto rounded-lg border border-line object-contain bg-white">
                  </a>
                  <div class="mt-2">
                    <a class="text-[12px] font-semibold text-primary underline" href="<?= htmlspecialchars($bukti, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Buka foto</a>
                  </div>
                <?php else: ?>
                  <a class="erp-button" href="<?= htmlspecialchars($bukti, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Lihat File</a>
                <?php endif; ?>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
          </tr>
          <tr>
            <td>Tanggal Kejadian</td>
            <td><?= htmlspecialchars((string) ($data['tanggal_kejadian'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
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
