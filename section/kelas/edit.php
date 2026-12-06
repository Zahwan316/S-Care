<?php
   require __DIR__ . "/../../controller/kelas.php";

    $id_kelas = $_GET['id_kelas'];
    $data = show($conn, $id_kelas);
    $resJurusan = getJurusan($conn);
    $resGuru = getGuru($conn);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $id_kelas);
    }
?>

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
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_jurusan">Jurusan</label>
        <select data-search-select data-placeholder="Pilih Jurusan" class='h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary' name='id_jurusan' id="id_jurusan" required>
            <option value="" disabled>Pilih Jurusan</option>
            <?php while($jurusan = mysqli_fetch_assoc($resJurusan)): ?>
                <option <?= (string) ($jurusan['id_jurusan'] ?? '') === (string) ($data['id_jurusan'] ?? '') ? 'selected' : '' ?> value='<?= $jurusan['id_jurusan']?>' data-label="<?= htmlspecialchars((string) $jurusan['nama_jurusan'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $jurusan['id_jurusan'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $jurusan['nama_jurusan'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $jurusan['id_jurusan'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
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
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_wali_kelas">Wali Kelas</label>
        <select data-search-select data-placeholder="Pilih Guru" class='h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary' name='id_wali_kelas' id="id_wali_kelas" required>
            <option value="" disabled>Pilih Guru</option>
            <?php while($guru = mysqli_fetch_assoc($resGuru)): ?>
                <option <?= (string) ($guru['nip'] ?? '') === (string) ($data['id_wali_kelas'] ?? '') ? 'selected' : '' ?> value='<?= $guru['nip']?>' data-label="<?= htmlspecialchars((string) $guru['nama_guru'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $guru['nip'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $guru['nama_guru'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $guru['nip'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="">Batal</a>
    </div>
  </form>
</section>
