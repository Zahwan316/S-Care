<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "catat_pelanggaran";

function index($conn, $role = '', $jabatan = '', $nip = '', $nik = '', $nis = ''){
    $role = strtolower((string)$role);
    $jabatan = strtolower((string)$jabatan);

    if($role === 'guru' && ($jabatan === '' || $jabatan === '-') && $nip !== '' && $nip !== '-'){
        $rg = mysqli_query($conn, "SELECT jabatan FROM guru WHERE nip = '$nip' LIMIT 1");
        $gg = $rg ? mysqli_fetch_assoc($rg) : null;
        if(!empty($gg['jabatan'])){ $jabatan = strtolower((string)$gg['jabatan']); }
    }

    $sql = "SELECT catat_pelanggaran.id_catat_pelanggaran, siswa.nis, siswa.nama_siswa, jenis_pelanggaraan.nama_pelanggaran,
            jenis_pelanggaraan.bobot_poin, guru.nama_guru AS pelapor,
            tahun_ajaran.tahun, catat_pelanggaran.tanggal_kejadian, catat_pelanggaran.kronologi
            FROM catat_pelanggaran
            INNER JOIN siswa ON catat_pelanggaran.nis = siswa.nis
            INNER JOIN jenis_pelanggaraan ON catat_pelanggaran.id_pelanggaran = jenis_pelanggaraan.id_pelanggaran
            INNER JOIN guru ON catat_pelanggaran.nip_pelapor = guru.nip
            INNER JOIN tahun_ajaran ON catat_pelanggaran.id_tahun_ajaran = tahun_ajaran.id_tahun";

    if($role == 'guru' && $jabatan === 'wali_kelas'){
        $sql_kelas = "SELECT kelas.id_kelas FROM kelas WHERE kelas.id_wali_kelas = '$nip' LIMIT 1";
        $res_kelas = mysqli_query($conn, $sql_kelas);
        $kelas = mysqli_fetch_assoc($res_kelas);
        $id_kelas_wali = $kelas['id_kelas'] ?? 0;
        $sql .= " WHERE siswa.id_kelas = '$id_kelas_wali'";
    } else if($role == 'guru' && $jabatan === 'mapel'){
        $sql .= " WHERE catat_pelanggaran.nip_pelapor = '$nip'";
    } else if($role == 'orang tua' || $role == 'orang_tua'){
        if($nik === '' || $nik === '-'){
            $sql .= " WHERE 1=0";
        } else {
            $sql .= " WHERE siswa.nik_ortu = '$nik'";
        }
    } else if($role == 'siswa'){
        if($nis === '' || $nis === '-'){
            $sql .= " WHERE 1=0";
        } else {
            $sql .= " WHERE siswa.nis = '$nis'";
        }
    }

    $sql .= " ORDER BY catat_pelanggaran.created_at DESC";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function add(){
    header("location:?type=add");
}

function getSiswa($conn){
    $sql = "SELECT nis, nama_siswa FROM siswa";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getJenisPelanggaran($conn){
    $sql = "SELECT id_pelanggaran, nama_pelanggaran FROM jenis_pelanggaraan";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getGuru($conn){
    $sql = "SELECT nip, nama_guru FROM guru";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getTahunAjaran($conn){
    $sql = "SELECT id_tahun, tahun, semester FROM tahun_ajaran";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function uploadBuktiFoto($file, $old = ''){
    if(!isset($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE){
        return $old;
    }
    if(($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK){
        return $old;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if(!in_array($ext, $allowed)){
        return $old;
    }

    $dir = __DIR__ . '/../uploads/pelanggaran/';
    if(!is_dir($dir)){
        mkdir($dir, 0777, true);
    }

    $name = 'pelanggaran_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
    if(move_uploaded_file($file['tmp_name'], $dir . $name)){
        if($old && strpos($old, '/uploads/pelanggaran/') === 0){
            $oldPath = __DIR__ . '/..' . $old;
            if(is_file($oldPath)){
                @unlink($oldPath);
            }
        }
        return '/uploads/pelanggaran/' . $name;
    }

    return $old;
}

function store($conn, $data){
        [
            
            'nis' => $nis,
            'id_pelanggaran' => $id_pelanggaran,
            'nip_pelapor' => $nip_pelapor,
            'id_tahun_ajaran' => $id_tahun_ajaran,
            'kronologi' => $kronologi,
            'tanggal_kejadian' => $tanggal_kejadian,
        ] = $data;
        $url_input = trim($data['url_bukti_foto'] ?? '');
        $url_bukti_foto = '';
        if(isset($_FILES['file_bukti_foto']) && ($_FILES['file_bukti_foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE){
            $url_bukti_foto = uploadBuktiFoto($_FILES['file_bukti_foto'], '');
        }
        if($url_bukti_foto === ''){
            $url_bukti_foto = $url_input;
        }

        $sql = "INSERT INTO catat_pelanggaran (nis, id_pelanggaran, nip_pelapor, id_tahun_ajaran, kronologi, url_bukti_foto, tanggal_kejadian) VALUES ( '$nis', '$id_pelanggaran', '$nip_pelapor', '$id_tahun_ajaran', '$kronologi', '$url_bukti_foto', '$tanggal_kejadian')";
        //fetch data pelanggaran
        $data_pelanggaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT bobot_poin from jenis_pelanggaraan WHERE id_pelanggaran = $id_pelanggaran"));
        //update poin siswa
        $sql2 = "UPDATE siswa SET total_poin_pelanggaran = total_poin_pelanggaran + ". $data_pelanggaran['bobot_poin'] . " WHERE nis = $nis";
        $result = mysqli_query($conn, $sql);
        $result_siswa = mysqli_query($conn,  $sql2);

        header("location:/view/pelanggaran.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT catat_pelanggaran.*, siswa.nama_siswa, jenis_pelanggaraan.nama_pelanggaran, guru.nama_guru AS pelapor, tahun_ajaran.tahun, tahun_ajaran.semester FROM catat_pelanggaran INNER JOIN siswa ON catat_pelanggaran.nis = siswa.nis INNER JOIN jenis_pelanggaraan ON catat_pelanggaran.id_pelanggaran = jenis_pelanggaraan.id_pelanggaran INNER JOIN guru ON catat_pelanggaran.nip_pelapor = guru.nip INNER JOIN tahun_ajaran ON catat_pelanggaran.id_tahun_ajaran = tahun_ajaran.id_tahun WHERE id_catat_pelanggaran = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'nis' => $nis,
            'id_pelanggaran' => $id_pelanggaran,
            'nip_pelapor' => $nip_pelapor,
            'id_tahun_ajaran' => $id_tahun_ajaran,
            'kronologi' => $kronologi,
            'tanggal_kejadian' => $tanggal_kejadian,
        ] = $data;

        // ambil data lama untuk hitung selisih poin
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nis, id_pelanggaran, url_bukti_foto FROM ". TABLE_NAME ." WHERE id_catat_pelanggaran = $id"));
        $old_pelanggaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT bobot_poin from jenis_pelanggaraan WHERE id_pelanggaran = " . $old['id_pelanggaran']));
        $new_pelanggaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT bobot_poin from jenis_pelanggaraan WHERE id_pelanggaran = $id_pelanggaran"));
        $url_input = trim($data['url_bukti_foto'] ?? ($old['url_bukti_foto'] ?? ''));
        $url_bukti_foto = $old['url_bukti_foto'] ?? '';
        if(isset($_FILES['file_bukti_foto']) && ($_FILES['file_bukti_foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE){
            $uploaded = uploadBuktiFoto($_FILES['file_bukti_foto'], $old['url_bukti_foto'] ?? '');
            $url_bukti_foto = $uploaded;
        } else {
            $url_bukti_foto = $url_input;
        }

        $sql = "UPDATE ". TABLE_NAME . " SET nis = '$nis', id_pelanggaran = '$id_pelanggaran', nip_pelapor = '$nip_pelapor', id_tahun_ajaran = '$id_tahun_ajaran', kronologi = '$kronologi', url_bukti_foto = '$url_bukti_foto', tanggal_kejadian = '$tanggal_kejadian' WHERE id_catat_pelanggaran = $id";

        mysqli_begin_transaction($conn);

        try{
            // kurangi poin dari siswa lama
            mysqli_query($conn, "UPDATE siswa SET total_poin_pelanggaran = total_poin_pelanggaran - ". $old_pelanggaran['bobot_poin'] . " WHERE nis = " . $old['nis']);
            // tambah poin ke siswa baru/data baru
            mysqli_query($conn, "UPDATE siswa SET total_poin_pelanggaran = total_poin_pelanggaran + ". $new_pelanggaran['bobot_poin'] . " WHERE nis = $nis");

            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/pelanggaran.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/pelanggaran.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            // ambil data lama untuk mengembalikan poin siswa
            $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nis, id_pelanggaran FROM ". TABLE_NAME ." WHERE id_catat_pelanggaran = $id"));
            $old_pelanggaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT bobot_poin from jenis_pelanggaraan WHERE id_pelanggaran = " . $old['id_pelanggaran']));
            mysqli_query($conn, "UPDATE siswa SET total_poin_pelanggaran = total_poin_pelanggaran - ". $old_pelanggaran['bobot_poin'] . " WHERE nis = " . $old['nis']);

            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_catat_pelanggaran = $id" );
            mysqli_commit($conn);

            header("location:/view/pelanggaran.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/pelanggaran.php?error=delete");
        }
    }

?>
