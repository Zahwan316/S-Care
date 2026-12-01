<?php $data = $data ?? []; ?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Siswa</h1>
    <p class="erp-card-subtitle">Ubah data Siswa pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit Siswa">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Siswa</h2>
      <p class="erp-card-subtitle">Ubah data Siswa pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nis">NIS</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nis" name="nis" required placeholder="Masukkan NIS" value="<?= htmlspecialchars((string) ($data['nis'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_siswa">Nama Siswa</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_siswa" name="nama_siswa" required placeholder="Masukkan nama siswa" value="<?= htmlspecialchars((string) ($data['nama_siswa'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="jenis_kelamin">Jenis Kelamin</label>
        <select class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="jenis_kelamin" name="jenis_kelamin" required>
          <option value="" <?= (string) ($data['jenis_kelamin'] ?? '') === '' ? 'selected' : '' ?> disabled>Pilih jenis kelamin</option>
          <option value="laki-laki" <?= (string) ($data['jenis_kelamin'] ?? '') === 'laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
          <option value="perempuan" <?= (string) ($data['jenis_kelamin'] ?? '') === 'perempuan' ? 'selected' : '' ?>>Perempuan</option>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="alamat">Alamat</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="alamat" name="alamat" required placeholder="Masukkan alamat" rows="3"><?= htmlspecialchars((string) ($data['alamat'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nik_ortu">NIK Orang Tua</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nik_ortu" name="nik_ortu" required placeholder="Masukkan NIK orang tua" value="<?= htmlspecialchars((string) ($data['nik_ortu'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_kelas">ID Kelas</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_kelas" name="id_kelas" required placeholder="Masukkan ID kelas" value="<?= htmlspecialchars((string) ($data['id_kelas'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="total_poin_pelanggaran">Total Poin Pelanggaran</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="total_poin_pelanggaran" name="total_poin_pelanggaran" required placeholder="0" value="<?= htmlspecialchars((string) ($data['total_poin_pelanggaran'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="total_poin_prestasi">Total Poin Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="total_poin_prestasi" name="total_poin_prestasi" required placeholder="0" value="<?= htmlspecialchars((string) ($data['total_poin_prestasi'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
