<?php

require __DIR__ . "/../../controller/jenis_prestasi.php";

$id_prestasi = $_GET['id_prestasi'] ?? 0;
destroy($conn, $id_prestasi);
