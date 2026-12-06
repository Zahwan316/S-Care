<?php

require __DIR__ . "/../../controller/jenis_pelanggaran.php";

$id_pelanggaran = $_GET['id_pelanggaran'] ?? 0;
destroy($conn, $id_pelanggaran);
