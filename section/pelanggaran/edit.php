<?php $data = $data ?? []; ?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Pelanggaran</h1>
    <p class="erp-card-subtitle">Ubah data Pelanggaran pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Pelanggaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Pelanggaran</h2>
      <p class="erp-card-subtitle">Ubah data Pelanggaran pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_catat_pelanggaran">ID Catat Pelanggaran</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_catat_pelanggaran" name="id_catat_pelanggaran" required placeholder="Masukkan ID" value="<?= htmlspecialchars((string) ($data['id_catat_pelanggaran'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nis">NIS</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nis" name="nis" required placeholder="Masukkan NIS" value="<?= htmlspecialchars((string) ($data['nis'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_pelanggaran">ID Pelanggaran</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_pelanggaran" name="id_pelanggaran" required placeholder="Masukkan ID pelanggaran" value="<?= htmlspecialchars((string) ($data['id_pelanggaran'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nip_pelapor">NIP Pelapor</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nip_pelapor" name="nip_pelapor" required placeholder="Masukkan NIP pelapor" value="<?= htmlspecialchars((string) ($data['nip_pelapor'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_tahun_ajaran">ID Tahun Ajaran</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_tahun_ajaran" name="id_tahun_ajaran" required placeholder="Masukkan ID tahun ajaran" value="<?= htmlspecialchars((string) ($data['id_tahun_ajaran'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="kronologi">Kronologi</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="kronologi" name="kronologi" required placeholder="Masukkan kronologi kejadian" rows="3"><?= htmlspecialchars((string) ($data['kronologi'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="url_bukti_foto">URL Bukti Foto</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="url_bukti_foto" name="url_bukti_foto" required placeholder="https://..." value="<?= htmlspecialchars((string) ($data['url_bukti_foto'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_kejadian">Tanggal Kejadian</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_kejadian" name="tanggal_kejadian" required value="<?= htmlspecialchars((string) ($data['tanggal_kejadian'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
