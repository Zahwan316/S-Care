<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "kategori_pelanggaran";

function index(){

}

function add(){
    header("location:?type=add");
}

function store($conn, $data){
        [
            'id_kategori' => $id_kategori,
            'nama_kategori' => $nama_kategori,
        ] = $data;

        $sql = "INSERT INTO kategori_pelanggaran (id_kategori, nama_kategori) VALUES ('$id_kategori', '$nama_kategori')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/kategori_pelanggaran.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT * FROM kategori_pelanggaran WHERE id_kategori = '$id'";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'nama_kategori' => $nama_kategori,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET nama_kategori = '$nama_kategori' WHERE id_kategori = '$id'";

        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/kategori_pelanggaran.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/kategori_pelanggaran.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_kategori = '$id'" );
            mysqli_commit($conn);

            header("location:/view/kategori_pelanggaran.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/kategori_pelanggaran.php?error=delete");
        }
    }

?>
