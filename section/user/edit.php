<?php
    require __DIR__ . "/../../controller/user.php";

    $id_user = $_GET['id_user'];
    $data = show($conn, $id_user);

    if(isset($_POST['submit_button'])){
        update($conn, $_POST, $id_user);
    }
?>

<div class="erp-page-heading">
  <div>
    <h1 class="erp-page-title">Edit User</h1>
    <p class="erp-card-subtitle">Ubah data User pada sekolah ini</p>
  </div>
  <div class="erp-page-actions">
    <a class="erp-button" href="?type=index">Kembali</a>
  </div>
</div>

<section class="erp-card erp-table-card" aria-label="Edit User">
  <div class="erp-card-header">
    <div>
      <h2 class="erp-card-title font-bold">Edit User</h2>
      <p class="erp-card-subtitle">Ubah data User pada sekolah ini</p>
    </div>
  </div>

  <form action="" method="post" class="mt-6">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="username">Username</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="username" name="username" required placeholder="Masukkan username" value="<?= htmlspecialchars((string) ($data['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="email">Email</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="email" id="email" name="email" required placeholder="nama@sekolah.sch.id" value="<?= htmlspecialchars((string) ($data['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="password">Password Baru (opsional)</label>
        <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="text" id="password" name="password" placeholder="Kosongkan jika tidak diubah" value="">
        <p class="mt-1 text-[11px] text-muted">Jika diisi, password akan disimpan sebagai MD5.</p>
      </div>
      <div>
        <label class="mb-1.5 block text-[12px] font-semibold" for="role">Role</label>
        <select data-search-select data-placeholder="Pilih role" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none focus:border-primary" id="role" name="role" required>
          <option value="" disabled <?= (string) ($data['role'] ?? '') === '' ? 'selected' : '' ?>>Pilih role</option>
          <option value="admin" <?= (string) ($data['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="guru" <?= (string) ($data['role'] ?? '') === 'guru' ? 'selected' : '' ?>>Guru</option>
          <option value="orang_tua" <?= (string) ($data['role'] ?? '') === 'orang_tua' ? 'selected' : '' ?>>Orang Tua</option>
        </select>
      </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
      <button class="erp-button erp-button--primary" type="submit" name="submit_button">Simpan Perubahan</button>
      <a class="erp-button" href="?type=index">Batal</a>
    </div>
  </form>
</section>
