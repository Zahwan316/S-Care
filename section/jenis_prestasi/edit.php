<?php
    require __DIR__ . "/../../controller/jenis_prestasi.php";

    $id_prestasi = $_GET['id_prestasi'];
    $data = show($conn, $id_prestasi);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $id_prestasi);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Jenis Prestasi</h1>
    <p class="erp-card-subtitle">Ubah data Jenis Prestasi pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Jenis Prestasi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Jenis Prestasi</h2>
      <p class="erp-card-subtitle">Ubah data Jenis Prestasi pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_prestasi">ID Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_prestasi" name="id_prestasi" required placeholder="Masukkan ID prestasi" value="<?= htmlspecialchars((string) ($data['id_prestasi'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_prestasi">Nama Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_prestasi" name="nama_prestasi" required placeholder="Masukkan nama prestasi" value="<?= htmlspecialchars((string) ($data['nama_prestasi'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tingkat">Tingkat</label>
        <select data-search-select data-placeholder="Pilih tingkat" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="tingkat" name="tingkat" required>
          <option value="" disabled <?= (string) ($data['tingkat'] ?? '') === '' ? 'selected' : '' ?>>Pilih tingkat</option>
          <option value="kota" <?= (string) ($data['tingkat'] ?? '') === 'kota' ? 'selected' : '' ?>>Kota</option>
          <option value="nasional" <?= (string) ($data['tingkat'] ?? '') === 'nasional' ? 'selected' : '' ?>>Nasional</option>
          <option value="internasional" <?= (string) ($data['tingkat'] ?? '') === 'internasional' ? 'selected' : '' ?>>Internasional</option>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="poin_penghargaan">Poin Penghargaan</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="poin_penghargaan" name="poin_penghargaan" required placeholder="0" value="<?= htmlspecialchars((string) ($data['poin_penghargaan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
