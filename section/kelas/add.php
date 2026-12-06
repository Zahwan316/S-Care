<?php
    require __DIR__ . '/../../controller/kelas.php';
    $resGuru = getGuru($conn);
    $resJurusan = getJurusan($conn);

    if(isset($_POST['submit_button'])){
        store($conn, $_POST);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Tambah Kelas</h1>
    <p class="erp-card-subtitle">Formulir data Kelas</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Tambah Kelas">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Tambah Kelas</h2>
      <p class="erp-card-subtitle">Formulir data Kelas</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_jurusan">Jurusan</label>
        <!-- <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_jurusan" name="id_jurusan" required placeholder="Masukkan ID jurusan" value=""> -->
        <select data-search-select data-placeholder="Pilih Jurusan" class='h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary' name='id_jurusan' id="id_jurusan" required>
            <option value="" selected disabled>Pilih Jurusan</option>
            <?php while($data = mysqli_fetch_assoc($resJurusan)): ?>
                <option value='<?= $data['id_jurusan']?>' data-label="<?= htmlspecialchars((string) $data['nama_jurusan'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $data['id_jurusan'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $data['nama_jurusan'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $data['id_jurusan'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nama_kelas">Nama Kelas</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="nama_kelas" name="nama_kelas" required placeholder="Masukkan nama kelas" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tingkat">Tingkat</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="tingkat" name="tingkat" required placeholder="Masukkan tingkat" value="">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_wali_kelas">Nama Wali Kelas</label>
        <!--<input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="number" id="id_wali_kelas" name="id_wali_kelas" required placeholder="Masukkan NIP wali kelas" value="">
        <p class='text-xs my-2'>Atau</p>-->
        <select data-search-select data-placeholder="Pilih Guru" class='h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary' name='id_wali_kelas' id="id_wali_kelas" required>
            <option value="" selected disabled>Pilih Guru</option>
            <?php while($data = mysqli_fetch_assoc($resGuru)): ?>
                <option value='<?= $data['nip']?>' data-label="<?= htmlspecialchars((string) $data['nama_guru'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $data['nip'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $data['nama_guru'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $data['nip'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
