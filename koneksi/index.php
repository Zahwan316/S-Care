<?php

$database_name = "sistem_pencatatan_pelanggaran_prestasi";
$host = "localhost";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $database_name);

if(!$conn){
    die("Koneksi error boskyu ". mysqli_connect_error());
}

