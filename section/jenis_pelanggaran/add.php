<?php
    require __DIR__ . '/../../controller/jenis_pelanggaran.php';
    $resKategori = getKategori($conn);

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Jenis Pelanggaran</h1>
    <p class="erp-card-subtitle">Formulir data Jenis Pelanggaran</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Jenis Pelanggaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Jenis Pelanggaran</h2>
      <p class="erp-card-subtitle">Formulir data Jenis Pelanggaran</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_kategori">Kategori</label>
        <select data-search-select data-placeholder="Pilih Kategori" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_kategori" name="id_kategori" required>
            <option value="" selected disabled>Pilih Kategori</option>
            <?php while($opt = mysqli_fetch_assoc($resKategori)): ?>
                <option value="<?= $opt['id_kategori'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_kategori'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_kategori'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $opt['nama_kategori'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_kategori'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="bobot_poin">Bobot Poin</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="bobot_poin" name="bobot_poin" required placeholder="0" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_pelanggaran">Nama Pelanggaran</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_pelanggaran" name="nama_pelanggaran" required placeholder="Masukkan nama pelanggaran" value="">
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
