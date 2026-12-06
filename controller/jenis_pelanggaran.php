<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "jenis_pelanggaraan";

function index(){

}

function add(){
    header("location:?type=add");
}

function getKategori($conn){
    $sql = "SELECT id_kategori, nama_kategori FROM kategori_pelanggaran";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function store($conn, $data){
        [
            'id_kategori' => $id_kategori,
            'bobot_poin' => $bobot_poin,
            'nama_pelanggaran' => $nama_pelanggaran,
        ] = $data;

        $sql = "INSERT INTO jenis_pelanggaraan (id_kategori, bobot_poin, nama_pelanggaran) VALUES ('$id_kategori', '$bobot_poin', '$nama_pelanggaran')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/jenis_pelanggaran.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT jenis_pelanggaraan.*, kategori_pelanggaran.nama_kategori FROM jenis_pelanggaraan INNER JOIN kategori_pelanggaran ON jenis_pelanggaraan.id_kategori = kategori_pelanggaran.id_kategori WHERE id_pelanggaran = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'id_kategori' => $id_kategori,
            'bobot_poin' => $bobot_poin,
            'nama_pelanggaran' => $nama_pelanggaran,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET id_kategori = '$id_kategori', bobot_poin = '$bobot_poin', nama_pelanggaran = '$nama_pelanggaran' WHERE id_pelanggaran = $id";

        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/jenis_pelanggaran.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/jenis_pelanggaran.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_pelanggaran = $id" );
            mysqli_commit($conn);

            header("location:/view/jenis_pelanggaran.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/jenis_pelanggaran.php?error=delete");
        }
    }

?>
