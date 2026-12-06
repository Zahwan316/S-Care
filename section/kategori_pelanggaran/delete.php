<?php

require __DIR__ . "/../../controller/kategori_pelanggaran.php";

$id_kategori = $_GET['id_kategori'] ?? 0;
destroy($conn, $id_kategori);
