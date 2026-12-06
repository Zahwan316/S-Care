<?php
    require __DIR__ . '/../../controller/siswa.php';
    $resOrtu = getOrtu($conn);
    $resKelas = getKelas($conn);

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Siswa</h1>
    <p class="erp-card-subtitle">Formulir data Siswa</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Siswa">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Siswa</h2>
      <p class="erp-card-subtitle">Formulir data Siswa</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nis">NIS</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="nis" name="nis" required placeholder="Masukkan NIS" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_siswa">Nama Siswa</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_siswa" name="nama_siswa" required placeholder="Masukkan nama siswa" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="jenis_kelamin">Jenis Kelamin</label>
        <select data-search-select data-placeholder="Pilih jenis kelamin" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="jenis_kelamin" name="jenis_kelamin" required>
          <option value="" selected disabled>Pilih jenis kelamin</option>
          <option value="laki-laki">Laki-laki</option>
          <option value="perempuan">Perempuan</option>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="alamat">Alamat</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="alamat" name="alamat" required placeholder="Masukkan alamat" rows="3"></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nik_ortu">Orang Tua</label>
        <select data-search-select data-placeholder="Pilih Orang Tua" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="nik_ortu" name="nik_ortu" required>
            <option value="" selected disabled>Pilih Orang Tua</option>
            <?php while($opt = mysqli_fetch_assoc($resOrtu)): ?>
                <option value="<?= $opt['nik'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_ortu'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['nik'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $opt['nama_ortu'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['nik'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_kelas">Kelas</label>
        <select data-search-select data-placeholder="Pilih Kelas" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_kelas" name="id_kelas" required>
            <option value="" selected disabled>Pilih Kelas</option>
            <?php while($opt = mysqli_fetch_assoc($resKelas)): ?>
                <option value="<?= $opt['id_kelas'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_kelas'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_kelas'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $opt['nama_kelas'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_kelas'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="total_poin_pelanggaran">Total Poin Pelanggaran</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="total_poin_pelanggaran" name="total_poin_pelanggaran" required placeholder="0" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="total_poin_prestasi">Total Poin Prestasi</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="total_poin_prestasi" name="total_poin_prestasi" required placeholder="0" value="">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
