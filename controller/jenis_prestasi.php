<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "jenis_prestasi";

function index(){

}

function add(){
    header("location:?type=add");
}

function store($conn, $data){
        [
            'id_prestasi' => $id_prestasi,
            'nama_prestasi' => $nama_prestasi,
            'tingkat' => $tingkat,
            'poin_penghargaan' => $poin_penghargaan,
        ] = $data;

        $sql = "INSERT INTO jenis_prestasi (id_prestasi, nama_prestasi, tingkat, poin_penghargaan) VALUES ('$id_prestasi', '$nama_prestasi', '$tingkat', '$poin_penghargaan')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/jenis_prestasi.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT * FROM jenis_prestasi WHERE id_prestasi = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'nama_prestasi' => $nama_prestasi,
            'tingkat' => $tingkat,
            'poin_penghargaan' => $poin_penghargaan,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET nama_prestasi = '$nama_prestasi', tingkat = '$tingkat', poin_penghargaan = '$poin_penghargaan' WHERE id_prestasi = $id";

        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/jenis_prestasi.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/jenis_prestasi.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_prestasi = $id" );
            mysqli_commit($conn);

            header("location:/view/jenis_prestasi.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/jenis_prestasi.php?error=delete");
        }
    }

?>
