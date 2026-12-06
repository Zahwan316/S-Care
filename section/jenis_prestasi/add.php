<?php
    require __DIR__ . '/../../controller/jenis_prestasi.php';

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Jenis Prestasi</h1>
    <p class="erp-card-subtitle">Formulir data Jenis Prestasi</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Jenis Prestasi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Jenis Prestasi</h2>
      <p class="erp-card-subtitle">Formulir data Jenis Prestasi</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_prestasi">ID Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_prestasi" name="id_prestasi" required placeholder="Masukkan ID prestasi" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_prestasi">Nama Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_prestasi" name="nama_prestasi" required placeholder="Masukkan nama prestasi" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tingkat">Tingkat</label>
        <select data-search-select data-placeholder="Pilih tingkat" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="tingkat" name="tingkat" required>
          <option value="" selected disabled>Pilih tingkat</option>
          <option value="kota">Kota</option>
          <option value="nasional">Nasional</option>
          <option value="internasional">Internasional</option>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="poin_penghargaan">Poin Penghargaan</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="poin_penghargaan" name="poin_penghargaan" required placeholder="0" value="">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
