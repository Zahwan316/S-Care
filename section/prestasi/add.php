<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Prestasi</h1>
    <p class="erp-card-subtitle">Formulir data Prestasi</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Prestasi">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Prestasi</h2>
      <p class="erp-card-subtitle">Formulir data Prestasi</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nis">NIS</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nis" name="nis" required placeholder="Masukkan NIS" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_prestasi">ID Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_prestasi" name="id_prestasi" required placeholder="Masukkan ID prestasi" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_tahun_ajar">ID Tahun Ajaran</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_tahun_ajar" name="id_tahun_ajar" required placeholder="Masukkan ID tahun ajaran" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="keterangan">Keterangan</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="keterangan" name="keterangan" required placeholder="Masukkan keterangan" rows="3"></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="url_sertifikat">URL Sertifikat</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="url_sertifikat" name="url_sertifikat" required placeholder="https://..." value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_prestasi">Tanggal Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_prestasi" name="tanggal_prestasi" required value="">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
