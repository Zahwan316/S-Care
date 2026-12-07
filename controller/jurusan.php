<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "jurusan";

function index(){

}

function add(){
    header("location:?type=add");
}

function store($conn, $data){
        [
            'nama_jurusan' => $nama_jurusan,
        ] = $data;
       /*  $check = "SELECT jurusan.nama_jurusan WHERE jurusan.nama_jurusan = '$nama_jurusan'";
        $res_check = mysqli_query($conn, $check);
        $data = mysqli_fetch_assoc($res_check);
        if($data != null || $data == ''){
          var_dump("Data sudah ada!");  
          exit;
        } */
        $sql = "INSERT INTO jurusan (nama_jurusan) VALUES ('$nama_jurusan')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/jurusan.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT * FROM jurusan WHERE id_jurusan = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'nama_jurusan' => $nama_jurusan,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET nama_jurusan = '$nama_jurusan' WHERE id_jurusan = $id";

        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/jurusan.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/jurusan.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_jurusan = $id" );
            mysqli_commit($conn);

            header("location:/view/jurusan.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/jurusan.php?error=delete");
        }
    }

?>
