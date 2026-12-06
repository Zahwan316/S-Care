<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "catat_pelanggaran";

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

function store($conn, $data){
        [
            
            'nis' => $nis,
            'id_pelanggaran' => $id_pelanggaran,
            'nip_pelapor' => $nip_pelapor,
            'id_tahun_ajaran' => $id_tahun_ajaran,
            'kronologi' => $kronologi,
            'url_bukti_foto' => $url_bukti_foto,
            'tanggal_kejadian' => $tanggal_kejadian,
        ] = $data;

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
            'url_bukti_foto' => $url_bukti_foto,
            'tanggal_kejadian' => $tanggal_kejadian,
        ] = $data;

        // ambil data lama untuk hitung selisih poin
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nis, id_pelanggaran FROM ". TABLE_NAME ." WHERE id_catat_pelanggaran = $id"));
        $old_pelanggaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT bobot_poin from jenis_pelanggaraan WHERE id_pelanggaran = " . $old['id_pelanggaran']));
        $new_pelanggaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT bobot_poin from jenis_pelanggaraan WHERE id_pelanggaran = $id_pelanggaran"));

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
