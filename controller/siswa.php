<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "siswa";

function index(){

}

function add(){
    header("location:?type=add");
}

function getOrtu($conn){
    $sql = "SELECT nik, nama_ortu FROM orang_tua";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getKelas($conn){
    $sql = "SELECT id_kelas, nama_kelas FROM kelas";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function createUserForSiswa($conn, $nis, $nama_siswa){
    $username = 'siswa_' . $nis;
    $email = 'siswa' . $nis . '@s-care.sch.id';
    $password = md5('123456');
    $role = 'siswa';

    $sql = "INSERT INTO user (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    mysqli_query($conn, $sql);
    return mysqli_insert_id($conn);
}

function store($conn, $data){
        [
            'nis' => $nis,
            'nama_siswa' => $nama_siswa,
            'jenis_kelamin' => $jenis_kelamin,
            'alamat' => $alamat,
            'nik_ortu' => $nik_ortu,
            'id_kelas' => $id_kelas,
            'total_poin_pelanggaran' => $total_poin_pelanggaran,
            'total_poin_prestasi' => $total_poin_prestasi,
        ] = $data;

        mysqli_begin_transaction($conn);
        try{
            $id_user = createUserForSiswa($conn, $nis, $nama_siswa);
            $sql = "INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, alamat, nik_ortu, id_kelas, id_user, total_poin_pelanggaran, total_poin_prestasi) VALUES ('$nis', '$nama_siswa', '$jenis_kelamin', '$alamat', '$nik_ortu', '$id_kelas', '$id_user', '$total_poin_pelanggaran', '$total_poin_prestasi')";
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/siswa.php?success=ditambahkan");
        } catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/siswa.php?error=tambah");
        }
}

    function show($conn, $id){
        $sql = "SELECT siswa.*, orang_tua.nama_ortu, kelas.nama_kelas FROM siswa INNER JOIN orang_tua ON siswa.nik_ortu = orang_tua.nik INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE siswa.nis = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'nama_siswa' => $nama_siswa,
            'jenis_kelamin' => $jenis_kelamin,
            'alamat' => $alamat,
            'nik_ortu' => $nik_ortu,
            'id_kelas' => $id_kelas,
            'total_poin_pelanggaran' => $total_poin_pelanggaran,
            'total_poin_prestasi' => $total_poin_prestasi,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET nama_siswa = '$nama_siswa', jenis_kelamin = '$jenis_kelamin', alamat = '$alamat', nik_ortu = '$nik_ortu', id_kelas = '$id_kelas', total_poin_pelanggaran = '$total_poin_pelanggaran', total_poin_prestasi = '$total_poin_prestasi' WHERE nis = $id";

        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/siswa.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/siswa.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE nis = $id" );
            mysqli_commit($conn);

            header("location:/view/siswa.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/siswa.php?error=delete");
        }
    }

?>
