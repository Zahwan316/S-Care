<?php

$database_name = "PoinPrestasi";
$host = "localhost";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $database_name);

if(!$conn){
    die("Koneksi error bosku ". mysqli_connect_error());
}

echo "Koneksi berhasil";
