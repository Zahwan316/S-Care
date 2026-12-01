<?php $data = $data ?? []; ?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Tindak Lanjut</h1>
    <p class="erp-card-subtitle">Ubah data Tindak Lanjut pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Tindak Lanjut">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Tindak Lanjut</h2>
      <p class="erp-card-subtitle">Ubah data Tindak Lanjut pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_tindak_lanjut">ID Tindak Lanjut</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="id_tindak_lanjut" name="id_tindak_lanjut" required placeholder="Contoh: TL0001" value="<?= htmlspecialchars((string) ($data['id_tindak_lanjut'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nip_guru_bk">NIP Guru BK</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nip_guru_bk" name="nip_guru_bk" required placeholder="Masukkan NIP guru BK" value="<?= htmlspecialchars((string) ($data['nip_guru_bk'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nis">NIS</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nis" name="nis" required placeholder="Masukkan NIS" value="<?= htmlspecialchars((string) ($data['nis'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_sanksi">ID Sanksi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_sanksi" name="id_sanksi" required placeholder="Masukkan ID sanksi" value="<?= htmlspecialchars((string) ($data['id_sanksi'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_panggilan">Tanggal Panggilan</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_panggilan" name="tanggal_panggilan" required value="<?= htmlspecialchars((string) ($data['tanggal_panggilan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="hasil_konseling">Hasil Konseling</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="hasil_konseling" name="hasil_konseling" required placeholder="Masukkan hasil konseling" rows="3"><?= htmlspecialchars((string) ($data['hasil_konseling'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="status_selesai">Status Selesai</label>
        <select class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="status_selesai" name="status_selesai" required>
          <option value="" <?= (string) ($data['status_selesai'] ?? '') === '' ? 'selected' : '' ?> disabled>Pilih status selesai</option>
          <option value="belum" <?= (string) ($data['status_selesai'] ?? '') === 'belum' ? 'selected' : '' ?>>Belum</option>
          <option value="selesai" <?= (string) ($data['status_selesai'] ?? '') === 'selesai' ? 'selected' : '' ?>>Selesai</option>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
