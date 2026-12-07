<?php
require __DIR__ . "/../koneksi/index.php";

function getKelasWali($conn, $nip){
    $sql = "SELECT id_kelas, nama_kelas FROM kelas WHERE id_wali_kelas = '$nip' LIMIT 1";
    $query = mysqli_query($conn, $sql);
    $data = $query ? mysqli_fetch_assoc($query) : null;

    return $data ?: ['id_kelas' => 0, 'nama_kelas' => '-'];
}

function getProfilSiswa($conn, $nis){
    $sql = "SELECT siswa.nis, siswa.nama_siswa, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi, kelas.nama_kelas,
            orang_tua.nama_ortu, orang_tua.no_hp AS no_hp_ortu
            FROM siswa
            INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas
            LEFT JOIN orang_tua ON siswa.nik_ortu = orang_tua.nik
            WHERE siswa.nis = '$nis'
            LIMIT 1";
    $query = mysqli_query($conn, $sql);
    $data = $query ? mysqli_fetch_assoc($query) : null;

    return $data ?: [
        'nis' => $nis,
        'nama_siswa' => '-',
        'total_poin_pelanggaran' => 0,
        'total_poin_prestasi' => 0,
        'nama_kelas' => '-',
        'nama_ortu' => '-',
        'no_hp_ortu' => '-',
    ];
}

function getDaftarAnak($conn, $nik){
    if($nik === '' || $nik === '-'){
        return mysqli_query($conn, "SELECT siswa.nis, siswa.nama_siswa, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi, kelas.nama_kelas FROM siswa INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE 1=0");
    }

    $sql = "SELECT siswa.nis, siswa.nama_siswa, siswa.total_poin_pelanggaran, siswa.total_poin_prestasi, kelas.nama_kelas
            FROM siswa
            INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas
            WHERE siswa.nik_ortu = '$nik'
            ORDER BY siswa.nama_siswa ASC";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getTotalSiswa($conn, $where = ''){
    $sql = "SELECT COUNT(*) AS total FROM siswa";
    if($where !== ''){
        $sql .= " WHERE $where";
    }
    $query = mysqli_query($conn, $sql);
    $data = $query ? mysqli_fetch_assoc($query) : null;

    return $data['total'] ?? 0;
}

function getTotalPelanggaran($conn, $where = ''){
    $sql = "SELECT COUNT(*) AS total
            FROM catat_pelanggaran
            INNER JOIN siswa ON catat_pelanggaran.nis = siswa.nis";
    if($where !== ''){
        $sql .= " WHERE $where";
    }
    $query = mysqli_query($conn, $sql);
    $data = $query ? mysqli_fetch_assoc($query) : null;

    return $data['total'] ?? 0;
}

function getTotalPrestasi($conn, $where = ''){
    $sql = "SELECT COUNT(*) AS total
            FROM catat_prestasi
            INNER JOIN siswa ON catat_prestasi.nis = siswa.nis";
    if($where !== ''){
        $sql .= " WHERE $where";
    }
    $query = mysqli_query($conn, $sql);
    $data = $query ? mysqli_fetch_assoc($query) : null;

    return $data['total'] ?? 0;
}

function getTotalTindakLanjutBelumSelesai($conn, $where = ''){
    $sql = "SELECT COUNT(*) AS total
            FROM tindak_lanjut_bk
            INNER JOIN siswa ON tindak_lanjut_bk.nis = siswa.nis
            WHERE tindak_lanjut_bk.status_selesai = 'belum'";
    if($where !== ''){
        $sql .= " AND $where";
    }
    $query = mysqli_query($conn, $sql);
    $data = $query ? mysqli_fetch_assoc($query) : null;

    return $data['total'] ?? 0;
}

function getPelanggaranTerbaru($conn, $where = '', $limit = 5){
    $sql = "SELECT siswa.nama_siswa, jenis_pelanggaraan.nama_pelanggaran,
            jenis_pelanggaraan.bobot_poin, catat_pelanggaran.tanggal_kejadian
            FROM catat_pelanggaran
            INNER JOIN siswa ON catat_pelanggaran.nis = siswa.nis
            INNER JOIN jenis_pelanggaraan ON catat_pelanggaran.id_pelanggaran = jenis_pelanggaraan.id_pelanggaran";
    if($where !== ''){
        $sql .= " WHERE $where";
    }
    $sql .= " ORDER BY catat_pelanggaran.tanggal_kejadian DESC LIMIT $limit";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getPrestasiTerbaru($conn, $where = '', $limit = 5){
    $sql = "SELECT siswa.nama_siswa, jenis_prestasi.nama_prestasi,
            jenis_prestasi.poin_penghargaan, catat_prestasi.tanggal_prestasi
            FROM catat_prestasi
            INNER JOIN siswa ON catat_prestasi.nis = siswa.nis
            INNER JOIN jenis_prestasi ON catat_prestasi.id_prestasi = jenis_prestasi.id_prestasi";
    if($where !== ''){
        $sql .= " WHERE $where";
    }
    $sql .= " ORDER BY catat_prestasi.tanggal_prestasi DESC LIMIT $limit";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getTindakLanjutBelumSelesai($conn, $where = '', $limit = 5){
    $sql = "SELECT siswa.nama_siswa, aturan_sanksi.tindakan_sanksi,
            tindak_lanjut_bk.tanggal_panggilan
            FROM tindak_lanjut_bk
            INNER JOIN siswa ON tindak_lanjut_bk.nis = siswa.nis
            INNER JOIN aturan_sanksi ON tindak_lanjut_bk.id_sanksi = aturan_sanksi.id_sanksi
            WHERE tindak_lanjut_bk.status_selesai = 'belum'";
    if($where !== ''){
        $sql .= " AND $where";
    }
    $sql .= " ORDER BY tindak_lanjut_bk.tanggal_panggilan DESC LIMIT $limit";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getTahunAjaranAktif($conn){
    $sql = "SELECT tahun, semester FROM tahun_ajaran WHERE status_aktif = 1 LIMIT 1";
    $query = mysqli_query($conn, $sql);
    $data = $query ? mysqli_fetch_assoc($query) : null;

    return $data ?: ['tahun' => '-', 'semester' => '-'];
}

function getStatistikRole($conn){
    $sql = "SELECT role, COUNT(*) AS total FROM user GROUP BY role ORDER BY role";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function index($conn, $role = '', $jabatan = '', $nip = '', $nik = '', $nis = ''){
    $role = strtolower((string)$role);
    $jabatan = strtolower((string)$jabatan);

    if($role === 'guru' && ($jabatan === '' || $jabatan === '-') && $nip !== '' && $nip !== '-'){
        $rg = mysqli_query($conn, "SELECT jabatan FROM guru WHERE nip = '$nip' LIMIT 1");
        $gg = $rg ? mysqli_fetch_assoc($rg) : null;
        if(!empty($gg['jabatan'])){ $jabatan = strtolower((string)$gg['jabatan']); }
    }

    $where_siswa = '';
    $where_pelanggaran = '';
    $where_prestasi = '';
    $where_bk = '';
    $kelas_wali = null;
    $profil_siswa = null;
    $daftar_anak = null;

    if($role === 'guru' && $jabatan === 'wali_kelas'){
        $kelas_wali = getKelasWali($conn, $nip);
        $id_kelas = $kelas_wali['id_kelas'];
        $where_siswa = "siswa.id_kelas = '$id_kelas'";
        $where_pelanggaran = "siswa.id_kelas = '$id_kelas'";
        $where_prestasi = "siswa.id_kelas = '$id_kelas'";
        $where_bk = "siswa.id_kelas = '$id_kelas'";
    } else if($role === 'guru' && $jabatan === 'mapel'){
        $where_pelanggaran = "catat_pelanggaran.nip_pelapor = '$nip'";
        $where_prestasi = "catat_prestasi.nip_pencatat = '$nip'";
        $where_bk = "1=0";
    } else if($role === 'orang tua' || $role === 'orang_tua'){
        if($nik === '' || $nik === '-'){
            $where_siswa = "1=0";
            $where_pelanggaran = "1=0";
            $where_prestasi = "1=0";
            $where_bk = "1=0";
        } else {
            $where_siswa = "siswa.nik_ortu = '$nik'";
            $where_pelanggaran = "siswa.nik_ortu = '$nik'";
            $where_prestasi = "siswa.nik_ortu = '$nik'";
            $where_bk = "siswa.nik_ortu = '$nik'";
        }
        $daftar_anak = getDaftarAnak($conn, $nik);
    } else if($role === 'siswa'){
        if($nis === '' || $nis === '-'){
            $where_siswa = "1=0";
            $where_pelanggaran = "1=0";
            $where_prestasi = "1=0";
            $where_bk = "1=0";
        } else {
            $where_siswa = "siswa.nis = '$nis'";
            $where_pelanggaran = "siswa.nis = '$nis'";
            $where_prestasi = "siswa.nis = '$nis'";
            $where_bk = "siswa.nis = '$nis'";
            $profil_siswa = getProfilSiswa($conn, $nis);
        }
    }

    return [
        'role' => $role,
        'jabatan' => $jabatan,
        'total_siswa' => getTotalSiswa($conn, $where_siswa),
        'total_pelanggaran' => getTotalPelanggaran($conn, $where_pelanggaran),
        'total_prestasi' => getTotalPrestasi($conn, $where_prestasi),
        'total_bk_aktif' => getTotalTindakLanjutBelumSelesai($conn, $where_bk),
        'pelanggaran_terbaru' => getPelanggaranTerbaru($conn, $where_pelanggaran),
        'prestasi_terbaru' => getPrestasiTerbaru($conn, $where_prestasi),
        'tindak_lanjut_bk' => getTindakLanjutBelumSelesai($conn, $where_bk),
        'tahun_aktif' => getTahunAjaranAktif($conn),
        'statistik_role' => ($role === 'admin') ? getStatistikRole($conn) : null,
        'kelas_wali' => $kelas_wali,
        'profil_siswa' => $profil_siswa,
        'daftar_anak' => $daftar_anak,
    ];
}
?>
