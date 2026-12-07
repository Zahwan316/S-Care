<?php
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }
    $USER_ID = $_SESSION['id_user'] ?? '';
    $USER = $_SESSION['nama_lengkap'] ?? '-';
    $USER_EMAIL = $_SESSION['email'] ?? '-';
    $ROLE = $_SESSION['role'] ?? '';
    $JABATAN = $_SESSION['jabatan'] ?? '-';
    $NIP = $_SESSION['nip'] ?? '-';
    $NIK = $_SESSION['nik'] ?? '-';
    $NIS = $_SESSION['nis'] ?? '-';
?>