<?php
require __DIR__ . "/../koneksi/index.php";

const TABLE_NAME = "user";

function getUserBySession($conn, $id_user = '', $email = '', $role = '', $nip = '', $nik = '', $nis = ''){
    $role = strtolower((string)$role);

    if($id_user !== '' && $id_user !== '-'){
        $sql = "SELECT * FROM " . TABLE_NAME . " WHERE id_user = '$id_user' LIMIT 1";
        $query = mysqli_query($conn, $sql);
        if($query && $row = mysqli_fetch_assoc($query)){
            return $row;
        }
    }

    if($role === 'guru' && $nip !== '' && $nip !== '-'){
        $sql = "SELECT user.* FROM user INNER JOIN guru ON guru.id_user = user.id_user WHERE guru.nip = '$nip' LIMIT 1";
        $query = mysqli_query($conn, $sql);
        if($query && $row = mysqli_fetch_assoc($query)){
            return $row;
        }
    } else if(($role === 'orang tua' || $role === 'orang_tua') && $nik !== '' && $nik !== '-'){
        $sql = "SELECT user.* FROM user INNER JOIN orang_tua ON orang_tua.id_user = user.id_user WHERE orang_tua.nik = '$nik' LIMIT 1";
        $query = mysqli_query($conn, $sql);
        if($query && $row = mysqli_fetch_assoc($query)){
            return $row;
        }
    } else if($role === 'siswa' && $nis !== '' && $nis !== '-'){
        $sql = "SELECT user.* FROM user INNER JOIN siswa ON siswa.id_user = user.id_user WHERE siswa.nis = '$nis' LIMIT 1";
        $query = mysqli_query($conn, $sql);
        if($query && $row = mysqli_fetch_assoc($query)){
            return $row;
        }
    }

    if($email !== '' && $email !== '-'){
        $sql = "SELECT * FROM " . TABLE_NAME . " WHERE email = '$email' LIMIT 1";
        $query = mysqli_query($conn, $sql);
        if($query && $row = mysqli_fetch_assoc($query)){
            return $row;
        }
    }

    return null;
}

function gantiPassword($conn, $user, $data){
    $password_lama = (string)($data['password_lama'] ?? '');
    $password_baru = (string)($data['password_baru'] ?? '');
    $konfirmasi_password = (string)($data['konfirmasi_password'] ?? '');

    if(!$user){
        return [
            'status' => 'error',
            'message' => 'Data akun pengguna tidak ditemukan.',
        ];
    }

    if($password_lama === '' || $password_baru === '' || $konfirmasi_password === ''){
        return [
            'status' => 'error',
            'message' => 'Semua field password wajib diisi.',
        ];
    }

    if(md5($password_lama) !== $user['password']){
        return [
            'status' => 'error',
            'message' => 'Password lama tidak sesuai.',
        ];
    }

    if(strlen($password_baru) < 6){
        return [
            'status' => 'error',
            'message' => 'Password baru minimal 6 karakter.',
        ];
    }

    if($password_baru !== $konfirmasi_password){
        return [
            'status' => 'error',
            'message' => 'Konfirmasi password baru tidak cocok.',
        ];
    }

    $id_user = $user['id_user'];
    $password_hash = md5($password_baru);
    $sql = "UPDATE " . TABLE_NAME . " SET password = '$password_hash' WHERE id_user = '$id_user'";

    mysqli_begin_transaction($conn);
    try{
        $ok = mysqli_query($conn, $sql);
        if(!$ok){
            throw new Exception('Gagal memperbarui password.');
        }
        mysqli_commit($conn);
        return [
            'status' => 'success',
            'message' => 'Password berhasil diperbarui.',
        ];
    } catch(Exception $e){
        mysqli_rollback($conn);
        return [
            'status' => 'error',
            'message' => 'Terjadi kesalahan saat menyimpan password.',
        ];
    }
}
?>
