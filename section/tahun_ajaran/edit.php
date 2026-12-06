<?php
    require __DIR__ . "/../../controller/tahun_ajaran.php";

    $id_tahun = $_GET['id_tahun'] ?? 0;
    $data = show($conn, $id_tahun);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $id_tahun);
    }
?>

<section class="erp-card erp-table-card" aria-label="Edit tahun ajaran">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit Tahun Ajaran</h2>
      <p class="erp-card-subtitle">Ubah data tahun ajaran pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <input type="hidden" name="id_tahun" value="<?= $data['id_tahun'] ?? '' ?>">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tahun">Tahun</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="tahun" name="tahun" type="number" min="2000" max="2100" placeholder="Masukkan tahun" value="<?= $data['tahun'] ?? '' ?>" required>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="semester">Semester</label>
        <select data-search-select data-placeholder="Pilih semester" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="semester" name="semester" required>
          <option value="" disabled <?= (string) ($data['semester'] ?? '') === '' ? 'selected' : '' ?>>Pilih semester</option>
          <option value="1" <?= (string) ($data['semester'] ?? '') === '1' ? 'selected' : '' ?>>Semester 1</option>
          <option value="2" <?= (string) ($data['semester'] ?? '') === '2' ? 'selected' : '' ?>>Semester 2</option>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="status_aktif">Status Aktif</label>
        <select data-search-select data-placeholder="Pilih status" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="status_aktif" name="status_aktif" required>
          <option value="" disabled <?= (string) ($data['status_aktif'] ?? '') === '' ? 'selected' : '' ?>>Pilih status</option>
          <option value="1" <?= (string) ($data['status_aktif'] ?? '') === '1' ? 'selected' : '' ?>>Aktif</option>
          <option value="0" <?= (string) ($data['status_aktif'] ?? '') === '0' ? 'selected' : '' ?>>Tidak Aktif</option>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
