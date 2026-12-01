<?php $data = $data ?? []; ?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Detail Jenis Prestasi</h1>
    <p class="erp-card-subtitle">Informasi data jenis prestasi yang dipilih</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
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
            <td><?= (((string) ($data['tingkat'] ?? '') === 'kota' ? 'Kota' : '') . ((string) ($data['tingkat'] ?? '') === 'nasional' ? 'Nasional' : '') . ((string) ($data['tingkat'] ?? '') === 'internasional' ? 'Internasional' : '')) ?: '-' ?></td>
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
