<?php
    require __DIR__ . "/../koneksi/index.php";
    session_start();
    
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    $ERROR_LOGIN_MESSAGE = '';

    if(isset($_POST['submit_button'])){
        if($username === '' || $password === ''){
            $ERROR_LOGIN_MESSAGE = "Username atau Password tidak boleh kosong!";
        }
        
        $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");

        if($user = mysqli_fetch_assoc($query)){
            if(password_verify($password, $user['password'])){
                $USER_ID = $user['id_user'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['nama_lengkap'] = 'Admin';
                $_SESSION['role'] = $user['role'];
                
                if($user['role'] == "guru"){
                    $query_guru = mysqli_query($conn, "SELECT guru.nama_guru FROM guru INNER JOIN user ON guru.id_user = user.id_user WHERE guru.id_user = $USER_ID ");
                    $guru = mysqli_fetch_assoc($query_guru);
                    $_SESSION['role'] = "Guru";
                    $_SESSION['jabatan'] = $guru['jabatan'];
                    $_SESSION['nama_lengkap'] = $guru['nama_guru'];
                }
                else if($user['role'] = "orang_tua"){
                    $query_ortu = mysqli_query($conn, "SELECT orang_tua.nama_ortu FROM orang_tua INNER JOIN user ON orang_tua.id_user = user.id_user WHERE orang_tua.id_user = $USER_ID ");
                    $ortu = mysqli_fetch_assoc($query_ortu);
                    $_SESSION['role'] = "Orang Tua";
                    $_SESSION['nama_lengkap'] = $ortu['nama_ortu'];
                }

                header("location:../../view/siswa.php");
            }
            else{
                $ERROR_LOGIN_MESSAGE = "Password salah!!";
            }
        }
        else{
            $ERROR_LOGIN_MESSAGE = "User tidak ditemukan!";
        }
    }