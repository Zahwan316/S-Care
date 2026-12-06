<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "tindak_lanjut_bk";

function index(){

}

function add(){
    header("location:?type=add");
}

function getGuru($conn){
    $sql = "SELECT nip, nama_guru FROM guru WHERE jabatan = 'bk' OR jabatan = 'wali_kelas' OR jabatan = 'mapel'";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getSiswa($conn){
    $sql = "SELECT nis, nama_siswa FROM siswa";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getSanksi($conn){
    $sql = "SELECT id_sanksi, tindakan_sanksi FROM aturan_sanksi";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function store($conn, $data){
        [
            'id_tindak_lanjut' => $id_tindak_lanjut,
            'nip_guru_bk' => $nip_guru_bk,
            'nis' => $nis,
            'id_sanksi' => $id_sanksi,
            'tanggal_panggilan' => $tanggal_panggilan,
            'hasil_konseling' => $hasil_konseling,
            'status_selesai' => $status_selesai,
        ] = $data;

        $sql = "INSERT INTO tindak_lanjut_bk (id_tindak_lanjut, nip_guru_bk, nis, id_sanksi, tanggal_panggilan, hasil_konseling, status_selesai) VALUES ('$id_tindak_lanjut', '$nip_guru_bk', '$nis', '$id_sanksi', '$tanggal_panggilan', '$hasil_konseling', '$status_selesai')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/tindak_lanjut.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT tindak_lanjut_bk.*, siswa.nama_siswa, guru.nama_guru AS guru_bk, aturan_sanksi.tindakan_sanksi FROM tindak_lanjut_bk INNER JOIN siswa ON tindak_lanjut_bk.nis = siswa.nis INNER JOIN guru ON tindak_lanjut_bk.nip_guru_bk = guru.nip INNER JOIN aturan_sanksi ON tindak_lanjut_bk.id_sanksi = aturan_sanksi.id_sanksi WHERE id_tindak_lanjut = '$id'";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'nip_guru_bk' => $nip_guru_bk,
            'nis' => $nis,
            'id_sanksi' => $id_sanksi,
            'tanggal_panggilan' => $tanggal_panggilan,
            'hasil_konseling' => $hasil_konseling,
            'status_selesai' => $status_selesai,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET nip_guru_bk = '$nip_guru_bk', nis = '$nis', id_sanksi = '$id_sanksi', tanggal_panggilan = '$tanggal_panggilan', hasil_konseling = '$hasil_konseling', status_selesai = '$status_selesai' WHERE id_tindak_lanjut = '$id'";

        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/tindak_lanjut.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/tindak_lanjut.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_tindak_lanjut = '$id'" );
            mysqli_commit($conn);

            header("location:/view/tindak_lanjut.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/tindak_lanjut.php?error=delete");
        }
    }

?>
