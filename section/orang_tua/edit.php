<?php
    require __DIR__ . "/../../controller/orang_tua.php";

    $nik = $_GET['nik'];
    $data = show($conn, $nik);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $nik);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Orang Tua</h1>
    <p class="erp-card-subtitle">Ubah data Orang Tua pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Orang Tua">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Orang Tua</h2>
      <p class="erp-card-subtitle">Ubah data Orang Tua pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nik">NIK</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nik" name="nik" required value="<?= htmlspecialchars((string) ($data['nik'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_ortu">Nama Orang Tua</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_ortu" name="nama_ortu" required placeholder="Masukkan nama orang tua" value="<?= htmlspecialchars((string) ($data['nama_ortu'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="no_hp">No HP</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="no_hp" name="no_hp" required placeholder="Masukkan nomor HP" value="<?= htmlspecialchars((string) ($data['no_hp'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="md:col-span-2">
        <label class="mb-1.5 block text-[12px] font-semibold" for="alamat">Alamat</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="alamat" name="alamat" required placeholder="Masukkan alamat" rows="3"><?= htmlspecialchars((string) ($data['alamat'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
