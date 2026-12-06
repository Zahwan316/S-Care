<?php

require __DIR__ . "/../../controller/kelas.php";

$id_kelas = $_GET['id_kelas'] ?? 0;
destroy($conn, $id_kelas);
