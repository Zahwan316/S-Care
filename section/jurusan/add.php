<?php
    require __DIR__ . '/../../controller/jurusan.php';

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Jurusan</h1>
    <p class="erp-card-subtitle">Formulir data Jurusan</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Jurusan">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Jurusan</h2>
      <p class="erp-card-subtitle">Formulir data Jurusan</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_jurusan">Nama Jurusan</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_jurusan" name="nama_jurusan" required placeholder="Masukkan nama jurusan" value="">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
