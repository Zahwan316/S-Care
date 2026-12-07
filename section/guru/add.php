<?php
    require __DIR__ . '/../../controller/guru.php';

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Guru</h1>
    <p class="erp-card-subtitle">Formulir data Guru</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Guru">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Guru</h2>
      <p class="erp-card-subtitle">Formulir data Guru</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nip">NIP</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nip" name="nip" required placeholder="Masukkan NIP" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_guru">Nama Guru</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_guru" name="nama_guru" required placeholder="Masukkan nama guru" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="jabatan">Jabatan</label>
        <select data-search-select data-placeholder="Pilih jabatan" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="jabatan" name="jabatan" required>
          <option value="" selected disabled>Pilih jabatan</option>
          <option value="mapel">Mapel</option>
          <option value="bk">BK</option>
          <option value="wali_kelas">Wali Kelas</option>
        </select>
      </div>
      <div class="md:col-span-2 rounded-lg border border-line bg-active px-3 py-2 text-[12px] text-muted">
        Akun user guru akan dibuat otomatis saat data disimpan (username: <span class="font-semibold">guru_&lt;NIP&gt;</span>, password default: <span class="font-semibold">123456</span>).
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
