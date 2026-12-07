<?php
    require __DIR__ . '/../../controller/access.php';
    require __DIR__ . '/../../controller/session.php';
    require __DIR__ . '/../../controller/ganti_password.php';

    $id_user = (string)($USER_ID ?? $_SESSION['id_user'] ?? '');
    $email = (string)($USER_EMAIL ?? $_SESSION['email'] ?? '');
    $role = strtolower((string)($ROLE ?? $_SESSION['role'] ?? ''));
    $nip = (string)($NIP ?? $_SESSION['nip'] ?? '');
    $nik = (string)($NIK ?? $_SESSION['nik'] ?? '');
    $nis = (string)($NIS ?? $_SESSION['nis'] ?? '');

    $user = getUserBySession($conn, $id_user, $email, $role, $nip, $nik, $nis);
    $feedback = null;

    if(isset($_POST['submit_button'])){
        $feedback = gantiPassword($conn, $user, $_POST);
        if($feedback['status'] === 'success'){
            $user = getUserBySession($conn, $id_user, $email, $role, $nip, $nik, $nis);
        }
    }
?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-line pb-5">
  <div>
    <h1 class="m-0 text-[28px] font-medium leading-[1.15] tracking-[-0.02em] text-ink">Ganti Password</h1>
    <p class="mt-1.5 text-[13px] font-normal text-muted">Perbarui kata sandi akun Anda</p>
  </div>
  <div>
    <a class="inline-flex h-9 items-center rounded-lg border border-line bg-surface px-4 text-[13px] font-medium text-ink no-underline transition-colors hover:bg-active" href="home.php">Kembali</a>
  </div>
</div>

<div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
  <section class="rounded-xl border border-line bg-surface p-6 xl:col-span-8" aria-label="Formulir ganti password">
    <div class="mb-5">
      <h2 class="m-0 text-[15px] font-medium text-ink">Keamanan akun</h2>
      <p class="mt-1 text-[12px] text-muted">Masukkan password lama lalu buat password baru minimal 6 karakter</p>
    </div>

    <?php if($feedback): ?>
      <div class="mb-5 rounded-lg border px-4 py-3 text-[13px] <?= $feedback['status'] === 'success' ? 'border-line bg-canvas text-ink' : 'border-line bg-canvas text-ink font-medium' ?>" role="alert">
        <?= htmlspecialchars($feedback['message'], ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <form action="" method="post">
      <div class="grid grid-cols-1 gap-5">
        <div>
          <label class="mb-1.5 block text-[12px] font-medium text-ink" for="password_lama">Password lama</label>
          <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="password" id="password_lama" name="password_lama" required placeholder="Masukkan password lama">
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
          <div>
            <label class="mb-1.5 block text-[12px] font-medium text-ink" for="password_baru">Password baru</label>
            <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="password" id="password_baru" name="password_baru" required minlength="6" placeholder="Minimal 6 karakter">
          </div>

          <div>
            <label class="mb-1.5 block text-[12px] font-medium text-ink" for="konfirmasi_password">Konfirmasi password baru</label>
            <input class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-[13px] text-ink outline-none placeholder:text-muted focus:border-primary" type="password" id="konfirmasi_password" name="konfirmasi_password" required minlength="6" placeholder="Ulangi password baru">
          </div>
        </div>
      </div>

      <div class="mt-6 flex flex-wrap items-center gap-2.5 border-t border-line pt-5">
        <button class="inline-flex h-9 items-center rounded-lg bg-primary px-4 text-[13px] font-medium text-on-primary transition-opacity hover:opacity-90" type="submit" name="submit_button">Simpan password</button>
        <a class="inline-flex h-9 items-center rounded-lg border border-line bg-surface px-4 text-[13px] font-medium text-ink no-underline transition-colors hover:bg-active" href="home.php">Batal</a>
      </div>
    </form>
  </section>

  <section class="rounded-xl border border-line bg-surface p-6 xl:col-span-4" aria-label="Informasi akun">
    <div class="mb-4">
      <h2 class="m-0 text-[15px] font-medium text-ink">Informasi akun</h2>
      <p class="mt-1 text-[12px] text-muted">Akun yang sedang aktif</p>
    </div>

    <dl class="m-0 divide-y divide-line text-[13px]">
      <div class="flex items-center justify-between gap-3 py-2.5">
        <dt class="text-muted">Nama</dt>
        <dd class="m-0 font-medium text-ink"><?= htmlspecialchars((string)($USER ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd>
      </div>
      <div class="flex items-center justify-between gap-3 py-2.5">
        <dt class="text-muted">Username</dt>
        <dd class="m-0 font-medium text-ink"><?= htmlspecialchars((string)($user['username'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd>
      </div>
      <div class="flex items-center justify-between gap-3 py-2.5">
        <dt class="text-muted">Email</dt>
        <dd class="m-0 truncate font-medium text-ink"><?= htmlspecialchars((string)($user['email'] ?? $email), ENT_QUOTES, 'UTF-8') ?></dd>
      </div>
      <div class="flex items-center justify-between gap-3 py-2.5">
        <dt class="text-muted">Role</dt>
        <dd class="m-0 font-medium text-ink"><?= htmlspecialchars(ucwords(str_replace('_', ' ', (string)($ROLE ?? '-'))), ENT_QUOTES, 'UTF-8') ?></dd>
      </div>
    </dl>
  </section>
</div>
