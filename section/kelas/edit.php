<?php $data = $data ?? []; ?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Kelas</h1>
    <p class="erp-card-subtitle">Ubah data Kelas pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Kelas">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Kelas</h2>
      <p class="erp-card-subtitle">Ubah data Kelas pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <input type="hidden" name="id_kelas" value="<?= htmlspecialchars((string) ($data['id_kelas'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_jurusan">ID Jurusan</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_jurusan" name="id_jurusan" required placeholder="Masukkan ID jurusan" value="<?= htmlspecialchars((string) ($data['id_jurusan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_kelas">Nama Kelas</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_kelas" name="nama_kelas" required placeholder="Masukkan nama kelas" value="<?= htmlspecialchars((string) ($data['nama_kelas'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tingkat">Tingkat</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="tingkat" name="tingkat" required placeholder="Masukkan tingkat" value="<?= htmlspecialchars((string) ($data['tingkat'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_wali_kelas">ID Wali Kelas</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_wali_kelas" name="id_wali_kelas" required placeholder="Masukkan NIP wali kelas" value="<?= htmlspecialchars((string) ($data['id_wali_kelas'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
