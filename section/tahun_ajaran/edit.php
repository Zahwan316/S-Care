<?php $data = $data ?? []; ?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Tahun Ajaran</h1>
    <p class="erp-card-subtitle">Ubah data Tahun Ajaran pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Tahun Ajaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Tahun Ajaran</h2>
      <p class="erp-card-subtitle">Ubah data Tahun Ajaran pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <input type="hidden" name="id_tahun" value="<?= htmlspecialchars((string) ($data['id_tahun'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tahun">Tahun</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="tahun" name="tahun" required min="2000" max="2100" placeholder="Masukkan tahun" value="<?= htmlspecialchars((string) ($data['tahun'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="status_aktif">Status Aktif</label>
        <select class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="status_aktif" name="status_aktif" required>
          <option value="" <?= (string) ($data['status_aktif'] ?? '') === '' ? 'selected' : '' ?> disabled>Pilih status aktif</option>
          <option value="1" <?= (string) ($data['status_aktif'] ?? '') === '1' ? 'selected' : '' ?>>Aktif</option>
          <option value="0" <?= (string) ($data['status_aktif'] ?? '') === '0' ? 'selected' : '' ?>>Tidak Aktif</option>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="semester">Semester</label>
        <select class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="semester" name="semester" required>
          <option value="" <?= (string) ($data['semester'] ?? '') === '' ? 'selected' : '' ?> disabled>Pilih semester</option>
          <option value="1" <?= (string) ($data['semester'] ?? '') === '1' ? 'selected' : '' ?>>Semester 1</option>
          <option value="2" <?= (string) ($data['semester'] ?? '') === '2' ? 'selected' : '' ?>>Semester 2</option>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
