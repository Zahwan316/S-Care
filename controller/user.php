<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "user";

function index(){

}

function add(){
    header("location:?type=add");
}

function store($conn, $data){
        [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ] = $data;

        $password = md5($password);
        $sql = "INSERT INTO user (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/user.php?success=ditambahkan");
}

    function show($conn, $id){
        $sql = "SELECT id_user, username, email, role, created_at, updated_at FROM user WHERE id_user = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ] = $data;
        $password = trim((string)$password);
        if($password !== ''){
            $password = md5($password);
            $sql = "UPDATE ". TABLE_NAME . " SET username = '$username', email = '$email', password = '$password', role = '$role' WHERE id_user = $id";
        } else {
            $sql = "UPDATE ". TABLE_NAME . " SET username = '$username', email = '$email', role = '$role' WHERE id_user = $id";
        }

        mysqli_begin_transaction($conn);

        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/user.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/user.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_user = $id" );
            mysqli_commit($conn);

            header("location:/view/user.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/user.php?error=delete");
        }
    }

?>
