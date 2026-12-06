<?php
    require __DIR__ . '/../../controller/jenis_sanksi.php';

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Jenis Sanksi</h1>
    <p class="erp-card-subtitle">Formulir data Jenis Sanksi</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Jenis Sanksi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Jenis Sanksi</h2>
      <p class="erp-card-subtitle">Formulir data Jenis Sanksi</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_sanksi">ID Sanksi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_sanksi" name="id_sanksi" required placeholder="Masukkan ID sanksi" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tindakan_sanksi">Tindakan Sanksi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="tindakan_sanksi" name="tindakan_sanksi" required placeholder="Masukkan tindakan sanksi" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="batas_poin_min">Batas Poin Min</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="batas_poin_min" name="batas_poin_min" required placeholder="0" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="batas_poin_max">Batas Poin Max</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="batas_poin_max" name="batas_poin_max" required placeholder="0" value="">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
