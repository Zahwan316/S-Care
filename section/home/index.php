<?php
    require __DIR__ . '/../../koneksi/index.php';
    require __DIR__ . '/../../controller/access.php';

    $sql_siswa = "SELECT COUNT(*) AS total FROM siswa;";
    $result_siswa = mysqli_query($conn, $sql_siswa);
    $total_siswa = mysqli_fetch_assoc($result_siswa)['total'];

    $sql_pelanggaran = "SELECT COUNT(*) AS total FROM catat_pelanggaran;";
    $result_pelanggaran = mysqli_query($conn, $sql_pelanggaran);
    $total_pelanggaran = mysqli_fetch_assoc($result_pelanggaran)['total'];

    $sql_prestasi = "SELECT COUNT(*) AS total FROM catat_prestasi;";
    $result_prestasi = mysqli_query($conn, $sql_prestasi);
    $total_prestasi = mysqli_fetch_assoc($result_prestasi)['total'];

    $sql_pelanggaran_terbaru = "SELECT siswa.nama_siswa, jenis_pelanggaraan.nama_pelanggaran,
            jenis_pelanggaraan.bobot_poin, catat_pelanggaran.tanggal_kejadian
            FROM catat_pelanggaran
            INNER JOIN siswa ON catat_pelanggaran.nis = siswa.nis
            INNER JOIN jenis_pelanggaraan ON catat_pelanggaran.id_pelanggaran = jenis_pelanggaraan.id_pelanggaran
            ORDER BY catat_pelanggaran.tanggal_kejadian DESC LIMIT 5
            ";
    $result_pelanggaran_terbaru = mysqli_query($conn, $sql_pelanggaran_terbaru);

    $sql_prestasi_terbaru = "SELECT siswa.nama_siswa, jenis_prestasi.nama_prestasi,
            jenis_prestasi.poin_penghargaan, catat_prestasi.tanggal_prestasi
            FROM catat_prestasi
            INNER JOIN siswa ON catat_prestasi.nis = siswa.nis
            INNER JOIN jenis_prestasi ON catat_prestasi.id_prestasi = jenis_prestasi.id_prestasi
            ORDER BY catat_prestasi.tanggal_prestasi DESC LIMIT 5
            ";
    $result_prestasi_terbaru = mysqli_query($conn, $sql_prestasi_terbaru);

    $sql_bk = "SELECT siswa.nama_siswa, aturan_sanksi.tindakan_sanksi,
            tindak_lanjut_bk.tanggal_panggilan
            FROM tindak_lanjut_bk
            INNER JOIN siswa ON tindak_lanjut_bk.nis = siswa.nis
            INNER JOIN aturan_sanksi ON tindak_lanjut_bk.id_sanksi = aturan_sanksi.id_sanksi
            WHERE tindak_lanjut_bk.status_selesai = 'belum'
            ORDER BY tindak_lanjut_bk.tanggal_panggilan DESC LIMIT 5
            ";
    $result_bk = mysqli_query($conn, $sql_bk);

    $sql_tahun = "SELECT tahun, semester FROM tahun_ajaran WHERE status_aktif = 1 LIMIT 1;";
    $result_tahun = mysqli_query($conn, $sql_tahun);
    $tahun_aktif = mysqli_fetch_assoc($result_tahun) ?: ['tahun' => '-', 'semester' => '-'];

    $sql_role = "SELECT role, COUNT(*) AS total FROM user GROUP BY role ORDER BY role;";
    $result_role = mysqli_query($conn, $sql_role);
?>

<div class="erp-page-heading">
  <h1 class="erp-page-title">Dashboard</h1>
  <p class="erp-card-subtitle">Ringkasan data sekolah</p>
</div>

<section class="erp-kpi-grid" aria-label="Ringkasan utama">
  <article class="erp-card erp-kpi-card">
    <div class="erp-kpi-top">
      <div>
        <h3 class="erp-kpi-title">Total Siswa</h3>
        <p class="erp-kpi-subtitle">Siswa yang terdaftar</p>
      </div>
    </div>
    <div class="erp-kpi-bottom">
      <div class="erp-kpi-metrics"><span class="erp-kpi-value"><?= $total_siswa ?></span></div>
    </div>
  </article>

  <article class="erp-card erp-kpi-card">
    <div class="erp-kpi-top">
      <div>
        <h3 class="erp-kpi-title">Total Pelanggaran</h3>
        <p class="erp-kpi-subtitle">Catatan pelanggaran siswa</p>
      </div>
    </div>
    <div class="erp-kpi-bottom">
      <div class="erp-kpi-metrics"><span class="erp-kpi-value"><?= $total_pelanggaran ?></span></div>
    </div>
  </article>

  <article class="erp-card erp-kpi-card">
    <div class="erp-kpi-top">
      <div>
        <h3 class="erp-kpi-title">Total Prestasi</h3>
        <p class="erp-kpi-subtitle">Catatan prestasi siswa</p>
      </div>
    </div>
    <div class="erp-kpi-bottom">
      <div class="erp-kpi-metrics"><span class="erp-kpi-value"><?= $total_prestasi ?></span></div>
    </div>
  </article>
</section>

<div class="erp-invoice-grid">
  <section class="erp-card erp-invoice-card">
    <div class="erp-card-header">
      <div>
        <h2 class="erp-card-title">Pelanggaran Terbaru</h2>
        <p class="erp-card-subtitle">5 data terbaru</p>
      </div>
    </div>
    <div class="erp-table-wrap">
      <table class="erp-table">
        <thead>
          <tr><th scope="col">Tanggal</th><th scope="col">Nama Siswa</th><th scope="col">Pelanggaran</th><th scope="col">Poin</th></tr>
        </thead>
        <tbody>
          <?php while($row = $result_pelanggaran_terbaru->fetch_assoc()): ?>
          <tr>
            <td><?= $row['tanggal_kejadian'] ?></td>
            <td><?= $row['nama_siswa'] ?></td>
            <td><?= $row['nama_pelanggaran'] ?></td>
            <td><?= $row['bobot_poin'] ?></td>
          </tr>
          <?php endwhile ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="erp-card erp-invoice-card">
    <div class="erp-card-header">
      <div>
        <h2 class="erp-card-title">Prestasi Terbaru</h2>
        <p class="erp-card-subtitle">5 data terbaru</p>
      </div>
    </div>
    <div class="erp-table-wrap">
      <table class="erp-table">
        <thead>
          <tr><th scope="col">Tanggal</th><th scope="col">Nama Siswa</th><th scope="col">Prestasi</th><th scope="col">Poin</th></tr>
        </thead>
        <tbody>
          <?php while($row = $result_prestasi_terbaru->fetch_assoc()): ?>
          <tr>
            <td><?= $row['tanggal_prestasi'] ?></td>
            <td><?= $row['nama_siswa'] ?></td>
            <td><?= $row['nama_prestasi'] ?></td>
            <td><?= $row['poin_penghargaan'] ?></td>
          </tr>
          <?php endwhile ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<div class="erp-invoice-grid">
  <section class="erp-card erp-invoice-card">
    <div class="erp-card-header">
      <div>
        <h2 class="erp-card-title">Tindak Lanjut Belum Selesai</h2>
        <p class="erp-card-subtitle">Perlu ditindaklanjuti guru BK</p>
      </div>
    </div>
    <div class="erp-table-wrap">
      <table class="erp-table">
        <thead>
          <tr><th scope="col">Tanggal Panggilan</th><th scope="col">Nama Siswa</th><th scope="col">Sanksi</th></tr>
        </thead>
        <tbody>
          <?php while($row = $result_bk->fetch_assoc()): ?>
          <tr>
            <td><?= $row['tanggal_panggilan'] ?></td>
            <td><?= $row['nama_siswa'] ?></td>
            <td><?= $row['tindakan_sanksi'] ?></td>
          </tr>
          <?php endwhile ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="erp-card erp-invoice-card">
    <div class="erp-card-header">
      <div>
        <h2 class="erp-card-title">Info Sistem</h2>
        <p class="erp-card-subtitle">Tahun ajaran dan akun pengguna</p>
      </div>
    </div>
    <div class="erp-table-wrap">
      <table class="erp-table">
        <thead>
          <tr><th scope="col">Keterangan</th><th scope="col">Nilai</th></tr>
        </thead>
        <tbody>
          <tr>
            <td>Tahun ajaran aktif</td>
            <td><?= $tahun_aktif['tahun'] ?> · Semester <?= $tahun_aktif['semester'] ?></td>
          </tr>
          <?php while($row = $result_role->fetch_assoc()): ?>
          <tr>
            <td>User <?= ucwords(str_replace('_', ' ', $row['role'])) ?></td>
            <td><?= $row['total'] ?></td>
          </tr>
          <?php endwhile ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
