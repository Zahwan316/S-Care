<?php

require __DIR__ . "/../../controller/prestasi.php";

$id_catat_prestasi = $_GET['id_catat_prestasi'] ?? 0;
destroy($conn, $id_catat_prestasi);
