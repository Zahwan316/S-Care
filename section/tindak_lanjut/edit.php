<?php
    require __DIR__ . "/../../controller/tindak_lanjut.php";

    $id_tindak_lanjut = $_GET['id_tindak_lanjut'];
    $data = show($conn, $id_tindak_lanjut);
    $resGuru = getGuru($conn);
    $resSiswa = getSiswa($conn);
    $resSanksi = getSanksi($conn);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $id_tindak_lanjut);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit Tindak Lanjut</h1>
    <p class="erp-card-subtitle">Ubah data Tindak Lanjut pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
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
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="id_tindak_lanjut" name="id_tindak_lanjut" required placeholder="Contoh: TL0001" value="<?= htmlspecialchars((string) ($data['id_tindak_lanjut'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" readonly>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nip_guru_bk">Guru BK</label>
        <select data-search-select data-placeholder="Pilih Guru BK" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="nip_guru_bk" name="nip_guru_bk" required>
            <option value="" disabled>Pilih Guru BK</option>
            <?php while($opt = mysqli_fetch_assoc($resGuru)): ?>
                <option value="<?= $opt['nip'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_guru'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['nip'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['nip_guru_bk'] ?? '') === (string) $opt['nip'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $opt['nama_guru'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['nip'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="nis">Siswa</label>
        <select data-search-select data-placeholder="Pilih Siswa" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="nis" name="nis" required>
            <option value="" disabled>Pilih Siswa</option>
            <?php while($opt = mysqli_fetch_assoc($resSiswa)): ?>
                <option value="<?= $opt['nis'] ?>" data-label="<?= htmlspecialchars((string) $opt['nama_siswa'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['nis'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['nis'] ?? '') === (string) $opt['nis'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $opt['nama_siswa'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['nis'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="id_sanksi">Sanksi</label>
        <select data-search-select data-placeholder="Pilih Sanksi" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="id_sanksi" name="id_sanksi" required>
            <option value="" disabled>Pilih Sanksi</option>
            <?php while($opt = mysqli_fetch_assoc($resSanksi)): ?>
                <option value="<?= $opt['id_sanksi'] ?>" data-label="<?= htmlspecialchars((string) $opt['tindakan_sanksi'], ENT_QUOTES, 'UTF-8') ?>" data-id="<?= htmlspecialchars((string) $opt['id_sanksi'], ENT_QUOTES, 'UTF-8') ?>" <?= (string) ($data['id_sanksi'] ?? '') === (string) $opt['id_sanksi'] ? 'selected' : '' ?>><?= htmlspecialchars((string) $opt['tindakan_sanksi'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $opt['id_sanksi'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endwhile ?>
        </select>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="tanggal_panggilan">Tanggal Panggilan</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="date" id="tanggal_panggilan" name="tanggal_panggilan" required placeholder="" value="<?= htmlspecialchars((string) ($data['tanggal_panggilan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="hasil_konseling">Hasil Konseling</label>
        <textarea class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" id="hasil_konseling" name="hasil_konseling" required placeholder="Masukkan hasil konseling" rows="3"><?= htmlspecialchars((string) ($data['hasil_konseling'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="status_selesai">Status Selesai</label>
        <select data-search-select data-placeholder="Pilih status selesai" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="status_selesai" name="status_selesai" required>
          <option value="" disabled <?= (string) ($data['status_selesai'] ?? '') === '' ? 'selected' : '' ?>>Pilih status selesai</option>
          <option value="belum" <?= (string) ($data['status_selesai'] ?? '') === 'belum' ? 'selected' : '' ?>>Belum</option>
          <option value="selesai" <?= (string) ($data['status_selesai'] ?? '') === 'selesai' ? 'selected' : '' ?>>Selesai</option>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
