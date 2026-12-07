<?php
    require __DIR__ . '/../../controller/access.php';
    require __DIR__ . '/../../controller/session.php';
    require __DIR__ . '/../../controller/home.php';

    $role_session = strtolower((string)($ROLE ?? $_SESSION['role'] ?? ''));
    $jabatan_session = strtolower((string)($JABATAN ?? $_SESSION['jabatan'] ?? ''));
    $nip = (string)($NIP ?? $_SESSION['nip'] ?? '');
    $nik = (string)($NIK ?? $_SESSION['nik'] ?? '');
    $nis = (string)($NIS ?? $_SESSION['nis'] ?? '');

    $data = index($conn, $role_session, $jabatan_session, $nip, $nik, $nis);
    $role = $data['role'];
    $jabatan = $data['jabatan'];
    $total_siswa = $data['total_siswa'];
    $total_pelanggaran = $data['total_pelanggaran'];
    $total_prestasi = $data['total_prestasi'];
    $total_bk_aktif = $data['total_bk_aktif'];
    $result_pelanggaran_terbaru = $data['pelanggaran_terbaru'];
    $result_prestasi_terbaru = $data['prestasi_terbaru'];
    $result_bk = $data['tindak_lanjut_bk'];
    $tahun_aktif = $data['tahun_aktif'];
    $result_role = $data['statistik_role'];
    $kelas_wali = $data['kelas_wali'];
    $profil_siswa = $data['profil_siswa'];
    $daftar_anak = $data['daftar_anak'];

    $isOrangTua = ($role === 'orang tua' || $role === 'orang_tua');
    $isSiswa = ($role === 'siswa');
    $isGuru = ($role === 'guru');
    $isWaliKelas = ($isGuru && $jabatan === 'wali_kelas');
    $isGuruBK = ($isGuru && $jabatan === 'bk');
    $isGuruMapel = ($isGuru && $jabatan === 'mapel');

    $page_title = 'Ringkasan Sekolah';
    if($isWaliKelas){
        $page_title = 'Ringkasan Kelas ' . ($kelas_wali['nama_kelas'] ?? '-');
    } else if($isGuruBK){
        $page_title = 'Ringkasan Bimbingan Konseling';
    } else if($isGuruMapel){
        $page_title = 'Ringkasan Catatan Guru';
    } else if($isOrangTua){
        $page_title = 'Ringkasan Data Anak';
    } else if($isSiswa){
        $page_title = 'Ringkasan Siswa';
    }
?>

<div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-line pb-5">
  <div>
    <h1 class="m-0 text-[28px] font-medium leading-[1.15] tracking-[-0.02em] text-ink"><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></h1>
    <!--<p class="mt-1.5 text-[13px] font-normal text-muted">
      Tahun ajaran <span class="font-medium text-ink tabular-nums"><?= htmlspecialchars((string)$tahun_aktif['tahun'], ENT_QUOTES, 'UTF-8') ?></span> · Semester <?= htmlspecialchars(ucfirst((string)$tahun_aktif['semester']), ENT_QUOTES, 'UTF-8') ?>
    </p>-->
  </div>
  <div class="flex items-center gap-2">
    <a href="pelanggaran.php" class="inline-flex h-9 items-center rounded-lg border border-line bg-surface px-4 text-[13px] font-medium text-ink no-underline transition-colors hover:bg-active">Data pelanggaran</a>
    <a href="prestasi.php" class="inline-flex h-9 items-center rounded-lg bg-primary px-4 text-[13px] font-medium text-on-primary no-underline transition-opacity hover:opacity-90">Data prestasi</a>
  </div>
</div>

<?php if(($_GET['error'] ?? '') === 'akses'): ?>
<div class="mb-6 rounded-lg border border-line bg-surface px-4 py-3 text-[13px] font-medium text-ink" role="alert">
  Anda tidak memiliki akses ke halaman tersebut.
</div>
<?php endif; ?>

<section class="grid grid-cols-1 gap-4 md:grid-cols-3" aria-label="Ringkasan angka">
  <?php if($isSiswa): ?>
    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Poin pelanggaran</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)($profil_siswa['total_poin_pelanggaran'] ?? 0), 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted tabular-nums"><?= number_format((int)$total_pelanggaran, 0, ',', '.') ?> catatan</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Poin prestasi</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)($profil_siswa['total_poin_prestasi'] ?? 0), 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted tabular-nums"><?= number_format((int)$total_prestasi, 0, ',', '.') ?> catatan</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Tindak lanjut BK</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_bk_aktif, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Belum selesai</span>
      </div>
    </article>

  <?php elseif($isOrangTua): ?>
    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Anak terdaftar</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_siswa, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Siswa terhubung</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Catatan pelanggaran anak</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_pelanggaran, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Total laporan</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Catatan prestasi anak</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_prestasi, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Total penghargaan</span>
      </div>
    </article>

  <?php elseif($isGuruMapel): ?>
    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Pelanggaran dilaporkan</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_pelanggaran, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Oleh Anda</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Prestasi dicatat</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_prestasi, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Oleh Anda</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Periode aktif</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[24px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= htmlspecialchars((string)$tahun_aktif['tahun'], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="text-[12px] text-muted">Semester <?= htmlspecialchars(ucfirst((string)$tahun_aktif['semester']), ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    </article>

  <?php elseif($isGuruBK): ?>
    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Siswa terdaftar</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_siswa, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Seluruh sekolah</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Catatan pelanggaran</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_pelanggaran, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Total laporan</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Tindak lanjut aktif</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_bk_aktif, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Belum selesai</span>
      </div>
    </article>

  <?php else: ?>
    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted"><?= $isWaliKelas ? 'Siswa di kelas' : 'Siswa terdaftar' ?></h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_siswa, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted"><?= $isWaliKelas ? 'Kelas ' . htmlspecialchars((string)($kelas_wali['nama_kelas'] ?? '-'), ENT_QUOTES, 'UTF-8') : 'Aktif di sistem' ?></span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Catatan pelanggaran</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_pelanggaran, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Total laporan</span>
      </div>
    </article>

    <article class="flex flex-col justify-between rounded-xl border border-line bg-surface p-6">
      <h2 class="m-0 text-[13px] font-medium text-muted">Catatan prestasi</h2>
      <div class="mt-5 flex items-baseline justify-between gap-3">
        <span class="text-[32px] font-medium leading-none tracking-[-0.02em] text-ink tabular-nums"><?= number_format((int)$total_prestasi, 0, ',', '.') ?></span>
        <span class="text-[12px] text-muted">Total penghargaan</span>
      </div>
    </article>
  <?php endif; ?>
</section>

<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-12">
  <div class="flex flex-col gap-6 xl:col-span-8">
    <section class="rounded-xl border border-line bg-surface p-6" aria-label="Pelanggaran terbaru">
      <div class="mb-4 flex items-center justify-between gap-4">
        <div>
          <h2 class="m-0 text-[15px] font-medium text-ink">
            <?php if($isSiswa): ?>
              Pelanggaran saya
            <?php elseif($isOrangTua): ?>
              Pelanggaran terbaru anak
            <?php elseif($isGuruMapel): ?>
              Pelanggaran yang Anda laporkan
            <?php elseif($isWaliKelas): ?>
              Pelanggaran terbaru kelas
            <?php else: ?>
              Pelanggaran terbaru
            <?php endif; ?>
          </h2>
          <p class="mt-1 text-[12px] text-muted">Lima laporan terakhir yang tercatat</p>
        </div>
        <a href="pelanggaran.php" class="text-[12px] font-medium text-muted no-underline transition-colors hover:text-ink">Lihat semua</a>
      </div>
      <div class="w-full overflow-x-auto">
        <table class="w-full border-collapse text-left text-[13px]">
          <thead>
            <tr class="border-b border-line">
              <th scope="col" class="py-2.5 pr-4 text-[12px] font-medium text-muted">Tanggal</th>
              <?php if(!$isSiswa): ?>
              <th scope="col" class="px-4 py-2.5 text-[12px] font-medium text-muted">Siswa</th>
              <?php endif; ?>
              <th scope="col" class="px-4 py-2.5 text-[12px] font-medium text-muted">Jenis pelanggaran</th>
              <th scope="col" class="py-2.5 pl-4 text-right text-[12px] font-medium text-muted">Poin</th>
            </tr>
          </thead>
          <tbody>
            <?php if($result_pelanggaran_terbaru && mysqli_num_rows($result_pelanggaran_terbaru) > 0): ?>
              <?php while($row = $result_pelanggaran_terbaru->fetch_assoc()): ?>
              <tr class="border-b border-line transition-colors last:border-b-0 hover:bg-canvas">
                <td class="whitespace-nowrap py-3 pr-4 text-muted tabular-nums"><?= htmlspecialchars((string)$row['tanggal_kejadian'], ENT_QUOTES, 'UTF-8') ?></td>
                <?php if(!$isSiswa): ?>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-ink"><?= htmlspecialchars((string)$row['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                <?php endif; ?>
                <td class="px-4 py-3 text-ink"><?= htmlspecialchars((string)$row['nama_pelanggaran'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="whitespace-nowrap py-3 pl-4 text-right font-medium text-ink tabular-nums"><?= htmlspecialchars((string)$row['bobot_poin'], ENT_QUOTES, 'UTF-8') ?></td>
              </tr>
              <?php endwhile ?>
            <?php else: ?>
              <tr>
                <td colspan="<?= $isSiswa ? '3' : '4' ?>" class="py-6 text-center text-[13px] text-muted">Belum ada catatan pelanggaran</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="rounded-xl border border-line bg-surface p-6" aria-label="Prestasi terbaru">
      <div class="mb-4 flex items-center justify-between gap-4">
        <div>
          <h2 class="m-0 text-[15px] font-medium text-ink">
            <?php if($isSiswa): ?>
              Prestasi saya
            <?php elseif($isOrangTua): ?>
              Prestasi terbaru anak
            <?php elseif($isGuruMapel): ?>
              Prestasi yang Anda catat
            <?php elseif($isWaliKelas): ?>
              Prestasi terbaru kelas
            <?php else: ?>
              Prestasi terbaru
            <?php endif; ?>
          </h2>
          <p class="mt-1 text-[12px] text-muted">Lima penghargaan terakhir yang tercatat</p>
        </div>
        <a href="prestasi.php" class="text-[12px] font-medium text-muted no-underline transition-colors hover:text-ink">Lihat semua</a>
      </div>
      <div class="w-full overflow-x-auto">
        <table class="w-full border-collapse text-left text-[13px]">
          <thead>
            <tr class="border-b border-line">
              <th scope="col" class="py-2.5 pr-4 text-[12px] font-medium text-muted">Tanggal</th>
              <?php if(!$isSiswa): ?>
              <th scope="col" class="px-4 py-2.5 text-[12px] font-medium text-muted">Siswa</th>
              <?php endif; ?>
              <th scope="col" class="px-4 py-2.5 text-[12px] font-medium text-muted">Jenis prestasi</th>
              <th scope="col" class="py-2.5 pl-4 text-right text-[12px] font-medium text-muted">Poin</th>
            </tr>
          </thead>
          <tbody>
            <?php if($result_prestasi_terbaru && mysqli_num_rows($result_prestasi_terbaru) > 0): ?>
              <?php while($row = $result_prestasi_terbaru->fetch_assoc()): ?>
              <tr class="border-b border-line transition-colors last:border-b-0 hover:bg-canvas">
                <td class="whitespace-nowrap py-3 pr-4 text-muted tabular-nums"><?= htmlspecialchars((string)$row['tanggal_prestasi'], ENT_QUOTES, 'UTF-8') ?></td>
                <?php if(!$isSiswa): ?>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-ink"><?= htmlspecialchars((string)$row['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                <?php endif; ?>
                <td class="px-4 py-3 text-ink"><?= htmlspecialchars((string)$row['nama_prestasi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="whitespace-nowrap py-3 pl-4 text-right font-medium text-ink tabular-nums"><?= htmlspecialchars((string)$row['poin_penghargaan'], ENT_QUOTES, 'UTF-8') ?></td>
              </tr>
              <?php endwhile ?>
            <?php else: ?>
              <tr>
                <td colspan="<?= $isSiswa ? '3' : '4' ?>" class="py-6 text-center text-[13px] text-muted">Belum ada catatan prestasi</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <div class="flex flex-col gap-6 xl:col-span-4">
    <?php if($isOrangTua): ?>
    <section class="rounded-xl border border-line bg-surface p-6" aria-label="Daftar anak">
      <div class="mb-4">
        <h2 class="m-0 text-[15px] font-medium text-ink">Daftar anak</h2>
        <p class="mt-1 text-[12px] text-muted">Siswa yang terhubung dengan akun Anda</p>
      </div>

      <div class="divide-y divide-line">
        <?php if($daftar_anak && mysqli_num_rows($daftar_anak) > 0): ?>
          <?php while($anak = $daftar_anak->fetch_assoc()): ?>
          <div class="flex items-start justify-between gap-3 py-3 first:pt-1 last:pb-1">
            <div class="min-w-0">
              <p class="m-0 truncate text-[13px] font-medium text-ink"><?= htmlspecialchars((string)$anak['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></p>
              <p class="mt-0.5 truncate text-[12px] text-muted">NIS <?= htmlspecialchars((string)$anak['nis'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars((string)$anak['nama_kelas'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <div class="shrink-0 text-right text-[12px] text-muted tabular-nums">
              <div>Pelanggaran <span class="font-medium text-ink"><?= (int)$anak['total_poin_pelanggaran'] ?></span></div>
              <div>Prestasi <span class="font-medium text-ink"><?= (int)$anak['total_poin_prestasi'] ?></span></div>
            </div>
          </div>
          <?php endwhile ?>
        <?php else: ?>
          <p class="py-6 text-center text-[13px] text-muted">Belum ada data anak terhubung</p>
        <?php endif; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if(!$isGuruMapel): ?>
    <section class="rounded-xl border border-line bg-surface p-6" aria-label="Tindak lanjut BK">
      <div class="mb-4 flex items-center justify-between gap-4">
        <div>
          <h2 class="m-0 text-[15px] font-medium text-ink">Tindak lanjut BK</h2>
          <p class="mt-1 text-[12px] text-muted">Panggilan dengan status belum selesai</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded border border-line bg-canvas px-2 py-0.5 text-[11px] font-medium text-ink">
          <span class="h-1.5 w-1.5 rounded-full bg-ink" aria-hidden="true"></span>
          Menunggu
        </span>
      </div>

      <div class="divide-y divide-line">
        <?php if($result_bk && mysqli_num_rows($result_bk) > 0): ?>
          <?php while($row = $result_bk->fetch_assoc()): ?>
          <div class="flex items-start justify-between gap-3 py-3 first:pt-1 last:pb-1">
            <div class="min-w-0">
              <?php if(!$isSiswa): ?>
              <p class="m-0 truncate text-[13px] font-medium text-ink"><?= htmlspecialchars((string)$row['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></p>
              <?php endif; ?>
              <p class="<?= $isSiswa ? 'm-0' : 'mt-0.5' ?> truncate text-[12px] <?= $isSiswa ? 'font-medium text-ink' : 'text-muted' ?>"><?= htmlspecialchars((string)$row['tindakan_sanksi'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <span class="shrink-0 text-[12px] text-muted tabular-nums"><?= htmlspecialchars((string)$row['tanggal_panggilan'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>
          <?php endwhile ?>
        <?php else: ?>
          <p class="py-6 text-center text-[13px] text-muted">Tidak ada panggilan tertunda</p>
        <?php endif; ?>
      </div>
    </section>
    <?php endif; ?>

    <section class="rounded-xl border border-line bg-surface p-6" aria-label="Periode dan informasi">
      <div class="mb-4">
        <h2 class="m-0 text-[15px] font-medium text-ink">
          <?= $role === 'admin' ? 'Periode dan akun' : 'Informasi periode' ?>
        </h2>
        <p class="mt-1 text-[12px] text-muted">
          <?= $role === 'admin' ? 'Ringkasan tahun ajaran dan pengguna aktif' : 'Status tahun ajaran berjalan' ?>
        </p>
      </div>

      <dl class="m-0 divide-y divide-line text-[13px]">
        <?php if($isSiswa && $profil_siswa): ?>
        <div class="flex items-center justify-between gap-3 py-2.5">
          <dt class="text-muted">NIS</dt>
          <dd class="m-0 font-medium text-ink tabular-nums"><?= htmlspecialchars((string)$profil_siswa['nis'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div class="flex items-center justify-between gap-3 py-2.5">
          <dt class="text-muted">Kelas</dt>
          <dd class="m-0 font-medium text-ink"><?= htmlspecialchars((string)$profil_siswa['nama_kelas'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div class="flex items-center justify-between gap-3 py-2.5">
          <dt class="text-muted">Orang tua</dt>
          <dd class="m-0 font-medium text-ink"><?= htmlspecialchars((string)($profil_siswa['nama_ortu'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div class="flex items-center justify-between gap-3 py-2.5">
          <dt class="text-muted">No. HP orang tua</dt>
          <dd class="m-0 font-medium text-ink tabular-nums"><?= htmlspecialchars((string)($profil_siswa['no_hp_ortu'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <?php elseif($isWaliKelas && $kelas_wali): ?>
        <div class="flex items-center justify-between gap-3 py-2.5">
          <dt class="text-muted">Kelas perwalian</dt>
          <dd class="m-0 font-medium text-ink"><?= htmlspecialchars((string)$kelas_wali['nama_kelas'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <?php endif; ?>
        <div class="flex items-center justify-between gap-3 py-2.5">
          <dt class="text-muted">Tahun ajaran</dt>
          <dd class="m-0 font-medium text-ink tabular-nums"><?= htmlspecialchars((string)$tahun_aktif['tahun'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div class="flex items-center justify-between gap-3 py-2.5">
          <dt class="text-muted">Semester</dt>
          <dd class="m-0 font-medium text-ink"><?= htmlspecialchars(ucfirst((string)$tahun_aktif['semester']), ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <?php if($result_role): ?>
          <?php while($row = $result_role->fetch_assoc()): ?>
          <div class="flex items-center justify-between gap-3 py-2.5">
            <dt class="text-muted">Akun <?= htmlspecialchars(ucwords(str_replace('_', ' ', (string)$row['role'])), ENT_QUOTES, 'UTF-8') ?></dt>
            <dd class="m-0 font-medium text-ink tabular-nums"><?= number_format((int)$row['total'], 0, ',', '.') ?></dd>
          </div>
          <?php endwhile ?>
        <?php endif; ?>
      </dl>
    </section>
  </div>
</div>
