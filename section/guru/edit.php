<?php
    require __DIR__ . "/../../controller/guru.php";

    $nip = $_GET['nip'];
    $data = show($conn, $nip);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $nip);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Guru</h1>
    <p class="erp-card-subtitle">Ubah data Guru pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Guru">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Guru</h2>
      <p class="erp-card-subtitle">Ubah data Guru pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nip">NIP</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nip" name="nip" required value="<?= htmlspecialchars((string) ($data['nip'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_guru">Nama Guru</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_guru" name="nama_guru" required placeholder="Masukkan nama guru" value="<?= htmlspecialchars((string) ($data['nama_guru'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="jabatan">Jabatan</label>
        <select data-search-select data-placeholder="Pilih jabatan" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="jabatan" name="jabatan" required>
          <option value="" disabled <?= (string) ($data['jabatan'] ?? '') === '' ? 'selected' : '' ?>>Pilih jabatan</option>
          <option value="mapel" <?= (string) ($data['jabatan'] ?? '') === 'mapel' ? 'selected' : '' ?>>Mapel</option>
          <option value="bk" <?= (string) ($data['jabatan'] ?? '') === 'bk' ? 'selected' : '' ?>>BK</option>
          <option value="wali_kelas" <?= (string) ($data['jabatan'] ?? '') === 'wali_kelas' ? 'selected' : '' ?>>Wali Kelas</option>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
