<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Tahun Ajaran</h1>
    <p class="erp-card-subtitle">Formulir data Tahun Ajaran</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Tahun Ajaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Tahun Ajaran</h2>
      <p class="erp-card-subtitle">Formulir data Tahun Ajaran</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tahun">Tahun</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="tahun" name="tahun" required min="2000" max="2100" placeholder="Masukkan tahun" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="status_aktif">Status Aktif</label>
        <select class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="status_aktif" name="status_aktif" required>
          <option value="" selected disabled>Pilih status aktif</option>
          <option value="1">Aktif</option>
          <option value="0">Tidak Aktif</option>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="semester">Semester</label>
        <select class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="semester" name="semester" required>
          <option value="" selected disabled>Pilih semester</option>
          <option value="1">Semester 1</option>
          <option value="2">Semester 2</option>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
