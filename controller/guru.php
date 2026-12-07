<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "guru";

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

function createUserForGuru($conn, $nip, $nama_guru){
    $username = 'guru_' . $nip;
    $email = 'guru' . $nip . '@s-care.sch.id';
    $password = md5('123456');
    $role = 'guru';

    $sql = "INSERT INTO user (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
    $ok = mysqli_query($conn, $sql);
    if(!$ok){ throw new Exception('Gagal membuat user guru'); }
    return mysqli_insert_id($conn);
}

function store($conn, $data){
        [
            'nip' => $nip,
            'nama_guru' => $nama_guru,
            'jabatan' => $jabatan,
        ] = $data;

        mysqli_begin_transaction($conn);
        try{
            $id_user = createUserForGuru($conn, $nip, $nama_guru);
            $sql = "INSERT INTO guru (nip, id_user, nama_guru, jabatan) VALUES ('$nip', '$id_user', '$nama_guru', '$jabatan')";
            $ok = mysqli_query($conn, $sql);
            if(!$ok){ throw new Exception('Gagal menyimpan guru'); }
            mysqli_commit($conn);
            header("location:/view/guru.php?success=ditambahkan");
        } catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/guru.php?error=tambah");
        }
}

    function show($conn, $id){
        $sql = "SELECT guru.*, user.username, user.email FROM ". TABLE_NAME . " LEFT JOIN user ON guru.id_user = user.id_user WHERE nip = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'nama_guru' => $nama_guru,
            'jabatan' => $jabatan,
        ] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET nama_guru = '$nama_guru', jabatan = '$jabatan' WHERE nip = $id";

        mysqli_begin_transaction($conn);

        try{
            $ok = mysqli_query($conn, $sql);
            if(!$ok){ throw new Exception('Gagal update guru'); }
            mysqli_commit($conn);
            header("location:/view/guru.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/guru.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            $ok = mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE nip = $id" );
            if(!$ok){ throw new Exception('Gagal hapus guru'); }
            mysqli_commit($conn);

            header("location:/view/guru.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/guru.php?error=delete");
        }
    }

?>
