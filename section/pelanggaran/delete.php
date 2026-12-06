<?php

require __DIR__ . "/../../controller/pelanggaran.php";

$id_catat_pelanggaran = $_GET['id_catat_pelanggaran'] ?? 0;
destroy($conn, $id_catat_pelanggaran);
