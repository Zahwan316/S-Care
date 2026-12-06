<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "aturan_sanksi";

function index(){

}

function add(){
    header("location:?type=add");
}

function store($conn, $data){
        [
            'id_sanksi' => $id_sanksi,
            'tindakan_sanksi' => $tindakan_sanksi,
            'batas_poin_min' => $batas_poin_min,
            'batas_poin_max' => $batas_poin_max,
        ] = $data;

        $sql = "INSERT INTO aturan_sanksi (id_sanksi, tindakan_sanksi, batas_poin_min, batas_poin_max) VALUES ('$id_sanksi', '$tindakan_sanksi', '$batas_poin_min', '$batas_poin_max')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/jenis_sanksi.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT * FROM aturan_sanksi WHERE id_sanksi = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'tindakan_sanksi' => $tindakan_sanksi,
            'batas_poin_min' => $batas_poin_min,
            'batas_poin_max' => $batas_poin_max,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET tindakan_sanksi = '$tindakan_sanksi', batas_poin_min = '$batas_poin_min', batas_poin_max = '$batas_poin_max' WHERE id_sanksi = $id";

        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/jenis_sanksi.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/jenis_sanksi.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_sanksi = $id" );
            mysqli_commit($conn);

            header("location:/view/jenis_sanksi.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/jenis_sanksi.php?error=delete");
        }
    }

?>
