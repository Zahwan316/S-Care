<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "kelas";

function index(){

}

function add(){
    header("location:?type=add");
}

function getGuru($conn){
    $sql = "SELECT guru.nip, guru.nama_guru FROM guru";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function getJurusan($conn){
    $sql = "SELECT jurusan.id_jurusan, jurusan.nama_jurusan from jurusan";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function store($conn, $data){
        [
            'id_jurusan' => $id_jurusan,
            'nama_kelas' => $nama_kelas,
            'tingkat' => $tingkat,
            'id_wali_kelas' => $id_wali_kelas,
        ] = $data;

        $sql = "INSERT INTO kelas (id_jurusan, nama_kelas, tingkat, id_wali_kelas) VALUES ('$id_jurusan', '$nama_kelas', '$tingkat', '$id_wali_kelas')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/kelas.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT kelas.*, jurusan.nama_jurusan, guru.nama_guru FROM ". TABLE_NAME . " INNER JOIN jurusan ON kelas.id_jurusan = jurusan.id_jurusan INNER JOIN guru ON kelas.id_wali_kelas = guru.nip WHERE id_kelas = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'id_jurusan' => $id_jurusan,
            'nama_kelas' => $nama_kelas,
            'tingkat' => $tingkat,
            'id_wali_kelas' => $id_wali_kelas,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET id_jurusan = '$id_jurusan', nama_kelas = '$nama_kelas', tingkat = '$tingkat', id_wali_kelas = '$id_wali_kelas' WHERE id_kelas = $id";


        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/kelas.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/kelas.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_kelas = $id" );
            mysqli_commit($conn);

            header("location:/view/kelas.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/kelas.php?error=delete");
        }
    }

?>
