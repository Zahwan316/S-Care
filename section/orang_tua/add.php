<?php
    require __DIR__ . '/../../controller/orang_tua.php';

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Orang Tua</h1>
    <p class="erp-card-subtitle">Formulir data Orang Tua</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Orang Tua">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Orang Tua</h2>
      <p class="erp-card-subtitle">Formulir data Orang Tua</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nik">NIK</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nik" name="nik" required placeholder="Masukkan NIK" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_ortu">Nama Orang Tua</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_ortu" name="nama_ortu" required placeholder="Masukkan nama orang tua" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="no_hp">No HP</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="no_hp" name="no_hp" required placeholder="Masukkan nomor HP" value="">
      </div>
      <div class="md:col-span-2">
        <label class="mb-1.5 block text-[12px] font-semibold" for="alamat">Alamat</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="alamat" name="alamat" required placeholder="Masukkan alamat" rows="3"></textarea>
      </div>
      <div class="md:col-span-2 rounded-lg border border-line bg-active px-3 py-2 text-[12px] text-muted">
        Akun user orang tua akan dibuat otomatis saat data disimpan (username: <span class="font-semibold">ortu_&lt;NIK&gt;</span>, password default: <span class="font-semibold">123456</span>).
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
