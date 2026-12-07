<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "orang_tua";

function index(){

}

function add(){
    header("location:?type=add");
}

function getUser($conn){
    $sql = "SELECT id_user, username FROM user";
    $query = mysqli_query($conn, $sql);

    return $query;
}

function createUserForOrtu($conn, $nik, $nama_ortu){
    $username = 'ortu_' . $nik;
    $email = 'ortu' . $nik . '@s-care.sch.id';
    $password = md5('123456');
    $role = 'orang_tua';

    $sql = "INSERT INTO user (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    $ok = mysqli_query($conn, $sql);
    if(!$ok){ throw new Exception('Gagal membuat user orang tua'); }
    return mysqli_insert_id($conn);
}

function store($conn, $data){
        [
            'nik' => $nik,
            'nama_ortu' => $nama_ortu,
            'no_hp' => $no_hp,
            'alamat' => $alamat,
        ] = $data;

        mysqli_begin_transaction($conn);
        try{
            $id_user = createUserForOrtu($conn, $nik, $nama_ortu);
            $sql = "INSERT INTO orang_tua (nik, id_user, nama_ortu, no_hp, alamat) VALUES ('$nik', '$id_user', '$nama_ortu', '$no_hp', '$alamat')";
            $ok = mysqli_query($conn, $sql);
            if(!$ok){ throw new Exception('Gagal menyimpan orang tua'); }
            mysqli_commit($conn);
            header("location:/view/orang_tua.php?success=ditambahkan");
        } catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/orang_tua.php?error=tambah");
        }
}

    function show($conn, $id){
        $sql = "SELECT orang_tua.*, user.username, user.email FROM ". TABLE_NAME . " LEFT JOIN user ON orang_tua.id_user = user.id_user WHERE nik = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'nama_ortu' => $nama_ortu,
            'no_hp' => $no_hp,
            'alamat' => $alamat,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET nama_ortu = '$nama_ortu', no_hp = '$no_hp', alamat = '$alamat' WHERE nik = $id";

        mysqli_begin_transaction($conn);

        try{
            $ok = mysqli_query($conn, $sql);
            if(!$ok){ throw new Exception('Gagal update orang tua'); }
            mysqli_commit($conn);
            header("location:/view/orang_tua.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/orang_tua.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            $ok = mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE nik = $id" );
            if(!$ok){ throw new Exception('Gagal hapus orang tua'); }
            mysqli_commit($conn);

            header("location:/view/orang_tua.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/orang_tua.php?error=delete");
        }
    }

?>
