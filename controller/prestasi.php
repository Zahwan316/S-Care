<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "catat_prestasi";

function index(){

}

function add(){
    header("location:?type=add");
}

function getSiswa($conn){
    $sql = "SELECT nis, nama_siswa FROM siswa";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getJenisPrestasi($conn){
    $sql = "SELECT id_prestasi, nama_prestasi FROM jenis_prestasi";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getTahunAjaran($conn){
    $sql = "SELECT id_tahun, tahun, semester FROM tahun_ajaran";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function uploadSertifikat($file, $old = ''){
    if(!isset($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE){
        return $old;
    }
    if(($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK){
        return $old;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if(!in_array($ext, $allowed)){
        return $old;
    }

    $dir = __DIR__ . '/../uploads/prestasi/';
    if(!is_dir($dir)){
        mkdir($dir, 0777, true);
    }

    $name = 'prestasi_' . date('YmdHis') . '_' . uniqid() . '.' . $ext;
    if(move_uploaded_file($file['tmp_name'], $dir . $name)){
        if($old && strpos($old, '/uploads/prestasi/') === 0){
            $oldPath = __DIR__ . '/..' . $old;
            if(is_file($oldPath)){
                @unlink($oldPath);
            }
        }
        return '/uploads/prestasi/' . $name;
    }

    return $old;
}

function store($conn, $data){
        [
            'nis' => $nis,
            'id_prestasi' => $id_prestasi,
            'id_tahun_ajar' => $id_tahun_ajar,
            'keterangan' => $keterangan,
            'tanggal_prestasi' => $tanggal_prestasi,
        ] = $data;
        $url_input = trim($data['url_sertifikat'] ?? '');
        $url_sertifikat = '';
        if(isset($_FILES['file_sertifikat']) && ($_FILES['file_sertifikat']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE){
            $url_sertifikat = uploadSertifikat($_FILES['file_sertifikat'], '');
        }
        if($url_sertifikat === ''){
            $url_sertifikat = $url_input;
        }

        $sql = "INSERT INTO catat_prestasi (nis, id_prestasi, id_tahun_ajar, keterangan, url_sertifikat, tanggal_prestasi) VALUES ('$nis', '$id_prestasi', '$id_tahun_ajar', '$keterangan', '$url_sertifikat', '$tanggal_prestasi')";
        //fetch data prestasi
        $data_prestasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT poin_penghargaan from jenis_prestasi WHERE id_prestasi = $id_prestasi"));
        //update poin siswa
        $sql2 = "UPDATE siswa SET total_poin_prestasi = total_poin_prestasi + ". $data_prestasi['poin_penghargaan'] . " WHERE nis = $nis";
        $result = mysqli_query($conn, $sql);
        $result_siswa = mysqli_query($conn,  $sql2);

        header("location:/view/prestasi.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT catat_prestasi.*, siswa.nama_siswa, jenis_prestasi.nama_prestasi, tahun_ajaran.tahun, tahun_ajaran.semester FROM catat_prestasi INNER JOIN siswa ON catat_prestasi.nis = siswa.nis INNER JOIN jenis_prestasi ON catat_prestasi.id_prestasi = jenis_prestasi.id_prestasi INNER JOIN tahun_ajaran ON catat_prestasi.id_tahun_ajar = tahun_ajaran.id_tahun WHERE id_catat_prestasi = $id";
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
            'id_prestasi' => $id_prestasi,
            'id_tahun_ajar' => $id_tahun_ajar,
            'keterangan' => $keterangan,
            'tanggal_prestasi' => $tanggal_prestasi,
        ] = $data;

        // ambil data lama untuk hitung selisih poin
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nis, id_prestasi, url_sertifikat FROM ". TABLE_NAME ." WHERE id_catat_prestasi = $id"));
        $old_prestasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT poin_penghargaan from jenis_prestasi WHERE id_prestasi = " . $old['id_prestasi']));
        $new_prestasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT poin_penghargaan from jenis_prestasi WHERE id_prestasi = $id_prestasi"));
        $url_input = trim($data['url_sertifikat'] ?? ($old['url_sertifikat'] ?? ''));
        $url_sertifikat = $old['url_sertifikat'] ?? '';
        if(isset($_FILES['file_sertifikat']) && ($_FILES['file_sertifikat']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE){
            $uploaded = uploadSertifikat($_FILES['file_sertifikat'], $old['url_sertifikat'] ?? '');
            $url_sertifikat = $uploaded;
        } else {
            $url_sertifikat = $url_input;
        }

        $sql = "UPDATE ". TABLE_NAME . " SET nis = '$nis', id_prestasi = '$id_prestasi', id_tahun_ajar = '$id_tahun_ajar', keterangan = '$keterangan', url_sertifikat = '$url_sertifikat', tanggal_prestasi = '$tanggal_prestasi' WHERE id_catat_prestasi = $id";

        mysqli_begin_transaction($conn);

        try{
            // kurangi poin dari siswa lama
            mysqli_query($conn, "UPDATE siswa SET total_poin_prestasi = total_poin_prestasi - ". $old_prestasi['poin_penghargaan'] . " WHERE nis = " . $old['nis']);
            // tambah poin ke siswa baru/data baru
            mysqli_query($conn, "UPDATE siswa SET total_poin_prestasi = total_poin_prestasi + ". $new_prestasi['poin_penghargaan'] . " WHERE nis = $nis");

            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/prestasi.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/prestasi.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            // ambil data lama untuk mengembalikan poin siswa
            $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nis, id_prestasi FROM ". TABLE_NAME ." WHERE id_catat_prestasi = $id"));
            $old_prestasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT poin_penghargaan from jenis_prestasi WHERE id_prestasi = " . $old['id_prestasi']));
            mysqli_query($conn, "UPDATE siswa SET total_poin_prestasi = total_poin_prestasi - ". $old_prestasi['poin_penghargaan'] . " WHERE nis = " . $old['nis']);

            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_catat_prestasi = $id" );
            mysqli_commit($conn);

            header("location:/view/prestasi.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/prestasi.php?error=delete");
        }
    }

?>
