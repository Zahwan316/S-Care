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
            if(md5($password) === $user['password']){
                $USER_ID = $user['id_user'];
                $_SESSION['id_user'] = $USER_ID;
                $_SESSION['email'] = $user['email'];
                $_SESSION['nama_lengkap'] = 'Admin';
                $_SESSION['role'] = $user['role'];
                $_SESSION['jabatan'] = '-';

                if($user['role'] == "guru"){
                    $query_guru = mysqli_query($conn, "SELECT guru.nip, guru.nama_guru, guru.jabatan FROM guru INNER JOIN user ON guru.id_user = user.id_user WHERE guru.id_user = $USER_ID ");
                    $guru = mysqli_fetch_assoc($query_guru);            
                    $_SESSION['role'] = "Guru";
                    $_SESSION['jabatan'] = $guru['jabatan'] ?? '-';
                    $_SESSION['nama_lengkap'] = $guru['nama_guru'] ?? 'Guru';
                    $_SESSION['nip'] = $guru['nip'] ?? '-';
                    
                }
                else if($user['role'] == "orang_tua"){
                    $query_ortu = mysqli_query($conn, "SELECT orang_tua.nik, orang_tua.nama_ortu FROM orang_tua INNER JOIN user ON orang_tua.id_user = user.id_user WHERE orang_tua.id_user = $USER_ID ");
                    $ortu = mysqli_fetch_assoc($query_ortu);
                    $_SESSION['role'] = "Orang Tua";
                    $_SESSION['jabatan'] = '-';
                    $_SESSION['nama_lengkap'] = $ortu['nama_ortu'] ?? 'Orang Tua';
                    $_SESSION['nik'] = $ortu['nik'] ?? '-';
                }
                else if($user['role'] == "siswa"){
                    $query_siswa = mysqli_query($conn, "SELECT siswa.nis, siswa.nama_siswa FROM siswa INNER JOIN user ON siswa.id_user = user.id_user WHERE siswa.id_user = $USER_ID ");
                    $siswa = mysqli_fetch_assoc($query_siswa);
                    $_SESSION['role'] = "Siswa";
                    $_SESSION['jabatan'] = '-';
                    $_SESSION['nama_lengkap'] = $siswa['nama_siswa'] ?? 'Siswa';
                    $_SESSION['nis'] = $siswa['nis'] ?? '-';
                }
                else if($user['role'] == "admin"){
                    $_SESSION['role'] = "admin";
                    $_SESSION['jabatan'] = 'admin';
                }

                header("location:../../view/home.php");
            }
            else{
                $ERROR_LOGIN_MESSAGE = "Password salah!!";
            }
        }
        else{
            $ERROR_LOGIN_MESSAGE = "User tidak ditemukan!";
        }
    }